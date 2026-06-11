<?php

namespace wcf\system\invoice;

use wcf\data\order\OrderEditor;
use wcf\system\ShopOption;
use wcf\system\WCF;

/**
 * Erstellt und verwaltet Rechnungen.
 */
final class InvoiceManager
{
    public function createFromOrder(int $orderID): int
    {
        $order = OrderEditor::createFromID($orderID);

        $statement = WCF::getDB()->prepare('SELECT * FROM wbbs1_order_item WHERE orderID = ?');
        $statement->execute([$orderID]);
        $items = $statement->fetchAll(\PDO::FETCH_ASSOC);

        $taxRate = (int) ShopOption::get('wbb_shop_tax_rate');
        $taxAmount = (int) \round($order->total * $taxRate / (10000 + $taxRate));

        $invoiceStatement = WCF::getDB()->prepare('
            INSERT INTO wbbs1_invoice
                (orderID, invoiceNumber, userID, total, taxRate, taxAmount, billingAddress, lineItems, status, time)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $invoiceStatement->execute([
            $orderID,
            $this->generateInvoiceNumber(),
            $order->userID,
            $order->total,
            $taxRate,
            $taxAmount,
            $order->billingAddress,
            \json_encode($items, JSON_THROW_ON_ERROR),
            'paid',
            TIME_NOW,
        ]);

        return (int) WCF::getDB()->getInsertID();
    }

    private function generateInvoiceNumber(): string
    {
        $prefix = ShopOption::get('wbb_shop_invoice_prefix') ?: 'INV';
        $counter = (int) ShopOption::get('wbb_shop_invoice_counter');
        $counter++;

        WCF::getDB()->prepare('UPDATE wcf1_option SET optionValue = ? WHERE optionName = ?')
            ->execute([(string) $counter, 'wbb_shop_invoice_counter']);

        return \sprintf('%s-%s-%04d', $prefix, \date('Y'), $counter);
    }
}
