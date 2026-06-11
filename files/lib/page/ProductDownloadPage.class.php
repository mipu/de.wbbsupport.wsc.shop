<?php

namespace wcf\page;

use wcf\data\product\Product;
use wcf\system\page\ShopPageObjectIdUtil;
use wcf\system\product\FreeProductDownloadHandler;
use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

class ProductDownloadPage extends AbstractPage
{
    public $useTemplate = false;

    public $neededPermissions = ['user.shop.canPurchase'];

    public $objectID = 0;

    public function readParameters()
    {
        parent::readParameters();

        $this->objectID = ShopPageObjectIdUtil::readObjectID($this->objectID);
        if ($this->objectID <= 0) {
            throw new IllegalLinkException();
        }
    }

    public function readData()
    {
        parent::readData();

        if (!WCF::getUser()->userID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.download.loginRequired'));
        }

        $product = new Product($this->objectID);
        if (!$product->productID || $product->isDisabled) {
            throw new IllegalLinkException();
        }

        (new FreeProductDownloadHandler())->download(WCF::getUser()->userID, $product);
    }
}
