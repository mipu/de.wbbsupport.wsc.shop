<?php

namespace wcf\page;

use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;
use wcf\system\product\ProductImageStorageUtil;

class ProductImageFilePage extends AbstractPage
{
    public $useTemplate = false;

    public $neededPermissions = [];

    public $filename = '';

    public function readParameters()
    {
        parent::readParameters();

        $this->filename = \basename((string) ($_REQUEST['filename'] ?? ''));
        if ($this->filename === '') {
            throw new IllegalLinkException();
        }
    }

    public function readData()
    {
        parent::readData();

        if (!\preg_match('/^product_\d+_[0-9a-f.]+\\.(jpe?g|png|gif|webp|svg)$/i', $this->filename)) {
            throw new IllegalLinkException();
        }

        $path = ProductImageStorageUtil::resolveFilePath($this->filename);
        if (!\is_file($path)) {
            throw new IllegalLinkException();
        }

        $extension = \strtolower((string) \pathinfo($this->filename, PATHINFO_EXTENSION));
        $mimeType = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            default => 'application/octet-stream',
        };

        \header('Content-Type: ' . $mimeType);
        \header('Content-Length: ' . (string) \filesize($path));
        \header('Cache-Control: public, max-age=31536000, immutable');
        \header('X-Content-Type-Options: nosniff');

        \readfile($path);
        exit;
    }
}
