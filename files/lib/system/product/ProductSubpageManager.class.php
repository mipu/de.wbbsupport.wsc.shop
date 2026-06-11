<?php

namespace wcf\system\product;

use wcf\data\product\page\ProductPageEditor;
use wcf\data\product\ProductEditor;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

final class ProductSubpageManager
{
    public function create(
        int $productID,
        string $title,
        string $slug,
        string $content,
        int $showOrder = 0,
        bool $isDisabled = false,
    ): int {
        $this->assertProduct($productID);

        $title = \trim($title);
        if ($title === '') {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.subpage.titleRequired'));
        }

        $slug = ProductPageHelper::slugify($slug !== '' ? $slug : $title);
        $slug = ProductPageHelper::ensureUniqueSlug($productID, $slug);

        if ($showOrder <= 0) {
            $showOrder = $this->getNextShowOrder($productID);
        }

        $page = ProductPageEditor::create([
            'productID' => $productID,
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'showOrder' => $showOrder,
            'isDisabled' => $isDisabled ? 1 : 0,
            'time' => TIME_NOW,
        ]);

        return $page->pageID;
    }

    public function update(
        int $pageID,
        string $title,
        string $slug,
        string $content,
        int $showOrder = 0,
        bool $isDisabled = false,
    ): void {
        $page = ProductPageEditor::createFromID($pageID);
        if (!$page->pageID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.subpage.notFound'));
        }

        $title = \trim($title);
        if ($title === '') {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.subpage.titleRequired'));
        }

        $slug = ProductPageHelper::slugify($slug !== '' ? $slug : $title);
        $slug = ProductPageHelper::ensureUniqueSlug($page->productID, $slug, $page->pageID);

        $page->update([
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'showOrder' => $showOrder > 0 ? $showOrder : $page->showOrder,
            'isDisabled' => $isDisabled ? 1 : 0,
        ]);
    }

    public function delete(int $pageID): void
    {
        $page = ProductPageEditor::createFromID($pageID);
        if (!$page->pageID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.subpage.notFound'));
        }

        $page->delete();
    }

    private function assertProduct(int $productID): void
    {
        $product = ProductEditor::createFromID($productID);
        if (!$product->productID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.error.invalidProduct'));
        }
    }

    private function getNextShowOrder(int $productID): int
    {
        $statement = WCF::getDB()->prepare('SELECT MAX(showOrder) FROM wbbs1_product_page WHERE productID = ?');
        $statement->execute([$productID]);
        $max = $statement->fetchSingleColumn();

        return $max !== false ? ((int) $max + 1) : 0;
    }
}
