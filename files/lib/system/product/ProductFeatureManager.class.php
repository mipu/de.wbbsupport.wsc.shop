<?php

namespace wcf\system\product;

use wcf\data\product\feature\ProductFeatureEditor;
use wcf\data\product\ProductEditor;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

final class ProductFeatureManager
{
    public function create(int $productID, string $title, string $description = '', int $showOrder = 0): int
    {
        $this->assertProduct($productID);
        $title = \trim($title);
        if ($title === '') {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.feature.titleRequired'));
        }

        if ($showOrder <= 0) {
            $showOrder = $this->getNextShowOrder($productID);
        }

        $feature = ProductFeatureEditor::create([
            'productID' => $productID,
            'title' => $title,
            'description' => $description,
            'showOrder' => $showOrder,
            'time' => TIME_NOW,
        ]);

        return $feature->featureID;
    }

    public function update(int $featureID, string $title, string $description = '', int $showOrder = 0): void
    {
        $feature = ProductFeatureEditor::createFromID($featureID);
        if (!$feature->featureID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.feature.notFound'));
        }

        $title = \trim($title);
        if ($title === '') {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.feature.titleRequired'));
        }

        $feature->update([
            'title' => $title,
            'description' => $description,
            'showOrder' => $showOrder > 0 ? $showOrder : $feature->showOrder,
        ]);
    }

    public function delete(int $featureID): void
    {
        $feature = ProductFeatureEditor::createFromID($featureID);
        if (!$feature->featureID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.feature.notFound'));
        }

        $feature->delete();
    }

    private function assertProduct(int $productID): void
    {
        $product = ProductEditor::createFromID($productID);
        if (!$product->productID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.error.invalidProduct'));
        }
    }

    private function getNextShowOrder(int $productID): int
    {
        $statement = WCF::getDB()->prepare('SELECT MAX(showOrder) FROM wbbs1_product_feature WHERE productID = ?');
        $statement->execute([$productID]);
        $max = $statement->fetchSingleColumn();

        return $max !== false ? ((int) $max + 1) : 0;
    }
}
