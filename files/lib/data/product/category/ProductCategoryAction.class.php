<?php

namespace wcf\data\product\category;

use wcf\data\AbstractDatabaseObjectAction;

/**
 * @method ProductCategory create()
 * @method ProductCategoryEditor[] getObjects()
 * @method ProductCategoryEditor getSingleObject()
 */
class ProductCategoryAction extends AbstractDatabaseObjectAction
{
    protected $permissionsCreate = ['admin.shop.canManageProducts'];
    protected $permissionsUpdate = ['admin.shop.canManageProducts'];
    protected $permissionsDelete = ['admin.shop.canManageProducts'];
    protected $requireACP = ['create', 'update', 'delete'];
}
