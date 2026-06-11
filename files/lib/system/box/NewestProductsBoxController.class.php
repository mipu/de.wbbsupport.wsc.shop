<?php

namespace wcf\system\box;

use wcf\data\product\Product;
use wcf\system\product\ProductRankingHelper;

final class NewestProductsBoxController extends AbstractProductRankingBoxController
{
    protected function getProducts(): array
    {
        return ProductRankingHelper::getNewest(20);
    }
}
