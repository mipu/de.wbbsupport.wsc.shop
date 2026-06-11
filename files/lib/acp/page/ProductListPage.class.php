<?php

namespace wcf\acp\page;

use wcf\data\product\ProductList;
use wcf\page\SortablePage;

class ProductListPage extends SortablePage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.product.list';

    public $templateName = 'productList';

    public $objectListClassName = ProductList::class;

    public $neededPermissions = ['admin.shop.canManageProducts'];

    public $validSortFields = ['productID', 'title', 'showOrder', 'price', 'time'];

    public $defaultSortField = 'showOrder';
}
