<?php

namespace wcf\system\importer;

use wcf\system\WCF;

/**
 * Liest Produktbeschreibungen aus VieCode Shop (direkte Spalten, Text-Tabellen, WCF-Text-API).
 */
final class VieCodeProductContentResolver
{
    private VieCodeSchemaHelper $schema;

    public function __construct(?VieCodeSchemaHelper $schema = null)
    {
        $this->schema = $schema ?? new VieCodeSchemaHelper();
    }

    /**
     * @param array<string, mixed> $productRow
     * @return array{description: string, shortDescription: string}
     */
    public function resolve(int $productID, array $productRow): array
    {
        $description = (string) $this->schema->pickValue($productRow, [
            'description',
            'productDescription',
            'longDescription',
        ], '');

        $shortDescription = (string) $this->schema->pickValue($productRow, [
            'shortDescription',
            'teaser',
            'shortDesc',
            'excerpt',
        ], '');

        if ($description === '') {
            $description = $this->resolveFromTextTable($productID, [
                'description',
                'productDescription',
                'longDescription',
                'content',
            ]);
        }

        if ($shortDescription === '') {
            $shortDescription = $this->resolveFromTextTable($productID, [
                'shortDescription',
                'teaser',
                'shortDesc',
                'excerpt',
                'invoiceDescription',
            ]);
        }

        if ($description === '') {
            $description = $this->resolveFromWcfText($productID, [
                'com.viecode.shop.product.description',
                'com.viecode.shop.product.content',
                'shop.product.description',
                'viecode.shop.product.description',
            ]);
        }

        if ($shortDescription === '') {
            $shortDescription = $this->resolveFromWcfText($productID, [
                'com.viecode.shop.product.teaser',
                'com.viecode.shop.product.shortDescription',
                'shop.product.teaser',
                'viecode.shop.product.teaser',
            ]);
        }

        return [
            'description' => $description,
            'shortDescription' => $shortDescription,
        ];
    }

    /**
     * @param list<string> $fieldNames
     */
    private function resolveFromTextTable(int $productID, array $fieldNames): string
    {
        $table = $this->schema->resolveProductTextTable();
        if ($table === null) {
            return '';
        }

        $productColumn = $this->schema->pickColumn($table, ['productID', 'product_id', 'objectID']) ?? 'productID';
        $fieldColumn = $this->schema->pickColumn($table, ['field', 'fieldName', 'name', 'type']);
        $textColumn = $this->schema->pickColumn($table, ['text', 'content', 'message', 'value']) ?? 'text';
        $languageColumn = $this->schema->pickColumn($table, ['languageID', 'language_id']);

        if ($fieldColumn !== null) {
            foreach ($fieldNames as $fieldName) {
                $sql = 'SELECT ' . $textColumn . ' FROM ' . $table . ' WHERE ' . $productColumn . ' = ? AND ' . $fieldColumn . ' = ?';
                $params = [$productID, $fieldName];
                if ($languageColumn !== null) {
                    $sql .= ' AND (' . $languageColumn . ' = ? OR ' . $languageColumn . ' IS NULL) ORDER BY ' . $languageColumn . ' DESC';
                    $params[] = WCF::getLanguage()->getLanguageID();
                }
                $sql .= ' LIMIT 1';

                $statement = WCF::getDB()->prepare($sql);
                $statement->execute($params);
                $text = $statement->fetchSingleColumn();
                if ($text !== false && $text !== '') {
                    return (string) $text;
                }
            }

            return '';
        }

        $statement = WCF::getDB()->prepare('
            SELECT ' . $textColumn . ' FROM ' . $table . ' WHERE ' . $productColumn . ' = ? LIMIT 1
        ');
        $statement->execute([$productID]);
        $text = $statement->fetchSingleColumn();

        return $text !== false ? (string) $text : '';
    }

    /**
     * @param list<string> $objectTypes
     */
    private function resolveFromWcfText(int $productID, array $objectTypes): string
    {
        if (!$this->schema->tableExists('wcf1_text') || !$this->schema->tableExists('wcf1_object_type')) {
            return '';
        }

        foreach ($objectTypes as $objectType) {
            $statement = WCF::getDB()->prepare('
                SELECT t.text
                FROM wcf1_text t
                INNER JOIN wcf1_object_type ot ON ot.objectTypeID = t.objectTypeID
                WHERE ot.objectType = ? AND t.objectID = ?
                ORDER BY t.languageID = ? DESC, t.languageID ASC
                LIMIT 1
            ');
            $statement->execute([$objectType, $productID, WCF::getLanguage()->getLanguageID()]);
            $text = $statement->fetchSingleColumn();
            if ($text !== false && $text !== '') {
                return (string) $text;
            }
        }

        return '';
    }
}
