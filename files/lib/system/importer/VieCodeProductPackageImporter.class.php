<?php

namespace wcf\system\importer;

use wcf\data\product\file\ProductFileEditor;
use wcf\data\product\ProductEditor;
use wcf\system\ShopOption;
use wcf\system\package\PackageMetadataReader;
use wcf\system\WCF;

/**
 * Kopiert Paketarchive (.tar.gz) aus VieCode Shop in den WBB-Shop-Speicher.
 */
final class VieCodeProductPackageImporter
{
    private VieCodeSchemaHelper $schema;

    private VieCodeImportMapHelper $map;

    /** @var list<string> */
    private array $sourcePaths = [];

    public function __construct(
        ?VieCodeSchemaHelper $schema = null,
        ?VieCodeImportMapHelper $map = null,
    ) {
        $this->schema = $schema ?? new VieCodeSchemaHelper();
        $this->map = $map ?? new VieCodeImportMapHelper();
        $this->sourcePaths = $this->buildSourcePaths();
    }

    /**
     * @return array{packages: int, skipped: int, missing: int}
     */
    public function importAll(): array
    {
        $stats = ['packages' => 0, 'skipped' => 0, 'missing' => 0];
        $fileTable = $this->schema->resolveProductFileTable();
        if ($fileTable === null) {
            return $stats;
        }

        $productColumn = $this->schema->pickColumn($fileTable, ['productID', 'product_id']) ?? 'productID';
        $statement = WCF::getDB()->prepare('SELECT * FROM ' . $fileTable . ' ORDER BY ' . $productColumn . ' ASC');
        $statement->execute();

        while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
            $result = $this->importFileRow($row, $fileTable);
            $stats[$result]++;
        }

