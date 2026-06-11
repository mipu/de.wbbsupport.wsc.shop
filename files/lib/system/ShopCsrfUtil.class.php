<?php

namespace wcf\system;

/**
 * CSRF-Prüfung für Legacy-Controller (AbstractPage), die keine automatische XSRF-Middleware nutzen.
 */
final class ShopCsrfUtil
{
    public static function isValidPostRequest(): bool
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            return false;
        }

        return self::validate();
    }

    public static function validate(): bool
    {
        $token = (string) ($_POST['t'] ?? $_SERVER['HTTP_X_XSRF_TOKEN'] ?? '');
        if ($token === '' || $token === 'NOT_MODIFIED') {
            $token = (string) ($_COOKIE['XSRF-TOKEN'] ?? '');
        }

        if ($token === '') {
            return false;
        }

        return WCF::getSession()->checkSecurityToken($token);
    }
}
