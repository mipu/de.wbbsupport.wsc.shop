<?php

namespace wcf\acp\page;

use wcf\data\product\feature\ProductFeatureList;
use wcf\data\product\Product;
use wcf\system\product\ProductFeatureManager;
use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;
use wcf\system\exception\NamedUserException;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class ProductFeaturePage extends AbstractPage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.product.list';

    public $templateName = 'productFeature';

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

        $manager = new ProductFeatureManager();

        try {
            if (isset($_POST['addFeature'])) {
                $manager->create(
                    $this->productID,
                    (string) ($_POST['title'] ?? ''),
                    (string) ($_POST['description'] ?? ''),
                    (int) ($_POST['showOrder'] ?? 0),
                );
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.feature.createSuccess');
            } elseif (isset($_POST['updateFeatureID'])) {
                $manager->update(
                    (int) $_POST['updateFeatureID'],
                    (string) ($_POST['title'] ?? ''),
                    (string) ($_POST['description'] ?? ''),
                    (int) ($_POST['showOrder'] ?? 0),
                );
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.feature.updateSuccess');
            } elseif (isset($_POST['deleteFeatureID'])) {
                $manager->delete((int) $_POST['deleteFeatureID']);
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.feature.deleteSuccess');
            }
        } catch (NamedUserException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        $featureList = new ProductFeatureList();
        $featureList->getByProduct($this->productID);
        $featureList->readObjects();

        WCF::getTPL()->assign([
            'product' => $this->product,
            'features' => $featureList->getObjects(),
            'editFeatureID' => isset($_REQUEST['editFeature']) ? (int) $_REQUEST['editFeature'] : 0,
            'editFeature' => $this->findFeature($featureList->getObjects(), (int) ($_REQUEST['editFeature'] ?? 0)),
            'successMessage' => $this->successMessage,
            'errorMessage' => $this->errorMessage,
        ]);
    }

    /**
     * @param array<int, \wcf\data\product\feature\ProductFeature> $features
     */
    private function findFeature(array $features, int $featureID): ?\wcf\data\product\feature\ProductFeature
    {
        if ($featureID <= 0) {
            return null;
        }

        return $features[$featureID] ?? null;
    }
}
