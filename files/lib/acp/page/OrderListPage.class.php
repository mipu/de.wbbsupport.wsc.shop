<?php

namespace wcf\acp\page;

use wcf\data\order\OrderList;
use wcf\page\SortablePage;

class OrderListPage extends SortablePage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.order.list';

    public $templateName = 'orderList';

    public $objectListClassName = OrderList::class;

    public $neededPermissions = ['admin.shop.canManageOrders'];

    public $validSortFields = ['orderID', 'orderNumber', 'total', 'time', 'status'];

    public $defaultSortField = 'time';

    public $sortOrder = 'DESC';
}
