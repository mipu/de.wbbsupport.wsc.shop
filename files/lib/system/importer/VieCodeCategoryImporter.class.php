<?php

namespace wcf\system\importer;

use wcf\data\product\category\ProductCategoryEditor;
use wcf\system\WCF;

/**
 * Importiert Produktkategorien aus VieCode Shop (shop1_category).
 */
final class VieCodeCategoryImporter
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
     * @return array{categories: int, skipped: int}
     */
    public function importAll(): array
    {
        $table = $this->schema->resolveCategoryTable();
        if ($table === null) {
            return ['categories' => 0, 'skipped' => 0];
        }

        $stats = ['categories' => 0, 'skipped' => 0];
        $idColumn = $this->schema->pickColumn($table, ['categoryID', 'category_id', 'id']) ?? 'categoryID';
        $orderColumn = $this->schema->pickColumn($table, ['showOrder', 'sortOrder', 'position']);

        $sql = 'SELECT * FROM ' . $table;
        if ($orderColumn !== null) {
            $sql .= ' ORDER BY ' . $orderColumn . ' ASC';
        } else {
            $sql .= ' ORDER BY ' . $idColumn . ' ASC';
        }

        $statement = WCF::getDB()->prepare($sql);
        $statement->execute();

        while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
            $result = $this->importCategoryRow($row, $table);
            $stats[$result]++;
        }

        return $stats;
    }

    /**
     * @param array<string, mixed> $row
     * @return 'categories'|'skipped'
     */
    private function importCategoryRow(array $row, string $table): string
    {
        $sourceID = (int) $this->schema->pickValue($row, ['categoryID', 'category_id', 'id'], 0);
        if ($sourceID > 0 && $this->map->hasMapping('category', $sourceID)) {
            return 'skipped';
        }

        $title = (string) $this->schema->pickValue($row, ['title', 'name', 'categoryTitle'], '');
        if ($title === '') {
            return 'skipped';
        }

        $existingID = $this->findExistingCategoryID($title);
        if ($existingID !== null) {
            if ($sourceID > 0) {
                $this->map->setMapping('category', $sourceID, $existingID);
            }

            return 'skipped';
        }

        $description = (string) $this->schema->pickValue($row, ['description', 'text', 'content'], '');
        if ($description === '' && $sourceID > 0) {
            $description = $this->resolveDescriptionFromTextTable($sourceID);
        }

        $category = ProductCategoryEditor::create([
            'title' => $title,
            'description' => $description,
            'showOrder' => (int) $this->schema->pickValue($row, ['showOrder', 'sortOrder', 'position'], 0),
            'isDisabled' => (int) $this->schema->pickValue($row, ['isDisabled', 'isHidden', 'disabled'], 0),
            'time' => (int) $this->schema->pickValue($row, ['time', 'created'], TIME_NOW),
        ]);

        if ($sourceID > 0) {
            $this->map->setMapping('category', $sourceID, $category->categoryID);
        }

        return 'categories';
    }

    private function findExistingCategoryID(string $title): ?int
    {
        $statement = WCF::getDB()->prepare('SELECT categoryID FROM wbbs1_category WHERE title = ? LIMIT 1');
        $statement->execute([$title]);
        $id = $statement->fetchSingleColumn();

        return $id !== false ? (int) $id : null;
    }

    private function resolveDescriptionFromTextTable(int $sourceCategoryID): string
    {
        foreach ([
            'shop1_category_text',
            'shop1_category_content',
        ] as $table) {
            if (!$this->schema->tableExists($table)) {
                continue;
            }

            $categoryColumn = $this->schema->pickColumn($table, ['categoryID', 'category_id', 'objectID']) ?? 'categoryID';
            $textColumn = $this->schema->pickColumn($table, ['text', 'content', 'description', 'value']) ?? 'text';
            $fieldColumn = $this->schema->pickColumn($table, ['field', 'fieldName', 'name']);

            $sql = 'SELECT ' . $textColumn . ' FROM ' . $table . ' WHERE ' . $categoryColumn . ' = ?';
            $params = [$sourceCategoryID];
            if ($fieldColumn !== null) {
                $sql .= ' AND (' . $fieldColumn . ' = ? OR ' . $fieldColumn . ' = ?)';
                $params[] = 'description';
                $params[] = 'content';
            }
            $sql .= ' LIMIT 1';

            $statement = WCF::getDB()->prepare($sql);
            $statement->execute($params);
            $text = $statement->fetchSingleColumn();
            if ($text !== false && $text !== '') {
                return (string) $text;
            }
        }

        if ($this->schema->tableExists('wcf1_text') && $this->schema->tableExists('wcf1_object_type')) {
            foreach ([
                'com.viecode.shop.category.description',
                'com.viecode.shop.category.content',
                'shop.category.description',
            ] as $objectType) {
                $statement = WCF::getDB()->prepare('
                    SELECT t.text
                    FROM wcf1_text t
                    INNER JOIN wcf1_object_type ot ON ot.objectTypeID = t.objectTypeID
                    WHERE ot.objectType = ? AND t.objectID = ?
                    LIMIT 1
                ');
                $statement->execute([$objectType, $sourceCategoryID]);
                $text = $statement->fetchSingleColumn();
                if ($text !== false && $text !== '') {
                    return (string) $text;
                }
            }
        }

        return '';
    }
}
