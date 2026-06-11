<?php

namespace wcf\acp\page;

use wcf\data\product\file\ProductFileList;
use wcf\data\product\Product;
use wcf\system\package\PackageStorageUtil;
use wcf\system\package\PackageUploadHandler;
use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;
use wcf\system\exception\NamedUserException;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class ProductPackagePage extends AbstractPage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.product.list';

    public $templateName = 'productPackage';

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

        $handler = new PackageUploadHandler();

        try {
            if (isset($_POST['uploadPackage']) && isset($_FILES['packageFile'])) {
                $result = $handler->upload(
                    $this->productID,
                    $_FILES['packageFile'],
                    !empty($_POST['setAsLatest'])
                );
                $this->successMessage = WCF::getLanguage()->getDynamicVariable('wbb.shop.package.uploadSuccess', [
                    'version' => $result['version'],
                    'identifier' => $result['packageIdentifier'],
                ]);
                if (!empty($result['identifierNormalized'])) {
                    $this->successMessage .= ' ' . WCF::getLanguage()->getDynamicVariable('wbb.shop.package.identifierNormalized', [
                        'identifier' => $result['packageIdentifier'],
                    ]);
                }
                $this->product = new Product($this->productID);
            } elseif (isset($_POST['deleteFileID'])) {
                $handler->delete(\intval($_POST['deleteFileID']));
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.package.deleteSuccess');
            } elseif (isset($_POST['setLatestFileID'])) {
                $handler->setLatest(\intval($_POST['setLatestFileID']));
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.package.setLatestSuccess');
            }
        } catch (NamedUserException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        $fileList = new ProductFileList();
        $fileList->getByProduct($this->productID);
        $fileList->readObjects();

        $latestVersion = '';
        foreach ($fileList as $file) {
            if ($file->isLatest) {
                $latestVersion = $file->version;
                break;
            }
        }

        WCF::getTPL()->assign([
            'product' => $this->product,
            'packageFiles' => $fileList->getObjects(),
            'latestVersion' => $latestVersion,
            'storagePath' => PackageStorageUtil::getStoragePath(),
            'successMessage' => $this->successMessage,
            'errorMessage' => $this->errorMessage,
        ]);
    }
}
