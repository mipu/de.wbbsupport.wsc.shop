<?php

namespace wcf\data\order;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static Order create(array $parameters = [])
 * @method Order getDecoratedObject()
 * @mixin Order
 */
class OrderEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = Order::class;
}
