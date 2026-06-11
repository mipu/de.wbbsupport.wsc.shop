<?php

namespace wcf\system\product;

use wcf\data\product\Product;
use wcf\system\license\LicenseManager;
use wcf\system\package\PackageStorageUtil;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

/**
 * Stellt kostenlose Download-Produkte direkt bereit (ohne Kasse).
 */
final class FreeProductDownloadHandler
{
    public function download(int $userID, Product $product): void
    {
        if (!$product->supportsDirectDownload()) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.download.notFree'));
        }

        $file = ProductFileHelper::resolveLatestFile($product);

        if ($file === null) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.download.noFile'));
        }

        if ($product->packageIdentifier !== '') {
            $licenseManager = new LicenseManager();
            if (!$licenseManager->hasLicenseForUserProduct($userID, $product->productID)) {
                $licenseManager->createLicense(
                    $userID,
                    $product->productID,
                    $product->packageIdentifier,
                    0
                );
            }
        }

        $path = PackageStorageUtil::resolveFilePath($file['filename']);
        if (!\is_readable($path)) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.download.noFile'));
        }

        WCF::getDB()->prepare('UPDATE wbbs1_product_file SET downloads = downloads + 1 WHERE fileID = ?')
            ->execute([$file['fileID']]);

        \header('Content-Type: application/octet-stream');
        \header('Content-Disposition: attachment; filename="' . $file['filename'] . '"');
        \header('Content-Length: ' . \filesize($path));
        \readfile($path);
        exit;
    }
}
