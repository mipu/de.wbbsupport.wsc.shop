<?php

namespace wcf\data\product;

use wcf\data\DatabaseObject;
use wcf\system\request\IRouteController;
use wcf\system\request\LinkHandler;
use wcf\system\WCF;

/**
 * @property-read int $productID
 * @property-read int $categoryID
 * @property-read string $title
 * @property-read string $description
 * @property-read string $shortDescription
 * @property-read string $packageIdentifier
 * @property-read int $price
 * @property-read int $currencyID
 * @property-read string $productType
 * @property-read int $membershipID
 * @property-read int $membershipDuration
 * @property-read int $isDisabled
 * @property-read int $isFeatured
 * @property-read int $showOrder
 * @property-read int $cumulativeLikes
 * @property-read int $time
 * @property-read int $updateTime
 */
class Product extends DatabaseObject implements IRouteController
{
    protected static $databaseTableName = 'wbbs1_product';
    public function __toString(): string
    {
        return $this->getTitle();
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function isFree(): bool
    {
        return $this->productType === 'free' || $this->price <= 0;
    }

    public function supportsDirectDownload(): bool
    {
        if ($this->productType === 'membership') {
            return false;
        }

        return $this->productType === 'free' || $this->price <= 0;
    }

    public function getFormattedPrice(): string
    {
        if ($this->isFree()) {
            return WCF::getLanguage()->get('wbb.shop.product.price.free');
        }

        return \number_format($this->price / 100, 2, ',', '.') . ' €';
    }

    public function getLink(): string
    {
        return LinkHandler::getInstance()->getLink('ProductDetail', ['id' => $this->productID]);
    }

    /**
     * UploadFormField erwartet beim Bearbeiten ein Array (keine DB-Spalte).
     *
     * @return list<string>
     */
    public function getCoverImageUploadFileLocations(): array
    {
        return [];
    }

    /**
     * @return list<string>
     */
    public function getGalleryImagesUploadFileLocations(): array
    {
        return [];
    }
}
