<?php

namespace wcf\data\order;

use wcf\data\DatabaseObject;

/**
 * @property-read int $orderID
 * @property-read string $orderNumber
 * @property-read int $userID
 * @property-read int $total
 * @property-read int $discount
 * @property-read int $couponID
 * @property-read string $paymentMethod
 * @property-read string $status
 * @property-read string $paymentReference
 * @property-read string $billingAddress
 * @property-read int $time
 * @property-read int $paidTime
 */
class Order extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_order';
    public function getFormattedTotal(): string
    {
        return \number_format($this->total / 100, 2, ',', '.') . ' €';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
