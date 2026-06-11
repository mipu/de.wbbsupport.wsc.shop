<?php

namespace wcf\system\product;

use wcf\data\product\Product;
use wcf\data\product\ProductList;
use wcf\system\WCF;

final class ProductRankingHelper
{
    /**
     * @return list<Product>
     */
    public static function getNewest(int $limit = 5): array
    {
        $list = new ProductList();
        $list->getEnabledProducts();
        $list->sqlOrderBy = 'wbbs1_product.updateTime DESC, wbbs1_product.time DESC, wbbs1_product.productID DESC';
        if ($limit > 0) {
            $list->sqlLimit = $limit;
        }
        $list->readObjects();

        return $list->getObjects();
    }

    /**
     * @return list<Product>
     */
    public static function getMostDownloaded(int $limit = 5): array
    {
        $limit = \max(1, $limit);
        $sql = '
            SELECT p.*
            FROM wbbs1_product p
            INNER JOIN (
                SELECT productID, SUM(downloads) AS totalDownloads
                FROM wbbs1_product_file
                GROUP BY productID
                HAVING totalDownloads > 0
            ) stats ON stats.productID = p.productID
            WHERE p.isDisabled = 0
            ORDER BY stats.totalDownloads DESC, p.productID DESC
            LIMIT ' . $limit;
        $statement = WCF::getDB()->prepare($sql);
        $statement->execute();

        return self::mapRows($statement->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @return list<Product>
     */
    public static function getMostSold(int $limit = 5): array
    {
        $limit = \max(1, $limit);
        $sql = '
            SELECT p.*
            FROM wbbs1_product p
            INNER JOIN (
                SELECT oi.productID, SUM(oi.quantity) AS totalSold
                FROM wbbs1_order_item oi
                INNER JOIN wbbs1_order o ON o.orderID = oi.orderID
                WHERE o.status NOT IN (\'cancelled\', \'refunded\')
                GROUP BY oi.productID
                HAVING totalSold > 0
            ) stats ON stats.productID = p.productID
            WHERE p.isDisabled = 0
            ORDER BY stats.totalSold DESC, p.productID DESC
            LIMIT ' . $limit;
        $statement = WCF::getDB()->prepare($sql);
        $statement->execute();

        return self::mapRows($statement->fetchAll(\PDO::FETCH_ASSOC));
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @return list<Product>
     */
    private static function mapRows(array $rows): array
    {
        $products = [];
        foreach ($rows as $row) {
            $products[] = new Product((int) $row['productID'], $row);
        }

        return $products;
    }
}
