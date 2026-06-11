<?php

namespace wcf\system\package;

use wcf\system\ShopOption;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

/**
 * Speicherpfad für WoltLab-Paketarchive (.tar.gz).
 */
final class PackageStorageUtil
{
    public static function getStoragePath(): string
    {
        $path = ShopOption::get('wbb_shop_package_storage_path');
        if ($path === '') {
            $path = WCF_DIR . 'files/shop-packages/';
        }

        if (!\str_ends_with($path, '/') && !\str_ends_with($path, '\\')) {
            $path .= '/';
        }

        if (!\is_dir($path) && !@\mkdir($path, 0755, true) && !\is_dir($path)) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.package.storageNotWritable'));
        }

        return $path;
    }

    public static function resolveFilePath(string $filename): string
    {
        return self::getStoragePath() . $filename;
    }
}
