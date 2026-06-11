<?php

namespace wcf\data\license;

use wcf\data\DatabaseObjectList;

/**
 * @method License current()
 * @method License[] getObjects()
 * @method License|null search($objectID)
 * @property License[] $objects
 */
class LicenseList extends DatabaseObjectList
{
    public function getByUser(int $userID): void
    {
        $this->getConditionBuilder()->add('wbbs1_license.userID = ?', [$userID]);
    }

    public function getByPackageAndCredentials(string $packageIdentifier, string $licenseKey, string $serialNumber): void
    {
        $this->getConditionBuilder()->add('wbbs1_license.packageIdentifier = ?', [$packageIdentifier]);
        $this->getConditionBuilder()->add('wbbs1_license.licenseKey = ?', [$licenseKey]);
        $this->getConditionBuilder()->add('wbbs1_license.serialNumber = ?', [$serialNumber]);
        $this->getConditionBuilder()->add('wbbs1_license.isActive = ?', [1]);
    }
}
