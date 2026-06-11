<?php

namespace wcf\data\product\review;

use wcf\data\DatabaseObject;
use wcf\data\product\Product;
use wcf\data\user\UserProfile;
use wcf\system\cache\runtime\UserProfileRuntimeCache;
use wcf\system\request\LinkHandler;
use wcf\util\StringUtil;

/**
 * @property-read int $reviewID
 * @property-read int $productID
 * @property-read int $userID
 * @property-read int $rating
 * @property-read string $title
 * @property-read string $message
 * @property-read int $isDisabled
 * @property-read int $time
 */
class ProductReview extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_product_review';

    public function getProduct(): Product
    {
        return new Product($this->productID);
    }

    public function getUserProfile(): UserProfile
    {
        return UserProfileRuntimeCache::getInstance()->getObject($this->userID);
    }

    public function getProductLink(): string
    {
        return LinkHandler::getInstance()->getLink('ProductDetail', ['id' => $this->productID]);
    }

    public function getFormattedRating(): string
    {
        return \str_repeat('★', $this->rating) . \str_repeat('☆', 5 - $this->rating);
    }

    public function getFormattedMessage(): string
    {
        return \nl2br(StringUtil::encodeHTML($this->message), false);
    }
}
