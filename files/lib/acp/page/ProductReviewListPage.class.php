<?php

namespace wcf\acp\page;

use wcf\data\product\review\ProductReviewList;
use wcf\page\SortablePage;
use wcf\system\exception\NamedUserException;
use wcf\system\product\ProductReviewManager;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class ProductReviewListPage extends SortablePage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.review.list';

    public $templateName = 'productReviewList';

    public $objectListClassName = ProductReviewList::class;

    public $neededPermissions = ['admin.shop.canManageProducts'];

    public $validSortFields = ['reviewID', 'productID', 'rating', 'time'];

    public $defaultSortField = 'time';

    public $sortOrder = 'DESC';

    public $successMessage = '';

    public $errorMessage = '';

    public function readData()
    {
        parent::readData();

        if (!ShopCsrfUtil::isValidPostRequest()) {
            return;
        }

        $manager = new ProductReviewManager();

        try {
            if (isset($_POST['deleteReviewID'])) {
                $manager->delete((int) $_POST['deleteReviewID']);
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.review.deleteSuccess');
            } elseif (isset($_POST['disableReviewID'])) {
                $manager->setDisabled((int) $_POST['disableReviewID'], true);
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.review.disableSuccess');
            } elseif (isset($_POST['enableReviewID'])) {
                $manager->setDisabled((int) $_POST['enableReviewID'], false);
                $this->successMessage = WCF::getLanguage()->get('wbb.shop.review.enableSuccess');
            }
        } catch (NamedUserException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        WCF::getTPL()->assign([
            'successMessage' => $this->successMessage,
            'errorMessage' => $this->errorMessage,
        ]);
    }
}
