<?php

namespace wcf\system\box;

use wcf\system\product\ProductReviewManager;
use wcf\system\WCF;

final class ProductReviewsBoxController extends AbstractBoxController
{
    /** @var list<string> */
    protected static $supportedPositions = [
        'sidebarLeft',
        'sidebarRight',
        'contentTop',
        'contentBottom',
    ];

    protected function loadContent(): void
    {
        $limit = $this->box->limit > 0 ? $this->box->limit : 5;
        $reviews = ProductReviewManager::getRecent($limit);
        if ($reviews === []) {
            $this->content = '<p class="info">' . WCF::getLanguage()->get('wbb.shop.review.none') . '</p>';

            return;
        }

        $this->content = WCF::getTPL()->fetch('boxProductReviews', 'wcf', [
            'boxReviews' => $reviews,
        ], true);
    }
}
