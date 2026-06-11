<?php

namespace wcf\system\html;

use wcf\system\html\input\HtmlInputProcessor;
use wcf\system\html\output\HtmlOutputProcessor;

final class ShopHtmlUtil
{
    public const MESSAGE_OBJECT_TYPE_PRODUCT_DESCRIPTION = 'de.wbbsupport.wsc.shop.product.description';
    public const MESSAGE_OBJECT_TYPE_PRODUCT_SUBPAGE = 'de.wbbsupport.wsc.shop.product.subpage';

    public static function sanitize(
        string $html,
        string $messageObjectType = self::MESSAGE_OBJECT_TYPE_PRODUCT_DESCRIPTION,
    ): string {
        if ($html === '') {
            return '';
        }

        $processor = new HtmlInputProcessor();
        $processor->process($html, $messageObjectType, 500000);

        return $processor->getHtml();
    }

    public static function prepareForOutput(
        string $html,
        int $objectID = 0,
        string $messageObjectType = self::MESSAGE_OBJECT_TYPE_PRODUCT_DESCRIPTION,
    ): string {
        if ($html === '') {
            return '';
        }

        $processor = new HtmlOutputProcessor();
        $processor->process($html, $messageObjectType, $objectID);

        return $processor->getHtml();
    }
}
