<?php

namespace wcf\data\product\review;

use wcf\data\ShopDatabaseObjectEditor;

/**
 * @method static ProductReview create(array $parameters = [])
 * @method ProductReview getDecoratedObject()
 * @mixin ProductReview
 */
class ProductReviewEditor extends ShopDatabaseObjectEditor
{
    protected static $baseClass = ProductReview::class;
}
