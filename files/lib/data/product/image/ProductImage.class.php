<?php

namespace wcf\data\product\image;

use wcf\system\product\ProductImageStorageUtil;
use wcf\data\DatabaseObject;

/**
 * @property-read int $imageID
 * @property-read int $productID
 * @property-read string $imageType
 * @property-read string $filename
 * @property-read string $originalFilename
 * @property-read string $title
 * @property-read int $filesize
 * @property-read string $mimeType
 * @property-read int $showOrder
 * @property-read int $isCover
 * @property-read int $time
 */
class ProductImage extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_product_image';

    public function getUrl(): string
    {
        return ProductImageStorageUtil::getUrl($this->filename);
    }

    public function getFormattedFilesize(): string
    {
        $bytes = $this->filesize;
        if ($bytes >= 1048576) {
            return \number_format($bytes / 1048576, 2, ',', '.') . ' MB';
        }
        if ($bytes >= 1024) {
            return \number_format($bytes / 1024, 2, ',', '.') . ' KB';
        }

        return $bytes . ' B';
    }
}
