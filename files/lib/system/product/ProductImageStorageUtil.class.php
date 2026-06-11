<?php

namespace wcf\system\product;

use wcf\system\request\LinkHandler;
use wcf\system\ShopOption;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

final class ProductImageStorageUtil
{
    public static function getStoragePath(): string
    {
        $path = ShopOption::get('wbb_shop_image_storage_path');
        if ($path === '') {
            $path = WCF_DIR . 'files/shop-products/images/';
        }

        if (!\str_ends_with($path, '/') && !\str_ends_with($path, '\\')) {
            $path .= '/';
        }

        if (!\is_dir($path) && !@\mkdir($path, 0755, true) && !\is_dir($path)) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.image.storageNotWritable'));
        }

        return $path;
    }

    public static function getUrl(string $filename): string
    {
        return LinkHandler::getInstance()->getLink('ProductImageFile', [
            'filename' => $filename,
        ]);
    }

    public static function resolveFilePath(string $filename): string
    {
        return self::getStoragePath() . $filename;
    }
}
