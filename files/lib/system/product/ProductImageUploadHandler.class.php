<?php

namespace wcf\system\product;

use wcf\data\product\image\ProductImageEditor;
use wcf\data\product\ProductEditor;
use wcf\system\exception\NamedUserException;
use wcf\system\file\upload\UploadFile;
use wcf\system\WCF;

/**
 * Speichert und verwaltet Produktbilder im ACP.
 */
final class ProductImageUploadHandler
{
    /** @var list<string> */
    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

    /** @var list<string> */
    private const ALLOWED_IMAGE_TYPES = ['cover', 'screenshot', 'gallery', 'icon'];

    /**
     * @return array{imageID: int, filename: string}
     */
    public function upload(
        int $productID,
        array $uploadedFile,
        string $imageType = 'gallery',
        string $title = '',
        bool $setAsCover = false,
    ): array {
        $this->validateUpload($uploadedFile);

        return $this->storeImage(
            $productID,
            (string) ($uploadedFile['tmp_name'] ?? ''),
            (string) ($uploadedFile['name'] ?? 'image'),
            $imageType,
            $title,
            $setAsCover,
            true,
        );
    }

    public function uploadFromUploadFile(
        int $productID,
        UploadFile $uploadFile,
        string $imageType = 'gallery',
        string $title = '',
        bool $setAsCover = false,
    ): array {
        if ($uploadFile->isProcessed()) {
            return [
                'imageID' => 0,
                'filename' => '',
            ];
        }

        $originalName = $uploadFile->getFilename();
        $this->validateFilename($originalName);

        $result = $this->storeImage(
            $productID,
            $uploadFile->getLocation(),
            $originalName,
            $imageType,
            $title,
            $setAsCover,
            false,
        );

        $uploadFile->setProcessed(ProductImageStorageUtil::resolveFilePath($result['filename']));

        return $result;
    }

    /**
     * @return array{imageID: int, filename: string}
     */
    private function storeImage(
        int $productID,
        string $sourcePath,
        string $originalName,
        string $imageType,
        string $title,
        bool $setAsCover,
        bool $isUploadedFile,
    ): array {
        if (!\in_array($imageType, self::ALLOWED_IMAGE_TYPES, true)) {
            $imageType = 'gallery';
        }

        $product = ProductEditor::createFromID($productID);
        if (!$product->productID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.error.invalidProduct'));
        }

        $extension = \strtolower((string) \pathinfo($originalName, PATHINFO_EXTENSION));
        $storedName = 'product_' . $productID . '_' . \uniqid('', true) . '.' . $extension;
        $destination = ProductImageStorageUtil::resolveFilePath($storedName);

        if ($isUploadedFile) {
            if (!@\move_uploaded_file($sourcePath, $destination)) {
                if (!@\copy($sourcePath, $destination)) {
                    throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.image.moveFailed'));
                }
                @\unlink($sourcePath);
            }
        } elseif (!@\copy($sourcePath, $destination)) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.image.moveFailed'));
        }

        $isCover = $setAsCover || $imageType === 'cover' ? 1 : 0;
        if (!$isCover) {
            $isCover = $this->productHasCover($productID) ? 0 : 1;
        }

        if ($isCover) {
            WCF::getDB()->prepare('UPDATE wbbs1_product_image SET isCover = 0 WHERE productID = ?')
                ->execute([$productID]);
        }

        $showOrder = $this->getNextShowOrder($productID);

        $image = ProductImageEditor::create([
            'productID' => $productID,
            'imageType' => $imageType,
            'filename' => $storedName,
            'originalFilename' => $originalName,
            'title' => $title,
            'filesize' => (int) \filesize($destination),
            'mimeType' => $this->guessMimeType($extension),
            'showOrder' => $showOrder,
            'isCover' => $isCover,
            'time' => TIME_NOW,
        ]);

        return [
            'imageID' => $image->imageID,
            'filename' => $storedName,
        ];
    }

    public function delete(int $imageID): void
    {
        $image = ProductImageEditor::createFromID($imageID);
        if (!$image->imageID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.image.notFound'));
        }

        $path = ProductImageStorageUtil::resolveFilePath($image->filename);
        if (\is_file($path)) {
            @\unlink($path);
        }

        $wasCover = (bool) $image->isCover;
        $productID = $image->productID;
        $image->delete();

        if ($wasCover) {
            $statement = WCF::getDB()->prepare('
                SELECT imageID FROM wbbs1_product_image
                WHERE productID = ?
                ORDER BY showOrder ASC, imageID ASC
                LIMIT 1
            ');
            $statement->execute([$productID]);
            $newCoverID = $statement->fetchSingleColumn();
            if ($newCoverID) {
                ProductImageEditor::createFromID((int) $newCoverID)->update(['isCover' => 1]);
            }
        }
    }

    public function setCover(int $imageID): void
    {
        $image = ProductImageEditor::createFromID($imageID);
        if (!$image->imageID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.image.notFound'));
        }

        WCF::getDB()->prepare('UPDATE wbbs1_product_image SET isCover = 0 WHERE productID = ?')
            ->execute([$image->productID]);

        $image->update(['isCover' => 1]);
    }

    private function validateUpload(array $uploadedFile): void
    {
        if (($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.image.uploadError'));
        }

        $this->validateFilename((string) ($uploadedFile['name'] ?? ''));

        if (($uploadedFile['size'] ?? 0) <= 0) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.image.emptyFile'));
        }
    }

    private function validateFilename(string $filename): void
    {
        $extension = \strtolower((string) \pathinfo(\strtolower($filename), PATHINFO_EXTENSION));
        if (!\in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.image.invalidExtension'));
        }
    }

    private function productHasCover(int $productID): bool
    {
        $statement = WCF::getDB()->prepare('SELECT imageID FROM wbbs1_product_image WHERE productID = ? LIMIT 1');
        $statement->execute([$productID]);

        return $statement->fetch() !== false;
    }

    private function getNextShowOrder(int $productID): int
    {
        $statement = WCF::getDB()->prepare('SELECT MAX(showOrder) FROM wbbs1_product_image WHERE productID = ?');
        $statement->execute([$productID]);
        $max = $statement->fetchSingleColumn();

        return $max !== false ? ((int) $max + 1) : 0;
    }

    private function guessMimeType(string $extension): string
    {
        return match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            default => 'application/octet-stream',
        };
    }
}
