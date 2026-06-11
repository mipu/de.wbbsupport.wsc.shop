<?php

namespace wcf\data\order;

use wcf\data\DatabaseObjectList;

/**
 * @method Order current()
 * @method Order[] getObjects()
 * @method Order|null search($objectID)
 * @property Order[] $objects
 */
class OrderList extends DatabaseObjectList
{
    public function __construct()
    {
        parent::__construct();
        $this->sqlOrderBy = 'wbbs1_order.time DESC';
    }

    public function getByUser(int $userID): void
    {
        $this->getConditionBuilder()->add('wbbs1_order.userID = ?', [$userID]);
    }
}
