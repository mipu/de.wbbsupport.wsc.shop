<?php

namespace wcf\data\product\file;

use wcf\data\DatabaseObject;

/**
 * @property-read int $fileID
 * @property-read int $productID
 * @property-read string $filename
 * @property-read string $version
 * @property-read int $filesize
 * @property-read string $sha256
 * @property-read int $downloads
 * @property-read int $isLatest
 * @property-read int $time
 */
class ProductFile extends DatabaseObject
{
    protected static $databaseTableName = 'wbbs1_product_file';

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
