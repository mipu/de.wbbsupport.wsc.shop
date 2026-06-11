<?php

namespace wcf\system\license;

use wcf\data\license\LicenseEditor;
use wcf\system\WCF;

/**
 * Verwaltet Plugin-Lizenzen für den Paketserver.
 */
final class LicenseManager
{
    public function hasLicenseForUserProduct(int $userID, int $productID): bool
    {
        $statement = WCF::getDB()->prepare('
            SELECT COUNT(*) FROM wbbs1_license
            WHERE userID = ? AND productID = ? AND isActive = 1
        ');
        $statement->execute([$userID, $productID]);

        return (int) $statement->fetchSingleColumn() > 0;
    }

    public function createLicense(int $userID, int $productID, string $packageIdentifier, int $orderID = 0): int
    {
        $licenseKey = $this->generateKey('LIC');
        $serialNumber = $this->generateKey('SN');

        $license = LicenseEditor::create([
            'userID' => $userID,
            'productID' => $productID,
            'packageIdentifier' => $packageIdentifier,
            'licenseKey' => $licenseKey,
            'serialNumber' => $serialNumber,
            'orderID' => $orderID,
            'isActive' => 1,
            'validTo' => null,
            'time' => TIME_NOW,
        ]);

        return $license->licenseID;
    }

    private function generateKey(string $prefix): string
    {
        $segments = [];
        for ($i = 0; $i < 4; $i++) {
            $segments[] = \strtoupper(\substr(\bin2hex(\random_bytes(2)), 0, 4));
        }

        return $prefix . '-' . \implode('-', $segments);
    }
}
