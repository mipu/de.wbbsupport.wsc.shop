<?php

namespace wcf\system\package;

use wcf\data\product\file\ProductFileEditor;
use wcf\data\product\ProductEditor;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

/**
 * Speichert und validiert WoltLab-Paketarchive (.tar und .tar.gz).
 */
final class PackageUploadHandler
{
    /**
     * @return array{fileID: int, version: string, packageIdentifier: string, identifierNormalized: bool}
     */
    public function upload(int $productID, array $uploadedFile, bool $setAsLatest = true): array
    {
        $this->validateUpload($uploadedFile);

        $product = ProductEditor::createFromID($productID);
        if (!$product->productID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.error.invalidProduct'));
        }

        $tempPath = $uploadedFile['tmp_name'];
        $metadata = PackageMetadataReader::readFromArchive($tempPath);
        if ($metadata === null) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.package.xmlNotFound'));
        }
        $version = $metadata['version'];
        $packageIdentifier = $metadata['identifier'];

        $identifierResolution = PackageArchiveUtil::resolvePackageIdentifier(
            $product->packageIdentifier,
            $packageIdentifier,
            $version,
        );
        if (!$identifierResolution['matches']) {
            if ($identifierResolution['mismatchReason'] === 'versionInIdentifier') {
                throw new NamedUserException(WCF::getLanguage()->getDynamicVariable('wbb.shop.package.identifierContainsVersion', [
                    'stored' => $product->packageIdentifier,
                    'identifier' => $packageIdentifier,
                ]));
            }

            throw new NamedUserException(WCF::getLanguage()->getDynamicVariable('wbb.shop.package.identifierMismatch', [
                'expected' => $product->packageIdentifier,
                'actual' => $packageIdentifier,
            ]));
        }

        $existing = WCF::getDB()->prepare('
            SELECT fileID FROM wbbs1_product_file WHERE productID = ? AND version = ?
        ');
        $existing->execute([$productID, $version]);
        if ($existing->fetch()) {
            throw new NamedUserException(WCF::getLanguage()->getDynamicVariable('wbb.shop.package.versionExists', [
                'version' => $version,
            ]));
        }

        $safeIdentifier = \preg_replace('/[^a-zA-Z0-9._-]/', '_', $packageIdentifier);
        $extension = PackageArchiveUtil::getStoredExtension($uploadedFile['name'] ?? '');
        $filename = $safeIdentifier . '_' . \preg_replace('/[^a-zA-Z0-9._-]/', '_', $version) . '.' . $extension;
        $destination = PackageStorageUtil::resolveFilePath($filename);

        if (!@\move_uploaded_file($tempPath, $destination)) {
            if (!@\copy($uploadedFile['tmp_name'], $destination)) {
                throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.package.moveFailed'));
            }
            @\unlink($uploadedFile['tmp_name']);
        }

        $filesize = (int) \filesize($destination);
        $sha256 = \hash_file('sha256', $destination);

        if ($setAsLatest) {
            WCF::getDB()->prepare('UPDATE wbbs1_product_file SET isLatest = 0 WHERE productID = ?')
                ->execute([$productID]);
        }

        $file = ProductFileEditor::create([
            'productID' => $productID,
            'filename' => $filename,
            'version' => $version,
            'filesize' => $filesize,
            'sha256' => $sha256,
            'downloads' => 0,
            'isLatest' => $setAsLatest ? 1 : 0,
            'time' => TIME_NOW,
        ]);

        if ($product->packageIdentifier === '' || $identifierResolution['normalizeIdentifier']) {
            $product->update([
                'packageIdentifier' => $packageIdentifier,
                'updateTime' => TIME_NOW,
            ]);
        } else {
            $product->update(['updateTime' => TIME_NOW]);
        }

        return [
            'fileID' => $file->fileID,
            'version' => $version,
            'packageIdentifier' => $packageIdentifier,
            'identifierNormalized' => $identifierResolution['normalizeIdentifier'],
        ];
    }

    public function delete(int $fileID): void
    {
        $file = ProductFileEditor::createFromID($fileID);
        if (!$file->fileID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.package.fileNotFound'));
        }

        $path = PackageStorageUtil::resolveFilePath($file->filename);
        if (\is_file($path)) {
            @\unlink($path);
        }

        $wasLatest = (bool) $file->isLatest;
        $productID = $file->productID;
        $file->delete();

        if ($wasLatest) {
            $statement = WCF::getDB()->prepare('
                SELECT fileID FROM wbbs1_product_file
                WHERE productID = ?
                ORDER BY time DESC
                LIMIT 1
            ');
            $statement->execute([$productID]);
            $newLatestID = $statement->fetchSingleColumn();
            if ($newLatestID) {
                ProductFileEditor::createFromID((int) $newLatestID)->update(['isLatest' => 1]);
            }
        }
    }

    public function setLatest(int $fileID): void
    {
        $file = ProductFileEditor::createFromID($fileID);
        if (!$file->fileID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.package.fileNotFound'));
        }

        WCF::getDB()->prepare('UPDATE wbbs1_product_file SET isLatest = 0 WHERE productID = ?')
            ->execute([$file->productID]);

        $file->update(['isLatest' => 1]);
    }

    private function validateUpload(array $uploadedFile): void
    {
        if (($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.package.uploadError'));
        }

        if (!PackageArchiveUtil::isValidArchiveFilename($uploadedFile['name'] ?? '')) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.package.invalidExtension'));
        }

        if (($uploadedFile['size'] ?? 0) <= 0) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.package.emptyFile'));
        }
    }

}
