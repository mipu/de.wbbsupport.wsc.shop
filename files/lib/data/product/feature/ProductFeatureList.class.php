<?php

namespace wcf\data\product\feature;

use wcf\data\DatabaseObjectList;

/**
 * @method ProductFeature current()
 * @method ProductFeature[] getObjects()
 * @method ProductFeature|null search($objectID)
 * @property ProductFeature[] $objects
 */
class ProductFeatureList extends DatabaseObjectList
{
    public function __construct()
    {
        parent::__construct();
        $this->sqlOrderBy = 'wbbs1_product_feature.showOrder ASC, wbbs1_product_feature.featureID ASC';
    }

    public function getByProduct(int $productID): void
    {
        $this->getConditionBuilder()->add('wbbs1_product_feature.productID = ?', [$productID]);
    }
}
