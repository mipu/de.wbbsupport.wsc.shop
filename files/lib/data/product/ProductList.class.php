<?php

namespace wcf\data\product;

use wcf\data\DatabaseObjectList;

/**
 * @method Product current()
 * @method Product[] getObjects()
 * @method Product|null search($objectID)
 * @property Product[] $objects
 */
class ProductList extends DatabaseObjectList
{
    public function __construct()
    {
        parent::__construct();
        $this->sqlOrderBy = 'wbbs1_product.showOrder ASC, wbbs1_product.title ASC';
    }

    public function getEnabledProducts(): void
    {
        $this->getConditionBuilder()->add('wbbs1_product.isDisabled = ?', [0]);
    }

    public function getByCategory(int $categoryID): void
    {
        $this->getConditionBuilder()->add('wbbs1_product.categoryID = ?', [$categoryID]);
    }
}
