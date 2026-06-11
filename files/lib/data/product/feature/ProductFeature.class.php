<?php

namespace wcf\data\product\feature;

use wcf\data\DatabaseObject;

/**
 * @property-read int $featureID
 * @property-read int $productID
 * @property-read string $title
 * @property-read string $description
 * @property-read int $showOrder
 * @property-read int $time
 */
class ProductFeature extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_product_feature';
}
