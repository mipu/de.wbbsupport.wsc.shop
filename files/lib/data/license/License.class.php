<?php

namespace wcf\data\license;

use wcf\data\DatabaseObject;

/**
 * @property-read int $licenseID
 * @property-read int $userID
 * @property-read int $productID
 * @property-read string $packageIdentifier
 * @property-read string $licenseKey
 * @property-read string $serialNumber
 * @property-read int $orderID
 * @property-read int $isActive
 * @property-read int|null $validTo
 * @property-read int $time
 */
class License extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_license';
    public function isValid(): bool
    {
        if (!$this->isActive) {
            return false;
        }
        if ($this->validTo && $this->validTo < TIME_NOW) {
            return false;
        }

        return true;
    }
}