        return $stats;
    }

    /**
     * @param array<string, mixed> $row
     * @return 'packages'|'skipped'|'missing'
     */
    private function importFileRow(array $row, string $fileTable): string
    {
        $sourceProductID = (int) $this->schema->pickValue($row, ['productID', 'product_id'], 0);
        $targetProductID = $this->map->getTargetID('product', $sourceProductID);
        if ($targetProductID === null) {
            return 'skipped';
        }

        $version = (string) $this->schema->pickValue($row, [
            'version',
            'packageVersion',
            'fileVersion',
        ], '1.0.0');

        $sourceFileID = (int) $this->schema->pickValue($row, ['fileID', 'packageID', 'downloadID', 'id'], 0);
        if ($sourceFileID > 0 && $this->map->hasMapping('productFile', $sourceFileID)) {
            return 'skipped';
        }

        $existing = WCF::getDB()->prepare('
            SELECT fileID FROM wbbs1_product_file WHERE productID = ? AND version = ?
        ');
        $existing->execute([$targetProductID, $version]);
        if ($existing->fetch()) {
            return 'skipped';
        }

        $sourcePath = $this->resolveSourceFilePath($row);
        if ($sourcePath === null || !\is_readable($sourcePath)) {
            return 'missing';
        }

        $packageIdentifier = $this->resolvePackageIdentifier($targetProductID, $sourceProductID);
        $safeIdentifier = \preg_replace('/[^a-zA-Z0-9._-]/', '_', $packageIdentifier ?: 'package');
        $filename = $safeIdentifier . '_' . \preg_replace('/[^a-zA-Z0-9._-]/', '_', $version) . '.tar.gz';
        $destination = PackageStorageUtil::resolveFilePath($filename);

        if (!@\copy($sourcePath, $destination)) {
            return 'missing';
        }

        $filesize = (int) \filesize($destination);
        $sha256 = (string) \hash_file('sha256', $destination);
        $isLatest = (int) $this->schema->pickValue($row, ['isLatest', 'isCurrent', 'isActive'], 0);

        if ($isLatest) {
            WCF::getDB()->prepare('UPDATE wbbs1_product_file SET isLatest = 0 WHERE productID = ?')
                ->execute([$targetProductID]);
        } else {
            $latestCheck = WCF::getDB()->prepare('SELECT COUNT(*) FROM wbbs1_product_file WHERE productID = ?');
            $latestCheck->execute([$targetProductID]);
            if ((int) $latestCheck->fetchSingleColumn() === 0) {
                $isLatest = 1;
            }
        }

        $file = ProductFileEditor::create([
            'productID' => $targetProductID,
            'filename' => $filename,
            'version' => $version,
            'filesize' => $filesize,
            'sha256' => $sha256,
            'downloads' => (int) $this->schema->pickValue($row, ['downloads', 'downloadCount'], 0),
            'isLatest' => $isLatest ? 1 : 0,
            'time' => (int) $this->schema->pickValue($row, ['time', 'uploadTime'], TIME_NOW),
        ]);

        if ($sourceFileID > 0) {
            $this->map->setMapping('productFile', $sourceFileID, $file->fileID);
        }

        // packageIdentifier aus package.xml validieren/ergänzen
        $meta = PackageMetadataReader::readFromArchive($destination);
        if ($meta !== null && $packageIdentifier === '' && $meta['identifier'] !== '') {
            WCF::getDB()->prepare('UPDATE wbbs1_product SET packageIdentifier = ? WHERE productID = ? AND packageIdentifier = ?')
                ->execute([$meta['identifier'], $targetProductID, '']);
        }

        return 'packages';
    }

    /**
     * @param array<string, mixed> $row
     */
    private function resolveSourceFilePath(array $row): ?string
    {
        $relative = (string) $this->schema->pickValue($row, [
            'filename',
            'filePath',
            'path',
            'filepath',
            'storagePath',
            'location',
            'fileName',
        ], '');

        if ($relative === '') {
            return null;
        }

        if (\preg_match('/^[a-zA-Z]:\\\\/', $relative) || \str_starts_with($relative, '/')) {
            return \is_file($relative) ? $relative : null;
        }

        foreach ($this->sourcePaths as $basePath) {
            $candidate = $basePath . \ltrim($relative, '/\\');
            if (\is_file($candidate)) {
                return $candidate;
            }
        }

        // VieCode speichert manchmal nur den Dateinamen ohne Unterverzeichnis
        foreach ($this->sourcePaths as $basePath) {
            $candidate = $basePath . \basename($relative);
            if (\is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function resolvePackageIdentifier(int $targetProductID, int $sourceProductID): string
    {
        $statement = WCF::getDB()->prepare('SELECT packageIdentifier FROM wbbs1_product WHERE productID = ?');
        $statement->execute([$targetProductID]);
        $identifier = $statement->fetchSingleColumn();
        if ($identifier !== false && $identifier !== '') {
            return (string) $identifier;
        }

        if ($this->schema->tableExists('shop1_product')) {
            $vie = WCF::getDB()->prepare('SELECT * FROM shop1_product WHERE productID = ?');
            $vie->execute([$sourceProductID]);
            $row = $vie->fetch(\PDO::FETCH_ASSOC);
            if ($row) {
                return (string) $this->schema->pickValue($row, [
                    'packageName',
                    'packageIdentifier',
                    'identifier',
                ], '');
            }
        }

        return '';
    }

    /**
     * @return list<string>
     */
    private function buildSourcePaths(): array
    {
        $paths = [];

        $configured = ShopOption::get('wbb_shop_viecode_package_path');
        if ($configured !== '') {
            $paths[] = \rtrim($configured, '/\\') . '/';
        }

        $candidates = [
            WCF_DIR . 'files/shop/packages/',
            WCF_DIR . 'files/shop/package/',
            WCF_DIR . 'files/shop/downloads/',
            WCF_DIR . 'files/shop/download/',
            WCF_DIR . 'files/shop/',
            WCF_DIR . 'files/viecode/shop/packages/',
            WCF_DIR . 'files/viecode/packages/',
            WCF_DIR . 'attachments/shop/',
        ];

        foreach ($candidates as $path) {
            if (\is_dir($path)) {
                $paths[] = $path;
            }
        }

        return \array_values(\array_unique($paths));
    }
}
