<?php

namespace wcf\page;

use wcf\data\product\page\ProductPage;
use wcf\data\product\Product;
use wcf\system\page\ShopPageObjectIdUtil;
use wcf\system\html\ShopHtmlUtil;
use wcf\system\product\ProductPageHelper;
use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;

class ProductSubpageDetailPage extends AbstractPage
{
    public $neededPermissions = ['user.shop.canViewShop'];

    public $templateName = 'productSubpage';

    /** @var Product */
    public $product;

    /** @var ProductPage */
    public $subpage;

    public $objectID = 0;

    public $pageID = 0;

    public $slug = '';

    public function readParameters()
    {
        parent::readParameters();

        $this->objectID = ShopPageObjectIdUtil::readObjectID($this->objectID);
        if (isset($_REQUEST['pageID'])) {
            $this->pageID = \intval($_REQUEST['pageID']);
        }
        if (isset($_REQUEST['slug'])) {
            $this->slug = (string) $_REQUEST['slug'];
        }

        if ($this->objectID <= 0) {
            throw new IllegalLinkException();
        }

        $this->product = new Product($this->objectID);
        if (!$this->product->productID || $this->product->isDisabled) {
            throw new IllegalLinkException();
        }

        if ($this->pageID > 0) {
            $this->subpage = new ProductPage($this->pageID);
        } elseif ($this->slug !== '') {
            $this->subpage = ProductPageHelper::getBySlug($this->objectID, $this->slug);
        } else {
            throw new IllegalLinkException();
        }

        if (!$this->subpage || !$this->subpage->pageID || $this->subpage->isDisabled) {
            throw new IllegalLinkException();
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        \wcf\system\WCF::getTPL()->assign([
            'product' => $this->product,
            'subpage' => $this->subpage,
            'subpageContent' => ShopHtmlUtil::prepareForOutput(
                $this->subpage->content,
                $this->subpage->pageID,
                ShopHtmlUtil::MESSAGE_OBJECT_TYPE_PRODUCT_SUBPAGE,
            ),
            'subpages' => ProductPageHelper::getByProduct($this->product->productID),
        ]);
    }
}
