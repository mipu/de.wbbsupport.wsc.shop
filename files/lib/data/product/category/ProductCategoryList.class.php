<?php

namespace wcf\data\product\category;

use wcf\data\DatabaseObjectList;

/**
 * @method ProductCategory current()
 * @method ProductCategory[] getObjects()
 * @method ProductCategory|null search($objectID)
 * @property ProductCategory[] $objects
 */
class ProductCategoryList extends DatabaseObjectList
{
    public function __construct()
    {
        parent::__construct();
        $this->sqlOrderBy = 'wbbs1_category.showOrder ASC, wbbs1_category.title ASC';
    }

    public function getActiveCategories(): void
    {
        $this->getConditionBuilder()->add('wbbs1_category.isDisabled = ?', [0]);
    }
}
