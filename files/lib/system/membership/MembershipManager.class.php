<?php

namespace wcf\system\membership;

use wcf\system\user\group\UserGroupAssignmentHandler;
use wcf\system\WCF;

/**
 * Verwaltet Mitgliedschaften und Benutzergruppen-Zuweisungen.
 */
final class MembershipManager
{
    public function grantMembership(int $userID, int $membershipID, int $durationDays, int $orderID = 0): void
    {
        $statement = WCF::getDB()->prepare('SELECT * FROM wbbs1_membership WHERE membershipID = ?');
        $statement->execute([$membershipID]);
        $membership = $statement->fetch(\PDO::FETCH_ASSOC);
        if (!$membership) {
            return;
        }

        $days = $durationDays > 0 ? $durationDays : (int) $membership['durationDays'];
        $validFrom = TIME_NOW;
        $validTo = $days > 0 ? TIME_NOW + ($days * 86400) : null;

        WCF::getDB()->prepare('
            INSERT INTO wbbs1_user_membership (userID, membershipID, groupID, validFrom, validTo, isActive, orderID, time)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ')->execute([
            $userID,
            $membershipID,
            $membership['groupID'],
            $validFrom,
            $validTo,
            1,
            $orderID,
            TIME_NOW,
        ]);

        UserGroupAssignmentHandler::getInstance()->assignUserGroups(
            [$membership['groupID']],
            [$userID],
            false
        );
    }

    public function expireMemberships(): void
    {
        $statement = WCF::getDB()->prepare('
            SELECT * FROM wbbs1_user_membership
            WHERE isActive = 1 AND validTo IS NOT NULL AND validTo < ?
        ');
        $statement->execute([TIME_NOW]);
        $expired = $statement->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($expired as $membership) {
            WCF::getDB()->prepare('UPDATE wbbs1_user_membership SET isActive = 0 WHERE userMembershipID = ?')
                ->execute([$membership['userMembershipID']]);

            UserGroupAssignmentHandler::getInstance()->removeUserGroups(
                [$membership['groupID']],
                [$membership['userID']],
                false
            );
        }
    }
}
