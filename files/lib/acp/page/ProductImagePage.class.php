<?php

namespace wcf\acp\page;

use wcf\data\product\image\ProductImageList;
use wcf\data\product\Product;
use wcf\system\product\ProductImageStorageUtil;
use wcf\system\product\ProductImageUploadHandler;
use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;
use wcf\system\exception\NamedUserException;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class ProductImagePage extends AbstractPage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.product.list';

    public $templateName = 'productImage';

    public $neededPermissions = ['admin.shop.canManageProducts'];

    public $productID = 0;

    /** @var Product|null */
    public $product;

    public $successMessage = '';

    public $errorMessage = '';

    public function readParameters()
    {
        parent::readParameters();
        $this->productID = \intval($_REQUEST['id'] ?? 0);
        if ($this->productID <= 0) {
            throw new IllegalLinkException();
        }
    }

    public function readData()
    {
        parent::readData();

        $this->product = new Product($this->productID);
        if (!$this->product->productID) {
            throw new IllegalLinkException();
        }

        if (!ShopCsrfUtil::isValidPostRequest()) {
            return;
        }

        $handler = new ProductImageUploadHandler();

        try {
            if (isset($_POST['uploadImage']) && isset($_FILES['imageFile'])) {
                $handler->upload(
                    $this->productID,
                    $_FILES['imageFile'],
                    (string) ($_POST['imageType'] ?? 'gallery'),
                    (string) ($_POST['imageTitle'] ?? ''),
                    !empty($_POST['setAsCover'])
                );
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.image.uploadSuccess');
            } elseif (isset($_POST['deleteImageID'])) {
                $handler->delete(\intval($_POST['deleteImageID']));
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.image.deleteSuccess');
            } elseif (isset($_POST['setCoverImageID'])) {
                $handler->setCover(\intval($_POST['setCoverImageID']));
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.image.setCoverSuccess');
            }
        } catch (NamedUserException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        $imageList = new ProductImageList();
        $imageList->getByProduct($this->productID);
        $imageList->readObjects();

        WCF::getTPL()->assign([
            'product' => $this->product,
            'productImages' => $imageList->getObjects(),
            'storagePath' => ProductImageStorageUtil::getStoragePath(),
            'successMessage' => $this->successMessage,
            'errorMessage' => $this->errorMessage,
        ]);
    }
}
