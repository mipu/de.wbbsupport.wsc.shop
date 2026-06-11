<?php

namespace wcf\system\importer;

use wcf\data\product\feature\ProductFeatureEditor;
use wcf\data\product\page\ProductPageEditor;
use wcf\system\product\ProductPageHelper;
use wcf\system\WCF;

/**
 * Importiert Produkt-Funktionslisten und Unterseiten aus VieCode Shop.
 */
final class VieCodeProductExtraImporter
{
    private VieCodeSchemaHelper $schema;

    private VieCodeImportMapHelper $map;

    public function __construct(
        ?VieCodeSchemaHelper $schema = null,
        ?VieCodeImportMapHelper $map = null,
    ) {
        $this->schema = $schema ?? new VieCodeSchemaHelper();
        $this->map = $map ?? new VieCodeImportMapHelper();
    }

    /**
     * @return array{features: int, pages: int, skipped: int}
     */
    public function importAll(bool $importFeatures = true, bool $importPages = true): array
    {
        $stats = ['features' => 0, 'pages' => 0, 'skipped' => 0];

        if ($importFeatures) {
            $featureStats = $this->importFeatures();
            $stats['features'] = $featureStats['created'];
            $stats['skipped'] += $featureStats['skipped'];
        }

        if ($importPages) {
            $pageStats = $this->importPages();
            $stats['pages'] = $pageStats['created'];
            $stats['skipped'] += $pageStats['skipped'];
        }

        return $stats;
    }

    /**
     * @return array{created: int, skipped: int}
     */
    private function importFeatures(): array
    {
        $stats = ['created' => 0, 'skipped' => 0];

        foreach ($this->schema->resolveProductFeatureTables() as $table) {
            $stats = $this->mergePair($stats, $this->importFeaturesFromTable($table));
        }

        return $stats;
    }

    /**
     * @return array{created: int, skipped: int}
     */
    private function importFeaturesFromTable(string $table): array
    {
        $stats = ['created' => 0, 'skipped' => 0];
        $productColumn = $this->schema->pickColumn($table, ['productID', 'product_id', 'objectID']) ?? 'productID';

        $statement = WCF::getDB()->prepare('SELECT * FROM ' . $table);
        $statement->execute();

        while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
            $sourceProductID = (int) $this->schema->pickValue($row, [$productColumn, 'productID'], 0);
            $targetProductID = $this->map->getTargetID('product', $sourceProductID);
            if ($targetProductID === null) {
                continue;
            }

            $sourceID = (int) $this->schema->pickValue($row, [
                'featureID', 'functionID', 'productFeatureID', 'id',
            ], 0);
            if ($sourceID > 0 && $this->map->hasMapping('productFeature', $sourceID)) {
                $stats['skipped']++;
                continue;
            }

            $title = (string) $this->schema->pickValue($row, [
                'title', 'name', 'feature', 'label', 'featureTitle',
            ], '');
            if ($title === '') {
                continue;
            }

            $description = (string) $this->schema->pickValue($row, [
                'description', 'text', 'content', 'value',
            ], '');

            $feature = ProductFeatureEditor::create([
                'productID' => $targetProductID,
                'title' => $title,
                'description' => $description,
                'showOrder' => (int) $this->schema->pickValue($row, ['showOrder', 'sortOrder', 'position'], 0),
                'time' => (int) $this->schema->pickValue($row, ['time', 'created'], TIME_NOW),
            ]);

            if ($sourceID > 0) {
                $this->map->setMapping('productFeature', $sourceID, $feature->featureID);
            }

            $stats['created']++;
        }

