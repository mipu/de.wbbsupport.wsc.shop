<?php

namespace wcf\acp\page;

use wcf\data\product\page\ProductPageList;
use wcf\data\product\Product;
use wcf\system\product\ProductSubpageManager;
use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;
use wcf\system\exception\NamedUserException;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class ProductSubpagePage extends AbstractPage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.product.list';

    public $templateName = 'productSubpage';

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

        $manager = new ProductSubpageManager();

        try {
            if (isset($_POST['addSubpage'])) {
                $manager->create(
                    $this->productID,
                    (string) ($_POST['title'] ?? ''),
                    (string) ($_POST['slug'] ?? ''),
                    \wcf\system\html\ShopHtmlUtil::sanitize(
                        (string) ($_POST['content'] ?? ''),
                        \wcf\system\html\ShopHtmlUtil::MESSAGE_OBJECT_TYPE_PRODUCT_SUBPAGE,
                    ),
                    (int) ($_POST['showOrder'] ?? 0),
                    !empty($_POST['isDisabled']),
                );
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.subpage.createSuccess');
            } elseif (isset($_POST['updatePageID'])) {
                $manager->update(
                    (int) $_POST['updatePageID'],
                    (string) ($_POST['title'] ?? ''),
                    (string) ($_POST['slug'] ?? ''),
                    \wcf\system\html\ShopHtmlUtil::sanitize(
                        (string) ($_POST['content'] ?? ''),
                        \wcf\system\html\ShopHtmlUtil::MESSAGE_OBJECT_TYPE_PRODUCT_SUBPAGE,
                    ),
                    (int) ($_POST['showOrder'] ?? 0),
                    !empty($_POST['isDisabled']),
                );
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.subpage.updateSuccess');
            } elseif (isset($_POST['deletePageID'])) {
                $manager->delete((int) $_POST['deletePageID']);
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.subpage.deleteSuccess');
            }
        } catch (NamedUserException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        $pageList = new ProductPageList();
        $pageList->getByProduct($this->productID);
        $pageList->readObjects();

        WCF::getTPL()->assign([
            'product' => $this->product,
            'subpages' => $pageList->getObjects(),
            'editPageID' => isset($_REQUEST['editPage']) ? (int) $_REQUEST['editPage'] : 0,
            'editPage' => $this->findPage($pageList->getObjects(), (int) ($_REQUEST['editPage'] ?? 0)),
            'successMessage' => $this->successMessage,
            'errorMessage' => $this->errorMessage,
        ]);
    }

    /**
     * @param array<int, \wcf\data\product\page\ProductPage> $pages
     */
    private function findPage(array $pages, int $pageID): ?\wcf\data\product\page\ProductPage
    {
        if ($pageID <= 0) {
            return null;
        }

        return $pages[$pageID] ?? null;
    }
}
