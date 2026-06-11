<?php

namespace wcf\system\importer;

use wcf\system\ShopOption;
use wcf\system\product\ProductImageStorageUtil;
use wcf\system\WCF;

/**
 * Importiert Produktbilder und Screenshots aus VieCode Shop.
 */
final class VieCodeProductImageImporter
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
     * @return array{images: int, skipped: int, missing: int}
     */
    public function importAll(): array
    {
        $stats = ['images' => 0, 'skipped' => 0, 'missing' => 0];

        if (!$this->schema->tableExists('shop1_product')) {
            return $stats;
        }

        $products = WCF::getDB()->prepare('SELECT * FROM shop1_product');
        $products->execute();
        while ($row = $products->fetch(\PDO::FETCH_ASSOC)) {
            $sourceProductID = (int) ($row['productID'] ?? 0);
            $targetProductID = $this->map->getTargetID('product', $sourceProductID);
            if ($targetProductID === null) {
                continue;
            }

            foreach ($this->resolveInlineImages($row) as $imageRow) {
                $stats[$this->importImageRow($imageRow, $targetProductID, $sourceProductID)]++;
            }
        }

        foreach ($this->schema->resolveProductImageTables() as $table) {
            $stats = $this->mergeStats($stats, $this->importFromTable($table));
        }

        $stats = $this->mergeStats($stats, $this->importFromWcfFiles());

        return $stats;
    }

    /**
     * @param array<string, mixed> $productRow
     * @return list<array<string, mixed>>
     */
    private function resolveInlineImages(array $productRow): array
    {
        $images = [];
        $sourceProductID = (int) ($productRow['productID'] ?? 0);

        $mapping = [
            'cover' => ['image', 'productImage', 'coverImage', 'thumbnail', 'picture'],
            'icon' => ['icon', 'productIcon', 'logo'],
        ];

        foreach ($mapping as $type => $columns) {
            $value = (string) $this->schema->pickValue($productRow, $columns, '');
            if ($value !== '') {
                $images[] = [
                    'sourceID' => 0,
                    'productID' => $sourceProductID,
                    'path' => $value,
                    'imageType' => $type,
                    'isCover' => $type === 'cover' ? 1 : 0,
                    'showOrder' => 0,
                    'title' => '',
                ];
            }
        }

        return $images;
    }

    /**
     * @return array{images: int, skipped: int, missing: int}
     */
    private function importFromTable(string $table): array
    {
        $stats = ['images' => 0, 'skipped' => 0, 'missing' => 0];
        $productColumn = $this->schema->pickColumn($table, ['productID', 'product_id', 'objectID']) ?? 'productID';

        $statement = WCF::getDB()->prepare('SELECT * FROM ' . $table);
        $statement->execute();

        while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
            $sourceProductID = (int) $this->schema->pickValue($row, [$productColumn, 'productID', 'product_id'], 0);
            $targetProductID = $this->map->getTargetID('product', $sourceProductID);
            if ($targetProductID === null) {
                continue;
            }

            $imageRow = [
                'sourceID' => (int) $this->schema->pickValue($row, ['imageID', 'screenshotID', 'mediaID', 'fileID'], 0),
                'productID' => $sourceProductID,
                'path' => (string) $this->schema->pickValue($row, [
                    'filename', 'filePath', 'path', 'image', 'fileName', 'location',
                ], ''),
                'imageType' => $this->resolveImageType($table, $row),
                'isCover' => (int) $this->schema->pickValue($row, ['isCover', 'isPrimary', 'isMain', 'isDefault'], 0),
                'showOrder' => (int) $this->schema->pickValue($row, ['showOrder', 'sortOrder', 'position'], 0),
                'title' => (string) $this->schema->pickValue($row, ['title', 'caption', 'alt', 'name'], ''),
            ];

            $stats[$this->importImageRow($imageRow, $targetProductID, $sourceProductID)]++;
        }

        return $stats;
    }

    /**
     * @return array{images: int, skipped: int, missing: int}
     */
    private function importFromWcfFiles(): array
    {
        $stats = ['images' => 0, 'skipped' => 0, 'missing' => 0];
        if (!$this->schema->tableExists('wcf1_file') || !$this->schema->tableExists('wcf1_object_type')) {
            return $stats;
        }

        $objectTypes = [
            'com.viecode.shop.product.image' => 'gallery',
            'com.viecode.shop.product.screenshot' => 'screenshot',
            'com.viecode.shop.product.icon' => 'icon',
            'com.viecode.shop.product.cover' => 'cover',
            'shop.product.image' => 'gallery',
            'shop.product.screenshot' => 'screenshot',
        ];

        foreach ($objectTypes as $objectType => $imageType) {
            $statement = WCF::getDB()->prepare('
                SELECT f.*, ot.objectType
                FROM wcf1_file f
                INNER JOIN wcf1_object_type ot ON ot.objectTypeID = f.objectTypeID
                WHERE ot.objectType = ?
            ');
            $statement->execute([$objectType]);

            while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
                $sourceProductID = (int) ($row['objectID'] ?? 0);
                $targetProductID = $this->map->getTargetID('product', $sourceProductID);
                if ($targetProductID === null) {
                    continue;
                }

                $imageRow = [
                    'sourceID' => (int) ($row['fileID'] ?? 0),
                    'productID' => $sourceProductID,
                    'path' => (string) $this->schema->pickValue($row, [
                        'filename', 'filePath', 'physicalFilename', 'fileHash',
                    ], ''),
                    'imageType' => $imageType,
                    'isCover' => $imageType === 'cover' ? 1 : 0,
                    'showOrder' => (int) ($row['showOrder'] ?? 0),
                    'title' => (string) ($row['title'] ?? $row['filename'] ?? ''),
                    'wcfFileID' => (int) ($row['fileID'] ?? 0),
                ];

                $stats[$this->importImageRow($imageRow, $targetProductID, $sourceProductID)]++;
            }
        }

        return $stats;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function importImageRow(array $row, int $targetProductID, int $sourceProductID): string
    {
        $sourceID = (int) ($row['sourceID'] ?? 0);
        if ($sourceID > 0 && $this->map->hasMapping('productImage', $sourceID)) {
            return 'skipped';
        }

        $sourcePath = $this->resolveSourceFilePath($row);
        if ($sourcePath === null || !\is_readable($sourcePath)) {
            return 'missing';
        }

        $extension = \strtolower((string) \pathinfo($sourcePath, PATHINFO_EXTENSION));
        if (!\in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            return 'skipped';
        }

        $storedName = 'product_' . $targetProductID . '_' . \substr(\sha1($sourcePath . $sourceProductID), 0, 12) . '.' . $extension;
        $destination = ProductImageStorageUtil::resolveFilePath($storedName);

        if (\is_file($destination)) {
            if ($sourceID > 0) {
                $existing = WCF::getDB()->prepare('SELECT imageID FROM wbbs1_product_image WHERE filename = ? LIMIT 1');
                $existing->execute([$storedName]);
                $imageID = $existing->fetchSingleColumn();
                if ($imageID !== false) {
                    $this->map->setMapping('productImage', $sourceID, (int) $imageID);
                }
            }

            return 'skipped';
        }

        if (!@\copy($sourcePath, $destination)) {
            return 'missing';
        }

        $imageType = (string) ($row['imageType'] ?? 'gallery');
        $isCover = (int) ($row['isCover'] ?? 0);
        if ($isCover) {
            WCF::getDB()->prepare('UPDATE wbbs1_product_image SET isCover = 0 WHERE productID = ?')
                ->execute([$targetProductID]);
        } elseif (!$this->productHasCover($targetProductID) && $imageType !== 'icon') {
            $isCover = 1;
        }

        WCF::getDB()->prepare('
            INSERT INTO wbbs1_product_image
                (productID, imageType, filename, originalFilename, title, filesize, mimeType, showOrder, isCover, time)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ')->execute([
            $targetProductID,
            $imageType,
            $storedName,
            \basename($sourcePath),
            (string) ($row['title'] ?? ''),
            (int) \filesize($destination),
            $this->guessMimeType($extension),
            (int) ($row['showOrder'] ?? 0),
            $isCover,
            TIME_NOW,
        ]);

        $imageID = (int) WCF::getDB()->getInsertID();
        if ($sourceID > 0) {
            $this->map->setMapping('productImage', $sourceID, $imageID);
        }

        return 'images';
    }

    /**
     * @param array<string, mixed> $row
     */
    private function resolveSourceFilePath(array $row): ?string
    {
        if (!empty($row['wcfFileID']) && $this->schema->tableExists('wcf1_file')) {
            $wcfPath = $this->resolveWcfFilePath((int) $row['wcfFileID']);
            if ($wcfPath !== null) {
                return $wcfPath;
            }
        }

        $relative = (string) ($row['path'] ?? '');
        if ($relative === '') {
            return null;
        }

        if (\preg_match('/^[a-zA-Z]:\\\\/', $relative) || \str_starts_with($relative, '/')) {
            return \is_file($relative) ? $relative : null;
        }

        foreach ($this->sourcePaths as $basePath) {
            foreach ([$relative, \basename($relative)] as $candidate) {
                $full = $basePath . \ltrim($candidate, '/\\');
                if (\is_file($full)) {
                    return $full;
                }
            }
        }

        return null;
    }

    private function resolveWcfFilePath(int $fileID): ?string
    {
        $statement = WCF::getDB()->prepare('SELECT * FROM wcf1_file WHERE fileID = ?');
        $statement->execute([$fileID]);
        $row = $statement->fetch(\PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        $candidates = [];
        if (!empty($row['fileHash'])) {
            $hash = $row['fileHash'];
            $candidates[] = WCF_DIR . 'images/' . \substr($hash, 0, 2) . '/' . $hash;
            $candidates[] = WCF_DIR . 'images/' . $hash;
        }
        if (!empty($row['filename'])) {
            $candidates[] = WCF_DIR . 'images/' . $row['filename'];
        }
        if (!empty($row['physicalFilename'])) {
            $candidates[] = WCF_DIR . 'images/' . $row['physicalFilename'];
        }

        foreach ($candidates as $path) {
            if (\is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function resolveImageType(string $table, array $row): string
    {
        if (\str_contains($table, 'screenshot')) {
            return 'screenshot';
        }

        $explicit = \strtolower((string) $this->schema->pickValue($row, ['imageType', 'type', 'mediaType'], ''));
        return match (true) {
            \str_contains($explicit, 'screen') => 'screenshot',
            \str_contains($explicit, 'icon') => 'icon',
            \str_contains($explicit, 'cover') || \str_contains($explicit, 'thumb') => 'cover',
            default => 'gallery',
        };
    }

    private function productHasCover(int $productID): bool
    {
        $statement = WCF::getDB()->prepare('SELECT imageID FROM wbbs1_product_image WHERE productID = ? LIMIT 1');
        $statement->execute([$productID]);

        return $statement->fetch() !== false;
    }

    private function guessMimeType(string $extension): string
    {
        return match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            default => 'application/octet-stream',
        };
    }

    /**
     * @return list<string>
     */
    private function buildSourcePaths(): array
    {
        $paths = [];

        foreach ([
            ShopOption::get('wbb_shop_viecode_image_path'),
            ShopOption::get('wbb_shop_viecode_package_path'),
        ] as $configured) {
            if ($configured !== '') {
                $paths[] = \rtrim($configured, '/\\') . '/';
            }
        }

        foreach ([
            WCF_DIR . 'images/shop/',
            WCF_DIR . 'images/shop/product/',
            WCF_DIR . 'images/shop/products/',
            WCF_DIR . 'files/shop/images/',
            WCF_DIR . 'files/shop/product/',
            WCF_DIR . 'files/shop/products/',
            WCF_DIR . 'files/shop/media/',
            WCF_DIR . 'files/shop/screenshots/',
            WCF_DIR . 'files/shop/',
            WCF_DIR . 'attachments/shop/',
            WCF_DIR . 'images/',
        ] as $path) {
            if (\is_dir($path)) {
                $paths[] = $path;
            }
        }

        return \array_values(\array_unique($paths));
    }

    /**
     * @param array{images: int, skipped: int, missing: int} $a
     * @param array{images: int, skipped: int, missing: int} $b
     * @return array{images: int, skipped: int, missing: int}
     */
    private function mergeStats(array $a, array $b): array
    {
        return [
            'images' => $a['images'] + $b['images'],
            'skipped' => $a['skipped'] + $b['skipped'],
            'missing' => $a['missing'] + $b['missing'],
        ];
    }
}
