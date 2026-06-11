<?php

namespace wcf\acp\page;

use wcf\data\membership\MembershipList;
use wcf\page\SortablePage;

class MembershipListPage extends SortablePage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.membership.list';

    public $templateName = 'membershipList';

    public $objectListClassName = MembershipList::class;

    public $neededPermissions = ['admin.shop.canManageMemberships'];

    public $validSortFields = ['membershipID', 'title', 'time'];

    public $defaultSortField = 'title';
}
