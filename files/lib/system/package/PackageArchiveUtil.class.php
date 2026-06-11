<?php

namespace wcf\system\package;

/**
 * Hilfsmethoden für WoltLab-Paketarchive (.tar und .tar.gz).
 */
final class PackageArchiveUtil
{
    public static function isValidArchiveFilename(string $filename): bool
    {
        $name = \strtolower($filename);

        if (\str_ends_with($name, '.tar.gz') || \str_ends_with($name, '.tgz')) {
            return true;
        }

        return \str_ends_with($name, '.tar');
    }

    public static function getStoredExtension(string $filename): string
    {
        $name = \strtolower($filename);

        if (\str_ends_with($name, '.tar.gz') || \str_ends_with($name, '.tgz')) {
            return 'tar.gz';
        }

        return 'tar';
    }

    /**
     * @return array{matches: bool, normalizeIdentifier: bool, mismatchReason: string}
     */
    public static function resolvePackageIdentifier(
        string $storedIdentifier,
        string $archiveIdentifier,
        string $version,
    ): array {
        if ($storedIdentifier === '' || $storedIdentifier === $archiveIdentifier) {
            return [
                'matches' => true,
                'normalizeIdentifier' => false,
                'mismatchReason' => '',
            ];
        }

        foreach (['.', '_', '-'] as $separator) {
            if ($storedIdentifier === $archiveIdentifier . $separator . $version) {
                return [
                    'matches' => true,
                    'normalizeIdentifier' => true,
                    'mismatchReason' => '',
                ];
            }
        }

        if (self::identifierHasVersionSuffix($storedIdentifier, $archiveIdentifier)) {
            return [
                'matches' => false,
                'normalizeIdentifier' => false,
                'mismatchReason' => 'versionInIdentifier',
            ];
        }

        return [
            'matches' => false,
            'normalizeIdentifier' => false,
            'mismatchReason' => 'mismatch',
        ];
    }

    public static function identifierHasVersionSuffix(string $storedIdentifier, string $archiveIdentifier): bool
    {
        if ($archiveIdentifier === '') {
            return false;
        }

        foreach (['.', '_', '-'] as $separator) {
            if (\str_starts_with($storedIdentifier, $archiveIdentifier . $separator)) {
                return true;
            }
        }

        return false;
    }
}
