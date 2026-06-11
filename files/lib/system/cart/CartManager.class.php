<?php

namespace wcf\system\cart;

use wcf\data\product\Product;
use wcf\data\product\ProductList;
use wcf\system\WCF;

/**
 * Persistierter Warenkorb pro Benutzer.
 */
final class CartManager
{
    public function addProduct(int $userID, int $productID, int $quantity = 1): void
    {
        $statement = WCF::getDB()->prepare('
            SELECT cartItemID, quantity FROM wbbs1_cart_item
            WHERE userID = ? AND productID = ?
        ');
        $statement->execute([$userID, $productID]);
        $existing = $statement->fetch(\PDO::FETCH_ASSOC);

        if ($existing) {
            WCF::getDB()->prepare('UPDATE wbbs1_cart_item SET quantity = ? WHERE cartItemID = ?')
                ->execute([(int) $existing['quantity'] + $quantity, $existing['cartItemID']]);
        } else {
            WCF::getDB()->prepare('
                INSERT INTO wbbs1_cart_item (userID, productID, quantity, time)
                VALUES (?, ?, ?, ?)
            ')->execute([$userID, $productID, $quantity, TIME_NOW]);
        }
    }

    public function removeProduct(int $userID, int $productID): void
    {
        WCF::getDB()->prepare('DELETE FROM wbbs1_cart_item WHERE userID = ? AND productID = ?')
            ->execute([$userID, $productID]);
    }

    public function clear(int $userID): void
    {
        WCF::getDB()->prepare('DELETE FROM wbbs1_cart_item WHERE userID = ?')
            ->execute([$userID]);
    }

    /**
     * @return array<int, array{product: Product, quantity: int}>
     */
    public function getItems(int $userID): array
    {
        $statement = WCF::getDB()->prepare('SELECT productID, quantity FROM wbbs1_cart_item WHERE userID = ?');
        $statement->execute([$userID]);
        $rows = $statement->fetchAll(\PDO::FETCH_ASSOC);
        if ($rows === []) {
            return [];
        }

        $productIDs = \array_column($rows, 'productID');
        $productList = new ProductList();
        $productList->getConditionBuilder()->add('wbbs1_product.productID IN (?)', [$productIDs]);
        $productList->readObjects();
        $products = $productList->getObjects();

        $items = [];
        foreach ($rows as $row) {
            if (isset($products[$row['productID']])) {
                $items[$row['productID']] = [
                    'product' => $products[$row['productID']],
                    'quantity' => (int) $row['quantity'],
                ];
            }
        }

        return $items;
    }

    public function getTotal(int $userID): int
    {
        $total = 0;
        foreach ($this->getItems($userID) as $item) {
            $total += $item['product']->price * $item['quantity'];
        }

        return $total;
    }
}
