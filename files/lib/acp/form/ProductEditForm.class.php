<?php

namespace wcf\acp\form;

use wcf\acp\page\ProductImagePage;
use wcf\acp\page\ProductPackagePage;
use wcf\data\product\image\ProductImageList;
use wcf\data\product\Product;
use wcf\system\exception\IllegalLinkException;
use wcf\system\request\LinkHandler;
use wcf\system\WCF;

class ProductEditForm extends ProductAddForm
{
    public $formAction = 'update';

    public $templateName = 'wbbShopProductAdd';

    #[\Override]
    public function readParameters()
    {
        parent::readParameters();

        if (isset($_REQUEST['id'])) {
            $this->formObject = new Product(\intval($_REQUEST['id']));

            if (!$this->formObject->getObjectID()) {
                throw new IllegalLinkException();
            }
        }
    }

    #[\Override]
    public function save()
    {
        $this->additionalFields = [
            'updateTime' => TIME_NOW,
        ];

        parent::save();
    }

    #[\Override]
    public function assignVariables()
    {
        parent::assignVariables();

        if (!$this->formObject instanceof Product) {
            return;
        }

        $productID = $this->formObject->getObjectID();

        $imageList = new ProductImageList();
        $imageList->getByProduct($productID);
        $imageList->readObjects();

        WCF::getTPL()->assign([
            'productPackageLink' => LinkHandler::getInstance()->getControllerLink(ProductPackagePage::class, [
                'id' => $productID,
            ]),
            'productImageLink' => LinkHandler::getInstance()->getControllerLink(ProductImagePage::class, [
                'id' => $productID,
            ]),
            'productImages' => $imageList->getObjects(),
        ]);
    }
}
