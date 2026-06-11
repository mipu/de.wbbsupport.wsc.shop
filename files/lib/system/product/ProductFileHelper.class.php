<?php

namespace wcf\system\product;

use wcf\data\product\Product;
use wcf\data\product\file\ProductFile;
use wcf\data\product\file\ProductFileList;
use wcf\system\WCF;

/**
 * Prüft, ob für Produkte Download-Dateien hinterlegt sind.
 */
final class ProductFileHelper
{
    public static function hasDownloadableFile(int $productID): bool
    {
        return self::getFilesByProduct($productID) !== [];
    }

    public static function hasDownloadableFileForProduct(Product $product): bool
    {
        return self::resolveLatestFile($product) !== null;
    }

    /**
     * @return ProductFile[]
     */
    public static function getFilesByProduct(int $productID): array
    {
        $fileList = new ProductFileList();
        $fileList->getByProduct($productID);
        $fileList->readObjects();

        return \array_values($fileList->getObjects());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function resolveLatestFile(Product $product): ?array
    {
        $files = self::getFilesByProduct($product->productID);
        if ($files !== []) {
            return self::productFileToArray($files[0]);
        }

        if ($product->packageIdentifier === '') {
            return null;
        }

        $statement = WCF::getDB()->prepare('
            SELECT pf.*
            FROM wbbs1_product_file pf
            INNER JOIN wbbs1_product p ON p.productID = pf.productID
            WHERE p.packageIdentifier = ?
            ORDER BY pf.isLatest DESC, pf.time DESC
            LIMIT 1
        ');
        $statement->execute([$product->packageIdentifier]);
        $file = $statement->fetch(\PDO::FETCH_ASSOC);

        return $file ?: null;
    }

    /**
     * @param list<int> $productIDs
     * @return array<int, true>
     */
    public static function getDownloadableProductMap(array $productIDs): array
    {
        if ($productIDs === []) {
            return [];
        }

        $fileList = new ProductFileList();
        $fileList->getByProducts($productIDs);
        $fileList->readObjects();

        $result = [];
        foreach ($fileList->getObjects() as $file) {
            $result[$file->productID] = true;
        }

        return $result;
    }

    /**
     * @return array<string, mixed>
     */
    private static function productFileToArray(ProductFile $file): array
    {
        return [
            'fileID' => $file->fileID,
            'productID' => $file->productID,
            'filename' => $file->filename,
            'version' => $file->version,
            'filesize' => $file->filesize,
            'sha256' => $file->sha256,
            'downloads' => $file->downloads,
            'isLatest' => $file->isLatest,
            'time' => $file->time,
        ];
    }
}
