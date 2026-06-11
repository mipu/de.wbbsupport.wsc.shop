<?php

namespace wcf\system\box;

use wcf\system\product\ProductRankingHelper;

final class MostDownloadedProductsBoxController extends AbstractProductRankingBoxController
{
    protected function getProducts(): array
    {
        return ProductRankingHelper::getMostDownloaded(20);
    }
}
