<?php

namespace wcf\data\coupon;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static Coupon create(array $parameters = [])
 * @method Coupon getDecoratedObject()
 * @mixin Coupon
 */
class CouponEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = Coupon::class;
}
