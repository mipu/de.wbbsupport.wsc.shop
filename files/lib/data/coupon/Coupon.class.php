<?php

namespace wcf\data\coupon;

use wcf\data\DatabaseObject;

/**
 * @property-read int $couponID
 * @property-read string $code
 * @property-read string $discountType
 * @property-read int $discountValue
 * @property-read int $maxRedemptions
 * @property-read int $redemptionCount
 * @property-read int $minOrderValue
 * @property-read int|null $validFrom
 * @property-read int|null $validTo
 * @property-read int $isDisabled
 * @property-read string $productIDs
 * @property-read int $time
 */
class Coupon extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_coupon';
    public function isValid(int $orderTotal = 0, int $productID = 0): bool
    {
        if ($this->isDisabled) {
            return false;
        }

        $now = TIME_NOW;
        if ($this->validFrom && $this->validFrom > $now) {
            return false;
        }
        if ($this->validTo && $this->validTo < $now) {
            return false;
        }
        if ($this->maxRedemptions > 0 && $this->redemptionCount >= $this->maxRedemptions) {
            return false;
        }
        if ($this->minOrderValue > 0 && $orderTotal < $this->minOrderValue) {
            return false;
        }
        if ($this->productIDs !== '' && $productID > 0) {
            $allowed = \array_map('intval', \explode(',', $this->productIDs));
            if (!\in_array($productID, $allowed, true)) {
                return false;
            }
        }

        return true;
    }

    public function calculateDiscount(int $orderTotal): int
    {
        if ($this->discountType === 'percent') {
            return (int) \round($orderTotal * $this->discountValue / 100);
        }

        return \min($this->discountValue, $orderTotal);
    }

    public function getFormattedDiscountValue(): string
    {
        if ($this->discountType === 'percent') {
            return $this->discountValue . ' %';
        }

        return \number_format($this->discountValue / 100, 2, ',', '.') . ' €';
    }
}
