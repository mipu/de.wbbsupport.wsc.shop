<?php

namespace wcf\acp\page;

use wcf\system\importer\VieCodeShopImporter;
use wcf\page\AbstractPage;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class VieCodeImportPage extends AbstractPage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.importer';

    public $templateName = 'vieCodeImport';

    public $neededPermissions = ['admin.shop.canImport'];

    /** @var array<string, int>|null */
    public $importStats;

    public function readData()
    {
        parent::readData();

        if (isset($_POST['import']) && ShopCsrfUtil::isValidPostRequest()) {
            $importer = new VieCodeShopImporter();
            $this->importStats = $importer->importAll(
                !empty($_POST['importProducts']),
                !empty($_POST['importProductContent']),
                !empty($_POST['importProductPackages']),
                !empty($_POST['importProductImages']),
                !empty($_POST['importProductFeatures']),
                !empty($_POST['importProductPages']),
                !empty($_POST['importCoupons']),
                !empty($_POST['importMemberships']),
                !empty($_POST['importLicenses']),
                !empty($_POST['importOrders']),
                !empty($_POST['importInvoices']),
                !empty($_POST['importUserMemberships']),
                !empty($_POST['importCategories'])
            );
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        $importer = new VieCodeShopImporter();
        WCF::getTPL()->assign([
            'vieCodeInstalled' => $importer->isVieCodeInstalled(),
            'importStats' => $this->importStats,
        ]);
    }
}
