<?php

namespace wcf\acp\page;

use wcf\data\invoice\Invoice;
use wcf\system\invoice\InvoicePdfExporter;
use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;

class InvoiceDownloadPage extends AbstractPage
{
    public $useTemplate = false;

    public $neededPermissions = ['admin.shop.canManageOrders'];

    public $objectID = 0;

    public function readParameters()
    {
        parent::readParameters();

        if (isset($_REQUEST['id'])) {
            $this->objectID = \intval($_REQUEST['id']);
        }
        if ($this->objectID <= 0) {
            throw new IllegalLinkException();
        }
    }

    public function readData()
    {
        parent::readData();

        $invoice = new Invoice($this->objectID);
        (new InvoicePdfExporter())->send($invoice);
    }
}
