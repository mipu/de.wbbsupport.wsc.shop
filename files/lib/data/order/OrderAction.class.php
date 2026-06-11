<?php

namespace wcf\data\order;

use wcf\data\AbstractDatabaseObjectAction;

/**
 * @method Order create()
 * @method OrderEditor[] getObjects()
 * @method OrderEditor getSingleObject()
 */
class OrderAction extends AbstractDatabaseObjectAction
{
    protected $permissionsUpdate = ['admin.shop.canManageOrders'];
    protected $permissionsDelete = ['admin.shop.canManageOrders'];
    protected $requireACP = ['update', 'delete'];
}
