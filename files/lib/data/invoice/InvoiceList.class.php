<?php

namespace wcf\data\invoice;

use wcf\data\DatabaseObjectList;

/**
 * @method Invoice current()
 * @method Invoice[] getObjects()
 * @method Invoice|null search($objectID)
 * @property Invoice[] $objects
 */
class InvoiceList extends DatabaseObjectList
{
    public function getByUser(int $userID): void
    {
        $this->getConditionBuilder()->add('wbbs1_invoice.userID = ?', [$userID]);
    }
}
