<?php

namespace wcf\data\product;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static Product create(array $parameters = [])
 * @method Product getDecoratedObject()
 * @mixin Product
 */
class ProductEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = Product::class;
}
