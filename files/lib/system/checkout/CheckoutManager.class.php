<?php

namespace wcf\system\checkout;

use wcf\data\coupon\Coupon;
use wcf\data\coupon\CouponEditor;
use wcf\data\order\OrderEditor;
use wcf\data\product\Product;
use wcf\system\invoice\InvoiceManager;
use wcf\system\license\LicenseManager;
use wcf\system\membership\MembershipManager;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

/**
 * Verarbeitet Bestellungen nach erfolgreicher Zahlung.
 */
final class CheckoutManager
{
    public function createOrder(int $userID, array $items, string $paymentMethod, ?Coupon $coupon = null): int
    {
        if ($items === []) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.checkout.error.emptyCart'));
        }

        $total = 0;
        $orderItems = [];
        foreach ($items as $item) {
            /** @var Product $product */
            $product = $item['product'];
            $quantity = (int) ($item['quantity'] ?? 1);
            $lineTotal = $product->price * $quantity;
            $total += $lineTotal;
            $orderItems[] = [
                'productID' => $product->productID,
                'title' => $product->title,
                'price' => $product->price,
                'quantity' => $quantity,
            ];
        }

        $discount = 0;
        $couponID = 0;
        if ($coupon !== null && $coupon->isValid($total)) {
            $discount = $coupon->calculateDiscount($total);
            $couponID = $coupon->couponID;
        }

        $finalTotal = \max(0, $total - $discount);
        $status = $finalTotal === 0 ? 'paid' : ($paymentMethod === 'banktransfer' ? 'awaiting_payment' : 'pending');

        $order = OrderEditor::create([
            'orderNumber' => $this->generateOrderNumber(),
            'userID' => $userID,
            'total' => $finalTotal,
            'discount' => $discount,
            'couponID' => $couponID,
            'paymentMethod' => $paymentMethod,
            'status' => $status,
            'billingAddress' => $this->getBillingAddress($userID),
            'time' => TIME_NOW,
            'paidTime' => $status === 'paid' ? TIME_NOW : 0,
        ]);

        foreach ($orderItems as $orderItem) {
            $statement = WCF::getDB()->prepare('
                INSERT INTO wbbs1_order_item (orderID, productID, title, price, quantity)
                VALUES (?, ?, ?, ?, ?)
            ');
            $statement->execute([
                $order->orderID,
                $orderItem['productID'],
                $orderItem['title'],
                $orderItem['price'],
                $orderItem['quantity'],
            ]);
        }

        if ($couponID > 0) {
            CouponEditor::createFromID($couponID)->update([
                'redemptionCount' => $coupon->redemptionCount + 1,
            ]);
        }

        if ($status === 'paid') {
            $this->fulfillOrder($order->orderID);
        }

        return $order->orderID;
    }

    public function fulfillOrder(int $orderID): void
    {
        $order = OrderEditor::createFromID($orderID);
        if ($order->status === 'paid') {
            return;
        }

        $order->update([
            'status' => 'paid',
            'paidTime' => TIME_NOW,
        ]);

        $statement = WCF::getDB()->prepare('SELECT * FROM wbbs1_order_item WHERE orderID = ?');
        $statement->execute([$orderID]);
        $items = $statement->fetchAll(\PDO::FETCH_ASSOC);

        $licenseManager = new LicenseManager();
        $membershipManager = new MembershipManager();
        $invoiceManager = new InvoiceManager();

        foreach ($items as $item) {
            $productStatement = WCF::getDB()->prepare('SELECT * FROM wbbs1_product WHERE productID = ?');
            $productStatement->execute([$item['productID']]);
            $product = $productStatement->fetch(\PDO::FETCH_ASSOC);
            if (!$product) {
                continue;
            }

            if ($product['productType'] === 'membership' && $product['membershipID'] > 0) {
                $membershipManager->grantMembership(
                    $order->userID,
                    (int) $product['membershipID'],
                    (int) $product['membershipDuration'],
                    $orderID
                );
            }

            if ($product['packageIdentifier'] !== '') {
                for ($i = 0; $i < (int) $item['quantity']; $i++) {
                    $licenseManager->createLicense(
                        $order->userID,
                        (int) $item['productID'],
                        $product['packageIdentifier'],
                        $orderID
                    );
                }
            }
        }

        $invoiceManager->createFromOrder($orderID);
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-' . \date('Ymd') . '-' . \strtoupper(\substr(\bin2hex(\random_bytes(4)), 0, 8));
    }

    private function getBillingAddress(int $userID): string
    {
        $user = WCF::getUser();
        if ($user->userID !== $userID) {
            return '';
        }

        return \json_encode([
            'username' => $user->username,
            'email' => $user->email,
        ], JSON_THROW_ON_ERROR);
    }
}