        return $stats;
    }

    /**
     * @return array{created: int, skipped: int}
     */
    private function importPages(): array
    {
        $stats = ['created' => 0, 'skipped' => 0];

        foreach ($this->schema->resolveProductPageTables() as $table) {
            $stats = $this->mergePair($stats, $this->importPagesFromTable($table));
        }

        $stats = $this->mergePair($stats, $this->importPagesFromWcfText());

        return $stats;
    }

    /**
     * @return array{created: int, skipped: int}
     */
    private function importPagesFromTable(string $table): array
    {
        $stats = ['created' => 0, 'skipped' => 0];
        $productColumn = $this->schema->pickColumn($table, ['productID', 'product_id', 'objectID']) ?? 'productID';

        $statement = WCF::getDB()->prepare('SELECT * FROM ' . $table);
        $statement->execute();

        while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
            $sourceProductID = (int) $this->schema->pickValue($row, [$productColumn, 'productID'], 0);
            $targetProductID = $this->map->getTargetID('product', $sourceProductID);
            if ($targetProductID === null) {
                continue;
            }

            $sourceID = (int) $this->schema->pickValue($row, [
                'pageID', 'subpageID', 'productPageID', 'id',
            ], 0);
            if ($sourceID > 0 && $this->map->hasMapping('productPage', $sourceID)) {
                $stats['skipped']++;
                continue;
            }

            $title = (string) $this->schema->pickValue($row, ['title', 'name', 'pageTitle'], '');
            if ($title === '') {
                continue;
            }

            $slug = (string) $this->schema->pickValue($row, ['slug', 'identifier', 'pageName', 'name'], '');
            $slug = ProductPageHelper::ensureUniqueSlug(
                $targetProductID,
                ProductPageHelper::slugify($slug !== '' ? $slug : $title),
            );

            $content = (string) $this->schema->pickValue($row, [
                'content', 'text', 'description', 'message', 'body',
            ], '');

            if ($content === '' && $sourceID > 0) {
                $content = $this->resolvePageContentFromWcfText($sourceProductID, $sourceID);
            }

            $page = ProductPageEditor::create([
                'productID' => $targetProductID,
                'title' => $title,
                'slug' => $slug,
                'content' => $content,
                'showOrder' => (int) $this->schema->pickValue($row, ['showOrder', 'sortOrder', 'position'], 0),
                'isDisabled' => (int) ($row['isDisabled'] ?? 0),
                'time' => (int) $this->schema->pickValue($row, ['time', 'created'], TIME_NOW),
            ]);

            if ($sourceID > 0) {
                $this->map->setMapping('productPage', $sourceID, $page->pageID);
            }

            $stats['created']++;
        }

        return $stats;
    }

    /**
     * @return array{created: int, skipped: int}
     */
    private function importPagesFromWcfText(): array
    {
        $stats = ['created' => 0, 'skipped' => 0];
        if (!$this->schema->tableExists('wcf1_text') || !$this->schema->tableExists('wcf1_object_type')) {
            return $stats;
        }

        $objectTypes = [
            'com.viecode.shop.product.page',
            'com.viecode.shop.product.subpage',
            'com.viecode.shop.product.help',
            'shop.product.page',
        ];

        foreach ($objectTypes as $objectType) {
            $statement = WCF::getDB()->prepare('
                SELECT t.*, ot.objectType
                FROM wcf1_text t
                INNER JOIN wcf1_object_type ot ON ot.objectTypeID = t.objectTypeID
                WHERE ot.objectType = ?
            ');
            $statement->execute([$objectType]);

            while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
                $sourcePageID = (int) ($row['objectID'] ?? 0);
                if ($sourcePageID > 0 && $this->map->hasMapping('productPage', $sourcePageID)) {
                    $stats['skipped']++;
                    continue;
                }

                $sourceProductID = $this->resolveProductIDForPageObject($sourcePageID, $objectType);
                $targetProductID = $this->map->getTargetID('product', $sourceProductID);
                if ($targetProductID === null) {
                    continue;
                }

                $title = (string) ($row['title'] ?? 'Seite ' . $sourcePageID);
                $slug = ProductPageHelper::ensureUniqueSlug(
                    $targetProductID,
                    ProductPageHelper::slugify($title),
                );

                $page = ProductPageEditor::create([
                    'productID' => $targetProductID,
                    'title' => $title,
                    'slug' => $slug,
                    'content' => (string) ($row['text'] ?? ''),
                    'showOrder' => 0,
                    'isDisabled' => 0,
                    'time' => TIME_NOW,
                ]);

                if ($sourcePageID > 0) {
                    $this->map->setMapping('productPage', $sourcePageID, $page->pageID);
                }

                $stats['created']++;
            }
        }

        return $stats;
    }

    private function resolvePageContentFromWcfText(int $sourceProductID, int $sourcePageID): string
    {
        if (!$this->schema->tableExists('wcf1_text')) {
            return '';
        }

        foreach (['com.viecode.shop.product.page', 'shop.product.page'] as $objectType) {
            $statement = WCF::getDB()->prepare('
                SELECT t.text
                FROM wcf1_text t
                INNER JOIN wcf1_object_type ot ON ot.objectTypeID = t.objectTypeID
                WHERE ot.objectType = ? AND t.objectID = ?
                LIMIT 1
            ');
            $statement->execute([$objectType, $sourcePageID]);
            $text = $statement->fetchSingleColumn();
            if ($text !== false && $text !== '') {
                return (string) $text;
            }
        }

        return '';
    }

    private function resolveProductIDForPageObject(int $sourcePageID, string $objectType): int
    {
        foreach ($this->schema->resolveProductPageTables() as $table) {
            $idColumn = $this->schema->pickColumn($table, ['pageID', 'subpageID', 'productPageID']) ?? 'pageID';
            $productColumn = $this->schema->pickColumn($table, ['productID', 'product_id']) ?? 'productID';
            if (!$this->schema->hasColumn($table, $idColumn)) {
                continue;
            }

            $statement = WCF::getDB()->prepare('SELECT ' . $productColumn . ' FROM ' . $table . ' WHERE ' . $idColumn . ' = ? LIMIT 1');
            $statement->execute([$sourcePageID]);
            $productID = $statement->fetchSingleColumn();
            if ($productID !== false) {
                return (int) $productID;
            }
        }

        return $sourcePageID;
    }

    /**
     * @param array{created: int, skipped: int} $a
     * @param array{created: int, skipped: int} $b
     * @return array{created: int, skipped: int}
     */
    private function mergePair(array $a, array $b): array
    {
        return [
            'created' => $a['created'] + $b['created'],
            'skipped' => $a['skipped'] + $b['skipped'],
        ];
    }
}
