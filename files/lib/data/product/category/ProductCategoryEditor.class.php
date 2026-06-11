<?php

namespace wcf\data\product\category;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static ProductCategory create(array $parameters = [])
 * @method ProductCategory getDecoratedObject()
 * @mixin ProductCategory
 */
class ProductCategoryEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = ProductCategory::class;
}
