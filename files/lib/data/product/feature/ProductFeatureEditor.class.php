<?php

namespace wcf\data\product\feature;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static ProductFeature create(array $parameters = [])
 * @method ProductFeature getDecoratedObject()
 * @mixin ProductFeature
 */
class ProductFeatureEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = ProductFeature::class;
}
