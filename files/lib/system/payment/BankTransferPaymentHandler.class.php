<?php

namespace wcf\system\payment;

use wcf\data\order\OrderEditor;
use wcf\system\checkout\CheckoutManager;
use wcf\system\ShopOption;

/**
 * Manuelle Freigabe für Überweisungen.
 */
final class BankTransferPaymentHandler
{
    public function markAsPaid(int $orderID, ?string $reference = null): void
    {
        $order = OrderEditor::createFromID($orderID);
        if ($order->status === 'paid') {
            return;
        }

        $order->update([
            'status' => 'paid',
            'paidTime' => TIME_NOW,
            'paymentReference' => $reference ?? $order->paymentReference,
        ]);

        (new CheckoutManager())->fulfillOrder($orderID);
    }

    public function getBankDetails(): array
    {
        return [
            'accountHolder' => ShopOption::get('wbb_shop_bank_account_holder'),
            'iban' => ShopOption::get('wbb_shop_bank_iban'),
            'bic' => ShopOption::get('wbb_shop_bank_bic'),
            'bankName' => ShopOption::get('wbb_shop_bank_name'),
        ];
    }
}
