<?php

namespace wcf\data\product\file;

use wcf\data\AbstractDatabaseObjectAction;

/**
 * @method ProductFile create()
 * @method ProductFileEditor[] getObjects()
 * @method ProductFileEditor getSingleObject()
 */
class ProductFileAction extends AbstractDatabaseObjectAction
{
    protected $permissionsDelete = ['admin.shop.canManageProducts'];
    protected $requireACP = ['delete'];
}
