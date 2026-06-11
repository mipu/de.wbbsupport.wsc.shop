<?php

namespace wcf\data\license;

use wcf\data\AbstractDatabaseObjectAction;

/**
 * @method License create()
 * @method LicenseEditor[] getObjects()
 * @method LicenseEditor getSingleObject()
 */
class LicenseAction extends AbstractDatabaseObjectAction
{
    protected $permissionsUpdate = ['admin.shop.canManageOrders'];
    protected $permissionsDelete = ['admin.shop.canManageOrders'];
    protected $requireACP = ['update', 'delete'];
}
