<?php

namespace wcf\data\membership;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static Membership create(array $parameters = [])
 * @method Membership getDecoratedObject()
 * @mixin Membership
 */
class MembershipEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = Membership::class;
}
