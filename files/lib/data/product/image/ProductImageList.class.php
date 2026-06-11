<?php

namespace wcf\data\product\image;

use wcf\data\DatabaseObjectList;

/**
 * @method ProductImage current()
 * @method ProductImage[] getObjects()
 * @method ProductImage|null search($objectID)
 * @property ProductImage[] $objects
 */
class ProductImageList extends DatabaseObjectList
{
    public function __construct()
    {
        parent::__construct();
        $this->sqlOrderBy = 'wbbs1_product_image.isCover DESC, wbbs1_product_image.showOrder ASC, wbbs1_product_image.imageID ASC';
    }

    public function getByProduct(int $productID): void
    {
        $this->getConditionBuilder()->add('wbbs1_product_image.productID = ?', [$productID]);
    }

    /**
     * @param list<int> $productIDs
     */
    public function getByProducts(array $productIDs): void
    {
        $this->getConditionBuilder()->add('wbbs1_product_image.productID IN (?)', [$productIDs]);
    }
}
