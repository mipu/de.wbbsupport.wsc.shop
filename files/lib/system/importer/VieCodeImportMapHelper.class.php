<?php

namespace wcf\system\importer;

use wcf\system\WCF;

/**
 * Persistiert VieCode-ID → WBB-Shop-ID Zuordnungen für idempotente Imports.
 */
final class VieCodeImportMapHelper
{
    public function getTargetID(string $entityType, int $sourceID): ?int
    {
        if ($sourceID <= 0) {
            return null;
        }

        $statement = WCF::getDB()->prepare('
            SELECT targetID FROM wbbs1_import_map
            WHERE entityType = ? AND sourceID = ?
        ');
        $statement->execute([$entityType, $sourceID]);
        $targetID = $statement->fetchSingleColumn();

        return $targetID !== false ? (int) $targetID : null;
    }

    public function hasMapping(string $entityType, int $sourceID): bool
    {
        return $this->getTargetID($entityType, $sourceID) !== null;
    }

    public function setMapping(string $entityType, int $sourceID, int $targetID): void
    {
        if ($sourceID <= 0 || $targetID <= 0) {
            return;
        }

        $existing = $this->getTargetID($entityType, $sourceID);
        if ($existing !== null) {
            WCF::getDB()->prepare('UPDATE wbbs1_import_map SET targetID = ? WHERE entityType = ? AND sourceID = ?')
                ->execute([$targetID, $entityType, $sourceID]);

            return;
        }

        WCF::getDB()->prepare('
            INSERT INTO wbbs1_import_map (entityType, sourceID, targetID, time)
            VALUES (?, ?, ?, ?)
        ')->execute([$entityType, $sourceID, $targetID, TIME_NOW]);
    }
}
