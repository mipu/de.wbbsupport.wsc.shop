<?php

namespace wcf\data\product\category;

use wcf\data\DatabaseObject;

/**
 * @property-read int $categoryID
 * @property-read string $title
 * @property-read string $description
 * @property-read int $showOrder
 * @property-read int $isDisabled
 * @property-read int $time
 */
class ProductCategory extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_category';
}
