<?php

namespace wcf\system\product;

use wcf\data\product\review\ProductReview;
use wcf\data\product\review\ProductReviewEditor;
use wcf\data\product\review\ProductReviewList;
use wcf\data\product\Product;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

final class ProductReviewManager
{
    private static ?bool $tableExists = null;

    private static function isAvailable(): bool
    {
        if (self::$tableExists === null) {
            try {
                WCF::getDB()->prepare('SELECT 1 FROM wbbs1_product_review LIMIT 1')->execute();
                self::$tableExists = true;
            } catch (\Exception) {
                self::$tableExists = false;
            }
        }

        return self::$tableExists;
    }

    public static function hasUserReviewed(int $productID, int $userID): bool
    {
        if (!self::isAvailable() || $userID <= 0) {
            return false;
        }

        $statement = WCF::getDB()->prepare('
            SELECT 1
            FROM wbbs1_product_review
            WHERE productID = ? AND userID = ?
            LIMIT 1
        ');
        $statement->execute([$productID, $userID]);

        return (bool) $statement->fetchSingleColumn();
    }

    public function create(int $productID, int $userID, int $rating, string $title, string $message): int
    {
        if (!self::isAvailable()) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.review.unavailable'));
        }

        $product = new Product($productID);
        if (!$product->productID || $product->isDisabled) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.error.invalidProduct'));
        }

        if ($userID <= 0) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.review.loginRequired'));
        }

        if ($rating < 1 || $rating > 5) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.review.invalidRating'));
        }

        $title = \trim($title);
        $message = \trim($message);
        if ($title === '' && $message === '') {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.review.empty'));
        }

        $existing = WCF::getDB()->prepare('
            SELECT reviewID FROM wbbs1_product_review
            WHERE userID = ? AND productID = ?
        ');
        $existing->execute([$userID, $productID]);
        if ($existing->fetchSingleColumn()) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.review.alreadyExists'));
        }

        $review = ProductReviewEditor::create([
            'productID' => $productID,
            'userID' => $userID,
            'rating' => $rating,
            'title' => $title,
            'message' => $message,
            'isDisabled' => 0,
            'time' => TIME_NOW,
        ]);

        return $review->reviewID;
    }

    public function delete(int $reviewID): void
    {
        $review = ProductReviewEditor::createFromID($reviewID);
        if (!$review->reviewID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.review.notFound'));
        }

        $review->delete();
    }

    public function setDisabled(int $reviewID, bool $disabled): void
    {
        $review = ProductReviewEditor::createFromID($reviewID);
        if (!$review->reviewID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.review.notFound'));
        }

        $review->update(['isDisabled' => $disabled ? 1 : 0]);
    }

    /**
     * @return list<ProductReview>
     */
    public static function getByProduct(int $productID, int $limit = 0): array
    {
        if (!self::isAvailable()) {
            return [];
        }

        $list = new ProductReviewList();
        $list->getByProduct($productID);
        if ($limit > 0) {
            $list->sqlLimit = $limit;
        }
        $list->readObjects();

        return $list->getObjects();
    }

    /**
     * @return array{average: float, count: int}
     */
    public static function getRatingSummary(int $productID): array
    {
        if (!self::isAvailable()) {
            return ['average' => 0.0, 'count' => 0];
        }

        $statement = WCF::getDB()->prepare('
            SELECT AVG(rating) AS averageRating, COUNT(*) AS reviewCount
            FROM wbbs1_product_review
            WHERE productID = ? AND isDisabled = 0
        ');
        $statement->execute([$productID]);
        $row = $statement->fetch(\PDO::FETCH_ASSOC);

        return [
            'average' => $row ? \round((float) $row['averageRating'], 1) : 0.0,
            'count' => $row ? (int) $row['reviewCount'] : 0,
        ];
    }

    /**
     * @return list<array{review: ProductReview, productTitle: string}>
     */
    public static function getRecent(int $limit = 5): array
    {
        if (!self::isAvailable()) {
            return [];
        }

        $list = new ProductReviewList();
        $list->getRecentEnabled($limit);
        $list->readObjects();

        $reviews = [];
        foreach ($list->getObjects() as $review) {
            $product = new Product($review->productID);
            if (!$product->productID || $product->isDisabled) {
                continue;
            }

            $reviews[] = [
                'review' => $review,
                'productTitle' => $product->title,
            ];
        }

        return $reviews;
    }
}
