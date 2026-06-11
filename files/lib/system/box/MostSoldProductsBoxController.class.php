<?php

namespace wcf\system\box;

use wcf\system\product\ProductRankingHelper;

final class MostSoldProductsBoxController extends AbstractProductRankingBoxController
{
    protected function getProducts(): array
    {
        return ProductRankingHelper::getMostSold(20);
    }
}
