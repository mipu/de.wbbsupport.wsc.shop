<?php

namespace wcf\system\importer;

use wcf\system\WCF;

/**
 * Hilfsfunktionen zur Erkennung von VieCode-Shop-Tabellen und Spalten.
 */
final class VieCodeSchemaHelper
{
    /** @var array<string, bool> */
    private static array $tableCache = [];

    /** @var array<string, array<string, true>> */
    private static array $columnCache = [];

    public function tableExists(string $table): bool
    {
        if (isset(self::$tableCache[$table])) {
            return self::$tableCache[$table];
        }

        try {
            WCF::getDB()->prepare('SELECT 1 FROM ' . $table . ' LIMIT 1')->execute();
            self::$tableCache[$table] = true;
        } catch (\Exception $e) {
            self::$tableCache[$table] = false;
        }

        return self::$tableCache[$table];
    }

    /**
     * @return list<string>
     */
    public function getColumns(string $table): array
    {
        if (isset(self::$columnCache[$table])) {
            return \array_keys(self::$columnCache[$table]);
        }

        self::$columnCache[$table] = [];
        if (!$this->tableExists($table)) {
            return [];
        }

        $statement = WCF::getDB()->prepare('SHOW COLUMNS FROM ' . $table);
        $statement->execute();
        while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
            self::$columnCache[$table][$row['Field']] = true;
        }

        return \array_keys(self::$columnCache[$table]);
    }

    public function hasColumn(string $table, string $column): bool
    {
        $this->getColumns($table);

        return isset(self::$columnCache[$table][$column]);
    }

    /**
     * @param list<string> $candidates
     */
    public function pickColumn(string $table, array $candidates): ?string
    {
        foreach ($candidates as $column) {
            if ($this->hasColumn($table, $column)) {
                return $column;
            }
        }

        return null;
    }

    /**
     * @param list<string> $candidates
     */
    public function pickValue(array $row, array $candidates, mixed $default = null): mixed
    {
        foreach ($candidates as $column) {
            if (\array_key_exists($column, $row) && $row[$column] !== null && $row[$column] !== '') {
                return $row[$column];
            }
        }

        return $default;
    }

    public function resolveOrderItemTable(): ?string
    {
        foreach (['shop1_order_item', 'shop1_order_product', 'shop1_order_position'] as $table) {
            if ($this->tableExists($table)) {
                return $table;
            }
        }

        return null;
    }

    public function resolveInvoiceTable(): ?string
    {
        foreach (['shop1_invoice', 'shop1_order_invoice'] as $table) {
            if ($this->tableExists($table)) {
                return $table;
            }
        }

        return null;
    }

    public function resolveProductFileTable(): ?string
    {
        foreach ([
            'shop1_product_file',
            'shop1_product_package',
            'shop1_product_download',
            'shop1_download',
            'shop1_package',
        ] as $table) {
            if ($this->tableExists($table)) {
                return $table;
            }
        }

        return null;
    }

    public function resolveProductTextTable(): ?string
    {
        foreach ([
            'shop1_product_text',
            'shop1_product_content',
            'shop1_product_description',
        ] as $table) {
            if ($this->tableExists($table)) {
                return $table;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public function resolveProductImageTables(): array
    {
        $tables = [];
        foreach ([
            'shop1_product_image',
            'shop1_product_screenshot',
            'shop1_product_media',
            'shop1_product_gallery',
            'shop1_screenshot',
            'shop1_image',
        ] as $table) {
            if ($this->tableExists($table)) {
                $tables[] = $table;
            }
        }

        return $tables;
    }

    /**
     * @return list<string>
     */
    public function resolveProductFeatureTables(): array
    {
        $tables = [];
        foreach ([
            'shop1_product_feature',
            'shop1_product_function',
            'shop1_product_functions',
            'shop1_product_attribute',
        ] as $table) {
            if ($this->tableExists($table)) {
                $tables[] = $table;
            }
        }

        return $tables;
    }

    /**
     * @return list<string>
     */
    public function resolveProductPageTables(): array
    {
        $tables = [];
        foreach ([
            'shop1_product_page',
            'shop1_product_subpage',
            'shop1_product_help',
            'shop1_product_tab',
        ] as $table) {
            if ($this->tableExists($table)) {
                $tables[] = $table;
            }
        }

        return $tables;
    }

    public function resolveCategoryTable(): ?string
    {
        foreach ([
            'shop1_category',
            'shop1_product_category',
        ] as $table) {
            if ($this->tableExists($table)) {
                return $table;
            }
        }

        return null;
    }
}
