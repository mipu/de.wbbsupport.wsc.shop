<?php

namespace wcf\system\package;

/**
 * Liest Metadaten aus WoltLab-Paketarchiven.
 */
final class PackageMetadataReader
{
    /**
     * @return array{identifier: string, version: string}|null
     */
    public static function readFromArchive(string $archivePath): ?array
    {
        $xmlContent = self::readPackageXml($archivePath);
        if ($xmlContent === null) {
            return null;
        }

        $xml = @\simplexml_load_string($xmlContent);
        if ($xml === false) {
            return null;
        }

        $identifier = (string) ($xml['name'] ?? '');
        $version = (string) ($xml->packageinformation->version ?? '');
        if ($identifier === '' || $version === '') {
            return null;
        }

        return ['identifier' => $identifier, 'version' => $version];
    }

    private static function readPackageXml(string $archivePath): ?string
    {
        $xmlContent = self::readPackageXmlFromPlainTar($archivePath);
        if ($xmlContent !== null) {
            return $xmlContent;
        }

        return self::readPackageXmlFromGzipTar($archivePath);
    }

    private static function readPackageXmlFromPlainTar(string $archivePath): ?string
    {
        if (!\class_exists(\PharData::class)) {
            return null;
        }

        $tempTar = \sys_get_temp_dir() . '/wbbshop_' . \uniqid('', true) . '.tar';

        try {
            if (!@\copy($archivePath, $tempTar)) {
                return null;
            }

            $tar = new \PharData($tempTar);

            return self::extractPackageXmlFromTar($tar);
        } catch (\Exception $e) {
            return null;
        } finally {
            if (\is_file($tempTar)) {
                @\unlink($tempTar);
            }
        }
    }

    private static function readPackageXmlFromGzipTar(string $archivePath): ?string
    {
        if (\class_exists(\PharData::class)) {
            $tempArchive = \sys_get_temp_dir() . '/wbbshop_' . \uniqid('', true) . '.tar.gz';
            $tempTar = \sys_get_temp_dir() . '/wbbshop_' . \uniqid('', true) . '.tar';
            $cleanup = [$tempArchive, $tempTar];

            try {
                if (@\copy($archivePath, $tempArchive)) {
                    $phar = new \PharData($tempArchive);
                    $phar->decompress(\Phar::GZ, $tempTar);
                    $tar = new \PharData($tempTar);
                    $xmlContent = self::extractPackageXmlFromTar($tar);
                    if ($xmlContent !== null) {
                        return $xmlContent;
                    }
                }
            } catch (\Exception $e) {
                // fallback below
            } finally {
                foreach ($cleanup as $file) {
                    if (\is_file($file)) {
                        @\unlink($file);
                    }
                }
            }
        }

        return self::readFromGzipStream($archivePath);
    }

    private static function extractPackageXmlFromTar(\PharData $tar): ?string
    {
        if ($tar->offsetExists('package.xml')) {
            return $tar['package.xml']->getContent();
        }

        foreach (new \RecursiveIteratorIterator($tar) as $file) {
            if (\basename((string) $file) === 'package.xml') {
                return $file->getContent();
            }
        }

        return null;
    }

    private static function readFromGzipStream(string $archivePath): ?string
    {
        $handle = @\gzopen($archivePath, 'rb');
        if (!$handle) {
            return null;
        }

        $content = '';
        while (!\gzeof($handle) && \strlen($content) < 512000) {
            $chunk = \gzread($handle, 8192);
            if ($chunk === false) {
                break;
            }
            $content .= $chunk;
        }
        \gzclose($handle);

        if (\preg_match('/<package\b[^>]*name="([^"]+)"[^>]*>.*?<version>([^<]+)<\/version>/s', $content, $matches)) {
            return '<package name="' . $matches[1] . '"><packageinformation><version>' . $matches[2] . '</version></packageinformation></package>';
        }

        return null;
    }
}
