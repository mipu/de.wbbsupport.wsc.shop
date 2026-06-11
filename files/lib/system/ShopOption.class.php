<?php

namespace wcf\system;

/**
 * Liest Shop-Optionen über die von WCF bereitgestellten PHP-Konstanten.
 */
final class ShopOption
{
    public static function get(string $optionName): mixed
    {
        $constantName = \strtoupper($optionName);

        return \defined($constantName) ? \constant($constantName) : '';
    }

    public static function isEnabled(): bool
    {
        return \defined('WBB_SHOP_ENABLED') && WBB_SHOP_ENABLED;
    }
}
