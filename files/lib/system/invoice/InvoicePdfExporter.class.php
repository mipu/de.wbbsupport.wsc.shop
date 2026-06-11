<?php

namespace wcf\system\invoice;

use wcf\data\invoice\Invoice;
use wcf\system\exception\IllegalLinkException;
use wcf\system\exception\PermissionDeniedException;
use wcf\system\WCF;

final class InvoicePdfExporter
{
    public function assertCanDownload(Invoice $invoice): void
    {
        if (!$invoice->invoiceID) {
            throw new IllegalLinkException();
        }

        if (WCF::getSession()->getPermission('admin.shop.canManageOrders')) {
            return;
        }

        if (!WCF::getUser()->userID) {
            throw new PermissionDeniedException();
        }

        if (!WCF::getSession()->getPermission('user.shop.canViewCustomerArea')) {
            throw new PermissionDeniedException();
        }

        if ((int) WCF::getUser()->userID !== (int) $invoice->userID) {
            throw new PermissionDeniedException();
        }
    }

    public function send(Invoice $invoice): never
    {
        $this->assertCanDownload($invoice);

        $pdf = (new InvoicePdfGenerator())->generate($invoice);
        $filename = $this->buildFilename($invoice);

        \header('Content-Type: application/pdf');
        \header('Content-Disposition: attachment; filename="' . $filename . '"');
        \header('Content-Length: ' . \strlen($pdf));
        \header('Cache-Control: private, max-age=0, must-revalidate');
        \header('Pragma: public');

        echo $pdf;
        exit;
    }

    private function buildFilename(Invoice $invoice): string
    {
        $safeNumber = \preg_replace('/[^a-zA-Z0-9._-]+/', '_', $invoice->invoiceNumber) ?: 'invoice';

        return $safeNumber . '.pdf';
    }
}
