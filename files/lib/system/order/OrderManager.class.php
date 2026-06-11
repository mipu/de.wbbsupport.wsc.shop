<?php

namespace wcf\system\order;

use wcf\data\coupon\CouponEditor;
use wcf\data\order\OrderEditor;
use wcf\system\exception\NamedUserException;
use wcf\system\user\group\UserGroupAssignmentHandler;
use wcf\system\WCF;

final class OrderManager
{
    /**
     * Entfernt die Bestellung aus der Übersicht. Kunden-Lizenzen, Rechnungen
     * und Mitgliedschaften bleiben standardmäßig erhalten.
     */
    public function deleteOrder(int $orderID, bool $deleteRelatedData = false): void
    {
        $order = OrderEditor::createFromID($orderID);
        if (!$order->orderID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.error.invalidOrder'));
        }

        if ($deleteRelatedData) {
            $this->revokeMemberships($orderID);
            WCF::getDB()->prepare('DELETE FROM wbbs1_license WHERE orderID = ?')->execute([$orderID]);
            WCF::getDB()->prepare('DELETE FROM wbbs1_invoice WHERE orderID = ?')->execute([$orderID]);
        } else {
            WCF::getDB()->prepare('UPDATE wbbs1_license SET orderID = 0 WHERE orderID = ?')->execute([$orderID]);
            WCF::getDB()->prepare('UPDATE wbbs1_user_membership SET orderID = 0 WHERE orderID = ?')->execute([$orderID]);
        }

        WCF::getDB()->prepare('DELETE FROM wbbs1_order_item WHERE orderID = ?')->execute([$orderID]);

        if ($order->couponID > 0) {
            $coupon = CouponEditor::createFromID($order->couponID);
            if ($coupon->couponID && $coupon->redemptionCount > 0) {
                $coupon->update(['redemptionCount' => $coupon->redemptionCount - 1]);
            }
        }

        $order->delete();
    }

    private function revokeMemberships(int $orderID): void
    {
        $statement = WCF::getDB()->prepare('SELECT * FROM wbbs1_user_membership WHERE orderID = ?');
        $statement->execute([$orderID]);
        $memberships = $statement->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($memberships as $membership) {
            if ((int) $membership['isActive'] === 1) {
                UserGroupAssignmentHandler::getInstance()->removeUserGroups(
                    [(int) $membership['groupID']],
                    [(int) $membership['userID']],
                    false,
                );
            }
        }

        WCF::getDB()->prepare('DELETE FROM wbbs1_user_membership WHERE orderID = ?')->execute([$orderID]);
    }
}
