<?php

namespace wcf\page;

use wcf\data\product\file\ProductFile;
use wcf\data\product\Product;
use wcf\system\product\ProductFeatureHelper;
use wcf\system\product\ProductFileHelper;
use wcf\system\html\ShopHtmlUtil;
use wcf\system\product\ProductImageHelper;
use wcf\system\page\ShopPageObjectIdUtil;
use wcf\system\product\ProductPageHelper;
use wcf\system\product\ProductReviewManager;
use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;
use wcf\system\exception\NamedUserException;
use wcf\system\reaction\ReactionHandler;
use wcf\system\request\LinkHandler;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class ProductDetailPage extends AbstractPage
{
    public $neededPermissions = ['user.shop.canViewShop'];

    public $templateName = 'productDetail';

    /** @var Product */
    public $product;

    public $objectID = 0;

    public $successMessage = '';

    public $errorMessage = '';

    /** @var array<int, mixed> */
    public $productLikeData = [];

    public $productReactionsEnabled = false;

    public $activeProductTab = 'wbbShopOverview';

    private const PRODUCT_TABS = [
        'wbbShopOverview',
        'wbbShopReviews',
        'wbbShopReviewWrite',
        'wbbShopVersions',
    ];

    public function readParameters()
    {
        parent::readParameters();

        $this->objectID = ShopPageObjectIdUtil::readObjectID($this->objectID);
        if ($this->objectID <= 0) {
            throw new IllegalLinkException();
        }

        $this->product = new Product($this->objectID);
        if (!$this->product->productID || $this->product->isDisabled) {
            throw new IllegalLinkException();
        }
    }

    public function readData()
    {
        parent::readData();

        if (isset($_POST['addReview']) && ShopCsrfUtil::isValidPostRequest()) {
            try {
                if (!$this->canUserReviewProducts()) {
                    throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.review.noPermission'));
                }

                (new ProductReviewManager())->create(
                    $this->product->productID,
                    WCF::getUser()->userID,
                    (int) ($_POST['rating'] ?? 0),
                    (string) ($_POST['title'] ?? ''),
                    (string) ($_POST['message'] ?? ''),
                );
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.review.createSuccess');
            } catch (NamedUserException $e) {
                $this->errorMessage = $e->getMessage();
            }
        }

        if (\defined('MODULE_LIKE') && MODULE_LIKE) {
            $objectType = ReactionHandler::getInstance()->getObjectType('de.wbbsupport.wsc.shop.likeableProduct');
            if ($objectType !== null) {
                $this->productReactionsEnabled = true;
                ReactionHandler::getInstance()->loadLikeObjects($objectType, [$this->product->productID]);
                $this->productLikeData = ReactionHandler::getInstance()->getLikeObjects($objectType);
            }
        }

        $this->resolveActiveProductTab();
    }

    public function assignVariables()
    {
        parent::assignVariables();

        $packageFiles = ProductFileHelper::getFilesByProduct($this->product->productID);
        if ($packageFiles === []) {
            $latestFile = ProductFileHelper::resolveLatestFile($this->product);
            if ($latestFile !== null) {
                $packageFiles = [new ProductFile(null, $latestFile)];
            }
        }
        $hasDownloadableFile = $packageFiles !== [];

        $reactionAttributes = '';
        if ($this->productReactionsEnabled) {
            $reactionAttributes = ReactionHandler::getInstance()->getDataAttributes(
                'de.wbbsupport.wsc.shop.likeableProduct',
                $this->product->productID,
            );
        }

        WCF::getTPL()->assign([
            'reactionAttributes' => $reactionAttributes,
            'product' => $this->product,
            'productDescription' => ShopHtmlUtil::prepareForOutput(
                $this->product->description,
                $this->product->productID,
            ),
            'packageFiles' => $packageFiles,
            'hasDownloadableFile' => $hasDownloadableFile,
            'supportsDirectDownload' => $this->product->supportsDirectDownload(),
            'coverImage' => ProductImageHelper::getCover($this->product->productID),
            'screenshots' => ProductImageHelper::getByProduct($this->product->productID, 'screenshot'),
            'galleryImages' => ProductImageHelper::getByProduct($this->product->productID, 'gallery'),
            'features' => ProductFeatureHelper::getByProduct($this->product->productID),
            'subpages' => ProductPageHelper::getByProduct($this->product->productID),
            'cartAddLink' => LinkHandler::getInstance()->getLink('Cart', ['action' => 'add', 'productID' => $this->product->productID]),
            'productReviews' => ProductReviewManager::getByProduct($this->product->productID),
            'productReviewSummary' => ProductReviewManager::getRatingSummary($this->product->productID),
            'canReviewProducts' => $this->canUserReviewProducts(),
            'userAlreadyReviewed' => ProductReviewManager::hasUserReviewed(
                $this->product->productID,
                WCF::getUser()->userID,
            ),
            'productLikeData' => $this->productLikeData,
            'productReactionsEnabled' => $this->productReactionsEnabled,
            'successMessage' => $this->successMessage,
            'errorMessage' => $this->errorMessage,
            'activeProductTab' => $this->activeProductTab,
        ]);
    }

    private function resolveActiveProductTab(): void
    {
        if (isset($_GET['tab']) && \in_array($_GET['tab'], self::PRODUCT_TABS, true)) {
            $this->activeProductTab = $_GET['tab'];
        }

        if (isset($_POST['addReview'])) {
            $this->activeProductTab = $this->successMessage !== ''
                ? 'wbbShopReviews'
                : 'wbbShopReviewWrite';
        }
    }

    private function canUserReviewProducts(): bool
    {
        if (WCF::getUser()->userID <= 0) {
            return false;
        }

        if (WCF::getSession()->getPermission('user.shop.canReviewProducts')) {
            return true;
        }

        return WCF::getSession()->getPermission('user.shop.canViewShop');
    }
}
