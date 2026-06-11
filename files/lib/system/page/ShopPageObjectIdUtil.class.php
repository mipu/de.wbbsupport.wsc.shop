<?php

namespace wcf\system\page;

/**
 * Liest die Objekt-ID für Shop-Seiten aus der WCF-Routing-Logik.
 */
final class ShopPageObjectIdUtil
{
    public static function readObjectID(int $objectID): int
    {
        if ($objectID > 0) {
            return $objectID;
        }

        if (isset($_REQUEST['objectID'])) {
            $objectID = \intval($_REQUEST['objectID']);
            if ($objectID > 0) {
                return $objectID;
            }
        }

        if (isset($_REQUEST['id'])) {
            $objectID = \intval($_REQUEST['id']);
            if ($objectID > 0) {
                return $objectID;
            }
        }

        return 0;
    }
}
