<?php

namespace wcf\system\product;

use wcf\data\product\category\ProductCategory;
use wcf\data\product\category\ProductCategoryList;
use wcf\system\WCF;

final class ProductCategoryHelper
{
    /**
     * @return list<ProductCategory>
     */
    public static function getActiveCategories(): array
    {
        $list = new ProductCategoryList();
        $list->getActiveCategories();
        $list->readObjects();

        return \array_values($list->getObjects());
    }

    /**
     * @return array<int, string>
     */
    public static function getOptionsForSelect(bool $includeNone = true): array
    {
        $options = [];
        if ($includeNone) {
            $options[0] = WCF::getLanguage()->get('wbb.shop.category.none');
        }
        foreach (self::getActiveCategories() as $category) {
            $options[$category->categoryID] = $category->title;
        }

        return $options;
    }

    public static function getTitle(int $categoryID): string
    {
        if ($categoryID <= 0) {
            return '';
        }

        $category = new ProductCategory($categoryID);

        return $category->categoryID ? $category->title : '';
    }
}
