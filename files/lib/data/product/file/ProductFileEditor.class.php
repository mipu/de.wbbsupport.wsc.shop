<?php

namespace wcf\data\product\file;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static ProductFile create(array $parameters = [])
 * @method ProductFile getDecoratedObject()
 * @mixin ProductFile
 */
class ProductFileEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = ProductFile::class;
}
