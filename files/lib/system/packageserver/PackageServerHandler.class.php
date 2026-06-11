<?php

namespace wcf\system\packageserver;

use wcf\data\license\LicenseList;
use wcf\data\product\ProductList;
use wcf\system\package\PackageStorageUtil;
use wcf\system\WCF;

/**
 * WoltLab-kompatibler Paketserver (Vortex-Format).
 *
 * Endpunkt: /shop-package-server/?packageName=...&packageVersion=...
 * Authentifizierung: licenseKey + serialNumber als HTTP-Basic oder Query-Parameter.
 */
final class PackageServerHandler
{
    public function handleRequest(): void
    {
        $packageName = $_GET['packageName'] ?? '';
        $packageVersion = $_GET['packageVersion'] ?? '';

        if ($packageName === '') {
            $this->sendUpdateList();
            return;
        }

        $this->sendPackage($packageName, $packageVersion);
    }

    private function sendUpdateList(): void
    {
        $productList = new ProductList();
        $productList->getConditionBuilder()->add('wbbs1_product.isDisabled = ?', [0]);
        $productList->getConditionBuilder()->add('wbbs1_product.packageIdentifier <> ?', ['']);
        $productList->readObjects();

        $xml = new \DOMDocument('1.0', 'UTF-8');
        $xml->formatOutput = true;
        $root = $xml->createElement('packages');
        $xml->appendChild($root);

        foreach ($productList as $product) {
            $packageNode = $xml->createElement('package');
            $packageNode->setAttribute('name', $product->packageIdentifier);

            $versionStatement = WCF::getDB()->prepare('
                SELECT version FROM wbbs1_product_file
                WHERE productID = ? AND isLatest = 1
                ORDER BY time DESC LIMIT 1
            ');
            $versionStatement->execute([$product->productID]);
            $version = $versionStatement->fetchSingleColumn() ?: '1.0.0';

            $versionNode = $xml->createElement('version', $version);
            $packageNode->appendChild($versionNode);
            $root->appendChild($packageNode);
        }

        $this->sendXml($xml);
    }

    private function sendPackage(string $packageName, string $packageVersion): void
    {
        $licenseKey = $_GET['licenseKey'] ?? $_SERVER['PHP_AUTH_USER'] ?? '';
        $serialNumber = $_GET['serialNumber'] ?? $_SERVER['PHP_AUTH_PW'] ?? '';

        if ($licenseKey === '' || $serialNumber === '') {
            \header('HTTP/1.1 401 Unauthorized');
            echo 'Authentication required.';
            exit;
        }

        $licenseList = new LicenseList();
        $licenseList->getByPackageAndCredentials($packageName, $licenseKey, $serialNumber);
        $licenseList->readObjects();
        if (\count($licenseList) === 0) {
            \header('HTTP/1.1 403 Forbidden');
            echo 'Invalid license.';
            exit;
        }

        $license = $licenseList->current();
        if (!$license->isValid()) {
            \header('HTTP/1.1 403 Forbidden');
            echo 'License expired.';
            exit;
        }

        $fileStatement = WCF::getDB()->prepare('
            SELECT pf.* FROM wbbs1_product_file pf
            INNER JOIN wbbs1_product p ON p.productID = pf.productID
            WHERE p.packageIdentifier = ?
            AND (? = \'\' OR pf.version = ?)
            ORDER BY pf.isLatest DESC, pf.time DESC
            LIMIT 1
        ');
        $fileStatement->execute([$packageName, $packageVersion, $packageVersion]);
        $file = $fileStatement->fetch(\PDO::FETCH_ASSOC);

        if (!$file) {
            \header('HTTP/1.1 404 Not Found');
            echo 'Package not found.';
            exit;
        }

        $path = PackageStorageUtil::resolveFilePath($file['filename']);
        if (!\is_readable($path)) {
            \header('HTTP/1.1 404 Not Found');
            echo 'Package file missing.';
            exit;
        }

        WCF::getDB()->prepare('UPDATE wbbs1_product_file SET downloads = downloads + 1 WHERE fileID = ?')
            ->execute([$file['fileID']]);

        \header('Content-Type: application/octet-stream');
        \header('Content-Disposition: attachment; filename="' . $file['filename'] . '"');
        \header('Content-Length: ' . \filesize($path));
        \readfile($path);
        exit;
    }

    private function sendXml(\DOMDocument $xml): void
    {
        \header('Content-Type: application/xml; charset=utf-8');
        echo $xml->saveXML();
        exit;
    }
}
