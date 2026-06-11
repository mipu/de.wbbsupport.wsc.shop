<?php

namespace wcf\data\membership;

use wcf\data\AbstractDatabaseObjectAction;

/**
 * @method Membership create()
 * @method MembershipEditor[] getObjects()
 * @method MembershipEditor getSingleObject()
 */
class MembershipAction extends AbstractDatabaseObjectAction
{
    protected $permissionsCreate = ['admin.shop.canManageMemberships'];
    protected $permissionsUpdate = ['admin.shop.canManageMemberships'];
    protected $permissionsDelete = ['admin.shop.canManageMemberships'];
    protected $requireACP = ['create', 'update', 'delete'];
}
