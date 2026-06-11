<?php

namespace wcf\page;

use Laminas\Diactoros\Response\RedirectResponse;
use wcf\data\product\Product;
use wcf\system\cart\CartManager;
use wcf\system\product\ProductFileHelper;
use wcf\page\AbstractPage;
use wcf\system\exception\NamedUserException;
use wcf\system\request\LinkHandler;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class CartPage extends AbstractPage
{
    public $neededPermissions = ['user.shop.canPurchase'];

    public $templateName = 'cart';

    public $action = '';

    public function readParameters()
    {
        parent::readParameters();

        if (isset($_REQUEST['action'])) {
            $this->action = $_REQUEST['action'];
        }
    }

    public function readData()
    {
        parent::readData();

        if (!WCF::getUser()->userID) {
            return;
        }

        $cartManager = new CartManager();
        $productID = \intval($_REQUEST['productID'] ?? 0);

        if ($this->action === 'add' && $productID > 0 && ShopCsrfUtil::isValidPostRequest()) {
            $product = new Product($productID);
            if (!$product->productID || $product->isDisabled) {
                throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.error.invalidProduct'));
            }
            if ($product->supportsDirectDownload()) {
                if (!ProductFileHelper::hasDownloadableFile($productID)) {
                    throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.download.noFile'));
                }
                return new RedirectResponse(LinkHandler::getInstance()->getLink('ProductDownload', [
                    'id' => $productID,
                ]));
            }
            $cartManager->addProduct(WCF::getUser()->userID, $productID);
        } elseif ($this->action === 'remove' && $productID > 0 && ShopCsrfUtil::isValidPostRequest()) {
            $cartManager->removeProduct(WCF::getUser()->userID, $productID);
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        $cartManager = new CartManager();
        WCF::getTPL()->assign([
            'cartItems' => WCF::getUser()->userID ? $cartManager->getItems(WCF::getUser()->userID) : [],
            'cartTotal' => WCF::getUser()->userID ? $cartManager->getTotal(WCF::getUser()->userID) : 0,
            'cartTotalFormatted' => WCF::getUser()->userID
                ? \number_format($cartManager->getTotal(WCF::getUser()->userID) / 100, 2, ',', '.') . ' €'
                : '0,00 €',
        ]);
    }
}
