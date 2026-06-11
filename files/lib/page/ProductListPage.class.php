<?php

namespace wcf\page;

use wcf\data\product\ProductList;
use wcf\system\ShopOption;
use wcf\system\product\ProductCategoryHelper;
use wcf\system\product\ProductImageHelper;
use wcf\page\SortablePage;
use wcf\system\WCF;

class ProductListPage extends SortablePage
{
    public $neededPermissions = ['user.shop.canViewShop'];

    public $templateName = 'productList';

    public $objectListClassName = ProductList::class;

    public $sortField = 'showOrder';

    public $sortOrder = 'ASC';

    public $validSortFields = ['showOrder', 'title', 'price', 'time'];

    public $defaultSortField = 'showOrder';

    public $itemsPerPage = 20;

    public $categoryID = 0;

    public function readParameters()
    {
        parent::readParameters();

        if (!WCF::getSession()->getPermission('user.shop.canViewShop')) {
            $this->permissionDenied();
        }

        if (isset($_REQUEST['categoryID'])) {
            $this->categoryID = \intval($_REQUEST['categoryID']);
        }
    }

    protected function initObjectList()
    {
        parent::initObjectList();

        $this->objectList->getConditionBuilder()->add('wbbs1_product.isDisabled = ?', [0]);

        if ($this->categoryID > 0) {
            $this->objectList->getConditionBuilder()->add('wbbs1_product.categoryID = ?', [$this->categoryID]);
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        $coverImages = [];
        $supportsDirectDownload = [];
        $products = $this->objectList ? $this->objectList->getObjects() : [];
        if ($products !== []) {
            $productIDs = \array_map(static fn ($product) => $product->productID, $products);
            $coverImagesByProduct = ProductImageHelper::getCoversForProducts($productIDs);

            foreach ($products as $product) {
                $productID = $product->productID;
                $coverImages[$productID] = $coverImagesByProduct[$productID] ?? null;
                $supportsDirectDownload[$productID] = $product->supportsDirectDownload();
            }
        }

        $paginationLink = 'pageNo=%d';
        if ($this->categoryID > 0) {
            $paginationLink = 'categoryID=' . $this->categoryID . '&pageNo=%d';
        }

        WCF::getTPL()->assign([
            'shopName' => ShopOption::get('wbb_shop_shop_name'),
            'coverImages' => $coverImages,
            'categories' => ProductCategoryHelper::getActiveCategories(),
            'activeCategoryID' => $this->categoryID,
            'activeCategoryTitle' => ProductCategoryHelper::getTitle($this->categoryID),
            'paginationLink' => $paginationLink,
            'supportsDirectDownload' => $supportsDirectDownload,
        ]);
    }
}
