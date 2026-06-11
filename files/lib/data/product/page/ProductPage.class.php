<?php

namespace wcf\data\product\page;

use wcf\data\DatabaseObject;

/**
 * @property-read int $pageID
 * @property-read int $productID
 * @property-read string $title
 * @property-read string $slug
 * @property-read string $content
 * @property-read int $showOrder
 * @property-read int $isDisabled
 * @property-read int $time
 */
class ProductPage extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_product_page';
}
