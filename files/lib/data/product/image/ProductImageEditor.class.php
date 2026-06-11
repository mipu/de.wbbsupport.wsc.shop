<?php

namespace wcf\data\product\image;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static ProductImage create(array $parameters = [])
 * @method ProductImage getDecoratedObject()
 * @mixin ProductImage
 */
class ProductImageEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = ProductImage::class;
}
