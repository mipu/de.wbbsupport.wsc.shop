<?php

namespace wcf\system\invoice;

use wcf\data\invoice\Invoice;
use wcf\system\ShopOption;

final class InvoicePdfGenerator
{
    private const MARGIN = 50;

    private const RIGHT = 545.28;

    public function generate(Invoice $invoice): string
    {
        $orderNumber = $this->resolveOrderNumber($invoice->orderID);
        $lineItems = $invoice->getLineItemsArray();
        $billingLines = $invoice->getBillingAddressLines();

        $pdf = new SimplePdfDocument();

        $companyName = ShopOption::get('wbb_shop_invoice_company_name') ?: ShopOption::get('wbb_shop_shop_name') ?: 'WBB Support Shop';
        $companyAddress = ShopOption::get('wbb_shop_invoice_company_address');
        $vatId = ShopOption::get('wbb_shop_invoice_vat_id');

        $pdf->setCursorY(780);
        $pdf->text(self::MARGIN, 780, $companyName, 15, true);
        $y = 762;
        if ($companyAddress !== '') {
            foreach (\preg_split('/\r\n|\r|\n/', $companyAddress) ?: [] as $line) {
                if (\trim($line) === '') {
                    continue;
                }
                $pdf->text(self::MARGIN, $y, \trim($line), 10);
                $y -= 14;
            }
        }
        if ($vatId !== '') {
            $pdf->text(self::MARGIN, $y, WCF::getLanguage()->get('wbb.shop.invoice.vatId') . ': ' . $vatId, 10);
        }

        $pdf->fillRect(340, 730, 205, 90, 0.94);
        $pdf->text(350, 805, WCF::getLanguage()->get('wbb.shop.invoice.title'), 16, true);
        $pdf->text(350, 785, WCF::getLanguage()->get('wbb.shop.invoice.number'), 10, true);
        $pdf->text(350, 771, $invoice->invoiceNumber, 11);
        $pdf->text(350, 755, WCF::getLanguage()->get('wbb.shop.invoice.date'), 10, true);
        $pdf->text(350, 741, \date('d.m.Y', $invoice->time), 11);
        if ($orderNumber !== '') {
            $pdf->text(430, 755, WCF::getLanguage()->get('wbb.shop.invoice.orderNumber'), 10, true);
            $pdf->text(430, 741, $orderNumber, 11);
        }

        $pdf->setCursorY(700);
        $pdf->horizontalRule();

        $pdf->writeLine(WCF::getLanguage()->get('wbb.shop.invoice.billingAddress'), 12, true);
        foreach ($billingLines as $line) {
            $pdf->writeLine($line, 10);
        }

        $pdf->moveDown(6);
        $tableTop = $pdf->getCursorY();
        $pdf->fillRect(self::MARGIN, $tableTop - 16, self::RIGHT - self::MARGIN, 18, 0.88);
        $pdf->text(self::MARGIN + 4, $tableTop - 12, WCF::getLanguage()->get('wbb.shop.invoice.column.description'), 10, true);
        $pdf->text(320, $tableTop - 12, WCF::getLanguage()->get('wbb.shop.invoice.column.qty'), 10, true);
        $pdf->text(380, $tableTop - 12, WCF::getLanguage()->get('wbb.shop.invoice.column.unitPrice'), 10, true);
        $pdf->textRight(self::RIGHT - 4, $tableTop - 12, WCF::getLanguage()->get('wbb.shop.invoice.column.total'), 10, true);
        $pdf->setCursorY($tableTop - 22);

        foreach ($lineItems as $item) {
            $title = (string) ($item['title'] ?? WCF::getLanguage()->get('wbb.shop.invoice.lineItem'));
            $quantity = (int) ($item['quantity'] ?? 1);
            $price = (int) ($item['price'] ?? 0);
            $lineTotal = $price * $quantity;

            foreach ($pdf->wrapText($title, 38) as $index => $line) {
                if ($index === 0) {
                    $pdf->text(self::MARGIN + 2, $pdf->getCursorY(), $line, 10);
                    $pdf->text(325, $pdf->getCursorY(), (string) $quantity, 10);
                    $pdf->text(380, $pdf->getCursorY(), Invoice::formatMoney($price), 10);
                    $pdf->textRight(self::RIGHT - 2, $pdf->getCursorY(), Invoice::formatMoney($lineTotal), 10);
                    $pdf->moveDown(14);
                } else {
                    $pdf->writeLine($line, 10, false, self::MARGIN + 12);
                }
            }
            $pdf->moveDown(2);
        }

        $pdf->horizontalRule();

        $netTotal = $invoice->total - $invoice->taxAmount;
        $taxPercent = $invoice->taxRate > 0 ? \number_format($invoice->taxRate / 100, 2, ',', '.') : '0,00';
        $totalsTop = $pdf->getCursorY() - 4;

        $pdf->fillRect(330, $totalsTop - 58, 215, 62, 0.96);
        $pdf->text(340, $totalsTop - 12, WCF::getLanguage()->get('wbb.shop.invoice.netTotal'), 10);
        $pdf->textRight(self::RIGHT - 10, $totalsTop - 12, Invoice::formatMoney($netTotal), 10);
        $pdf->text(340, $totalsTop - 28, WCF::getLanguage()->getDynamicVariable('wbb.shop.invoice.taxAmount', ['rate' => $taxPercent]), 10);
        $pdf->textRight(self::RIGHT - 10, $totalsTop - 28, Invoice::formatMoney($invoice->taxAmount), 10);
        $pdf->text(340, $totalsTop - 46, WCF::getLanguage()->get('wbb.shop.invoice.grandTotal'), 12, true);
        $pdf->textRight(self::RIGHT - 10, $totalsTop - 46, Invoice::formatMoney($invoice->total), 12, true);

        $pdf->setCursorY($totalsTop - 80);
        $pdf->writeParagraph(WCF::getLanguage()->get('wbb.shop.invoice.footer'), 9);

        return $pdf->render();
    }

    private function resolveOrderNumber(int $orderID): string
    {
        if ($orderID <= 0) {
            return '';
        }

        $statement = WCF::getDB()->prepare('SELECT orderNumber FROM wbbs1_order WHERE orderID = ?');
        $statement->execute([$orderID]);
        $orderNumber = $statement->fetchSingleColumn();

        return $orderNumber !== false ? (string) $orderNumber : '';
    }
}
