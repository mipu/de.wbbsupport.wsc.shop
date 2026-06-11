<?php

namespace wcf\data\product;

use wcf\data\like\object\AbstractLikeObject;
use wcf\data\product\ProductEditor;
use wcf\data\reaction\object\IReactionObject;
use wcf\data\like\Like;
use wcf\system\request\LinkHandler;

/**
 * @mixin Product
 */
class LikeableProduct extends AbstractLikeObject implements IReactionObject
{
    protected static $baseClass = Product::class;

    public function getTitle(): string
    {
        return $this->getDecoratedObject()->getTitle();
    }

    public function getURL()
    {
        return LinkHandler::getInstance()->getLink('ProductDetail', ['id' => $this->productID]);
    }

    public function getUserID()
    {
        return 0;
    }

    public function getObjectID()
    {
        return $this->productID;
    }

    public function updateLikeCounter($cumulativeLikes)
    {
        ProductEditor::createFromID($this->productID)->update([
            'cumulativeLikes' => $cumulativeLikes,
        ]);
    }

    public function getLanguageID()
    {
        return null;
    }

    public function sendNotification(Like $like)
    {
    }
}
