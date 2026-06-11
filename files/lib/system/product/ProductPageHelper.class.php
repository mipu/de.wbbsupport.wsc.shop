<?php

namespace wcf\system\product;

use wcf\data\product\page\ProductPage;
use wcf\data\product\page\ProductPageList;
use wcf\system\WCF;

final class ProductPageHelper
{
    /**
     * @return list<ProductPage>
     */
    public static function getByProduct(int $productID, bool $activeOnly = true): array
    {
        $list = new ProductPageList();
        $list->getByProduct($productID, $activeOnly);
        $list->readObjects();

        return \array_values($list->getObjects());
    }

    public static function getBySlug(int $productID, string $slug): ?ProductPage
    {
        $statement = WCF::getDB()->prepare('
            SELECT * FROM wbbs1_product_page
            WHERE productID = ? AND slug = ? AND isDisabled = 0
            LIMIT 1
        ');
        $statement->execute([$productID, $slug]);
        $row = $statement->fetch(\PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        return new ProductPage(null, $row);
    }

    public static function slugify(string $title): string
    {
        $slug = \strtolower(\trim($title));
        $slug = (string) \preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = \trim($slug, '-');

        return $slug !== '' ? $slug : 'page';
    }

    public static function ensureUniqueSlug(int $productID, string $slug, ?int $excludePageID = null): string
    {
        $base = $slug;
        $counter = 1;

        while (self::slugExists($productID, $slug, $excludePageID)) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private static function slugExists(int $productID, string $slug, ?int $excludePageID): bool
    {
        $sql = 'SELECT pageID FROM wbbs1_product_page WHERE productID = ? AND slug = ?';
        $params = [$productID, $slug];
        if ($excludePageID !== null) {
            $sql .= ' AND pageID <> ?';
            $params[] = $excludePageID;
        }
        $sql .= ' LIMIT 1';

        $statement = WCF::getDB()->prepare($sql);
        $statement->execute($params);

        return $statement->fetch() !== false;
    }
}
