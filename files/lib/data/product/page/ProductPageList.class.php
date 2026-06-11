<?php

namespace wcf\data\product\page;

use wcf\data\DatabaseObjectList;

/**
 * @method ProductPage current()
 * @method ProductPage[] getObjects()
 * @method ProductPage|null search($objectID)
 * @property ProductPage[] $objects
 */
class ProductPageList extends DatabaseObjectList
{
    public function __construct()
    {
        parent::__construct();
        $this->sqlOrderBy = 'wbbs1_product_page.showOrder ASC, wbbs1_product_page.pageID ASC';
    }

    public function getByProduct(int $productID, bool $activeOnly = false): void
    {
        $this->getConditionBuilder()->add('wbbs1_product_page.productID = ?', [$productID]);
        if ($activeOnly) {
            $this->getConditionBuilder()->add('wbbs1_product_page.isDisabled = ?', [0]);
        }
    }
}
