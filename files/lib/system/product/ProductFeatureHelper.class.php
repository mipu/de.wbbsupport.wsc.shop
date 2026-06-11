<?php

namespace wcf\system\product;

use wcf\data\product\feature\ProductFeatureList;
use wcf\data\product\page\ProductPageList;

final class ProductFeatureHelper
{
    /**
     * @return list<ProductFeature>
     */
    public static function getByProduct(int $productID): array
    {
        $list = new ProductFeatureList();
        $list->getByProduct($productID);
        $list->readObjects();

        return \array_values($list->getObjects());
    }
}
