<?php

namespace wcf\data\product\file;

use wcf\data\DatabaseObjectList;

/**
 * @method ProductFile current()
 * @method ProductFile[] getObjects()
 * @method ProductFile|null search($objectID)
 * @property ProductFile[] $objects
 */
class ProductFileList extends DatabaseObjectList
{
    public $className = ProductFile::class;

    public function __construct()
    {
        parent::__construct();
        $this->sqlOrderBy = 'wbbs1_product_file.isLatest DESC, wbbs1_product_file.time DESC';
    }

    public function getByProduct(int $productID): void
    {
        $this->getConditionBuilder()->add('wbbs1_product_file.productID = ?', [$productID]);
    }

    /**
     * @param list<int> $productIDs
     */
    public function getByProducts(array $productIDs): void
    {
        $this->getConditionBuilder()->add('wbbs1_product_file.productID IN (?)', [$productIDs]);
    }
}
