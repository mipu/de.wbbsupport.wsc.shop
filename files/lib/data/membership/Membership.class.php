<?php

namespace wcf\data\membership;

use wcf\data\DatabaseObject;

/**
 * @property-read int $membershipID
 * @property-read string $title
 * @property-read string $description
 * @property-read int $groupID
 * @property-read int $durationDays
 * @property-read int $price
 * @property-read int $isDisabled
 * @property-read int $time
 */
class Membership extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_membership';
    public function getFormattedPrice(): string
    {
        return \number_format($this->price / 100, 2, ',', '.') . ' €';
    }
}
