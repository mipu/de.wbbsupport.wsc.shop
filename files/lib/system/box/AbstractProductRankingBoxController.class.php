<?php

namespace wcf\system\box;

use wcf\data\product\Product;
use wcf\system\product\ProductImageHelper;
use wcf\system\WCF;

abstract class AbstractProductRankingBoxController extends AbstractBoxController
{
    /** @var list<string> */
    protected static $supportedPositions = [
        'sidebarLeft',
        'sidebarRight',
        'contentTop',
        'contentBottom',
    ];

    /**
     * @return list<Product>
     */
    abstract protected function getProducts(): array;

    protected function loadContent(): void
    {
        $limit = $this->box->limit > 0 ? $this->box->limit : 5;
        $products = $this->getProductsForLimit($limit);
        if ($products === []) {
            $this->content = '<p class="info">' . WCF::getLanguage()->get('wbb.shop.product.none') . '</p>';

            return;
        }

        $productIDs = [];
        foreach ($products as $product) {
            $productIDs[] = $product->productID;
        }

        $this->content = WCF::getTPL()->fetch('boxProductList', 'wcf', [
            'boxProducts' => $products,
            'coverImages' => ProductImageHelper::getCoversForProducts($productIDs),
        ], true);
    }

    /**
     * @return list<Product>
     */
    protected function getProductsForLimit(int $limit): array
    {
        return \array_slice($this->getProducts(), 0, $limit);
    }
}
