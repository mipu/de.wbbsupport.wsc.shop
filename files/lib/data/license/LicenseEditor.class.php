<?php

namespace wcf\data\license;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static License create(array $parameters = [])
 * @method License getDecoratedObject()
 * @mixin License
 */
class LicenseEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = License::class;
}
