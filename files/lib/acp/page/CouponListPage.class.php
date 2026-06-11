<?php

namespace wcf\acp\page;

use wcf\data\coupon\CouponList;
use wcf\page\SortablePage;

class CouponListPage extends SortablePage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.coupon.list';

    public $templateName = 'couponList';

    public $objectListClassName = CouponList::class;

    public $neededPermissions = ['admin.shop.canManageCoupons'];

    public $validSortFields = ['couponID', 'code', 'time'];

    public $defaultSortField = 'code';
}
