<?php

namespace wcf\system\product;

use wcf\data\product\image\ProductImageList;
use wcf\system\WCF;

/**
 * Lädt Produktbilder für Templates.
 */
final class ProductImageHelper
{
    /**
     * @return list<array<string, mixed>>
     */
    public static function getByProduct(int $productID, ?string $imageType = null): array
    {
        $sql = 'SELECT * FROM wbbs1_product_image WHERE productID = ?';
        $params = [$productID];
        if ($imageType !== null) {
            $sql .= ' AND imageType = ?';
            $params[] = $imageType;
        }
        $sql .= ' ORDER BY isCover DESC, showOrder ASC, imageID ASC';

        $statement = WCF::getDB()->prepare($sql);
        $statement->execute($params);
        $rows = $statement->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['url'] = ProductImageStorageUtil::getUrl($row['filename']);
        }

        return $rows;
    }

    public static function getCover(int $productID): ?array
    {
        $statement = WCF::getDB()->prepare('
            SELECT * FROM wbbs1_product_image
            WHERE productID = ?
            ORDER BY isCover DESC, showOrder ASC, imageID ASC
            LIMIT 1
        ');
        $statement->execute([$productID]);
        $row = $statement->fetch(\PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        $row['url'] = ProductImageStorageUtil::getUrl($row['filename']);

        return $row;
    }

    /**
     * @param list<int> $productIDs
     * @return array<int, array<string, mixed>>
     */
    public static function getCoversForProducts(array $productIDs): array
    {
        if ($productIDs === []) {
            return [];
        }

        $imageList = new ProductImageList();
        $imageList->getByProducts($productIDs);
        $imageList->readObjects();

        $covers = [];
        foreach ($imageList->getObjects() as $image) {
            if (isset($covers[$image->productID])) {
                continue;
            }

            $covers[$image->productID] = [
                'imageID' => $image->imageID,
                'productID' => $image->productID,
                'imageType' => $image->imageType,
                'filename' => $image->filename,
                'title' => $image->title,
                'isCover' => $image->isCover,
                'url' => ProductImageStorageUtil::getUrl($image->filename),
            ];
        }

        return $covers;
    }
}
