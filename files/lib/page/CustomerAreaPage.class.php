<?php

namespace wcf\page;

use wcf\data\invoice\InvoiceList;
use wcf\data\license\LicenseList;
use wcf\data\order\OrderList;
use wcf\system\cart\CartManager;
use wcf\page\AbstractPage;
use wcf\system\request\LinkHandler;
use wcf\system\WCF;

class CustomerAreaPage extends AbstractPage
{
    public $neededPermissions = ['user.shop.canViewCustomerArea'];

    public $templateName = 'customerArea';

    public function assignVariables()
    {
        parent::assignVariables();

        $userID = WCF::getUser()->userID;

        $orderList = new OrderList();
        $orderList->getByUser($userID);
        $orderList->readObjects();

        $invoiceList = new InvoiceList();
        $invoiceList->getByUser($userID);
        $invoiceList->readObjects();

        $licenseList = new LicenseList();
        $licenseList->getByUser($userID);
        $licenseList->readObjects();

        $cartManager = new CartManager();

        WCF::getTPL()->assign([
            'orders' => $orderList->getObjects(),
            'invoices' => $invoiceList->getObjects(),
            'licenses' => $licenseList->getObjects(),
            'cartItemCount' => \count($cartManager->getItems($userID)),
            'packageServerUrl' => LinkHandler::getInstance()->getLink('PackageServer'),
        ]);
    }
}
