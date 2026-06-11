<?php

namespace wcf\data\product\page;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static ProductPage create(array $parameters = [])
 * @method ProductPage getDecoratedObject()
 * @mixin ProductPage
 */
class ProductPageEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = ProductPage::class;
}
