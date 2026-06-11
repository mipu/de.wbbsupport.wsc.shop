<?php

namespace wcf\data;

/**
 * WCF 6.2 kompatibler Editor mit createFromID().
 */
abstract class ShopDatabaseObjectEditor extends DatabaseObjectEditor
{
    public static function createFromID(int|string $objectID): static
    {
        $baseClass = static::$baseClass;

        return new static(new $baseClass($objectID));
    }
}
