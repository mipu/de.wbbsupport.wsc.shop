<?php

namespace wcf\acp\page;

use wcf\data\product\category\ProductCategoryList;
use wcf\page\SortablePage;

class CategoryListPage extends SortablePage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.category.list';

    public $templateName = 'productCategoryList';

    public $objectListClassName = ProductCategoryList::class;

    public $neededPermissions = ['admin.shop.canManageProducts'];

    public $validSortFields = ['categoryID', 'title', 'showOrder', 'time'];

    public $defaultSortField = 'showOrder';
}
