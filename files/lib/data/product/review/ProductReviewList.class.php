<?php

namespace wcf\data\product\review;

use wcf\data\DatabaseObjectList;

/**
 * @method ProductReview current()
 * @method ProductReview[] getObjects()
 * @method ProductReview|null search($objectID)
 * @property ProductReview[] $objects
 */
class ProductReviewList extends DatabaseObjectList
{
    public function __construct()
    {
        parent::__construct();
        $this->sqlOrderBy = 'wbbs1_product_review.time DESC';
    }

    public function getByProduct(int $productID, bool $enabledOnly = true): void
    {
        $this->getConditionBuilder()->add('wbbs1_product_review.productID = ?', [$productID]);
        if ($enabledOnly) {
            $this->getConditionBuilder()->add('wbbs1_product_review.isDisabled = ?', [0]);
        }
    }

    public function getRecentEnabled(int $limit = 5): void
    {
        $this->getConditionBuilder()->add('wbbs1_product_review.isDisabled = ?', [0]);
        if ($limit > 0) {
            $this->sqlLimit = $limit;
        }
    }
}
