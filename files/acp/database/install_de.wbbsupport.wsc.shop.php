<?php

use wcf\system\database\table\column\DefaultFalseBooleanDatabaseTableColumn;
use wcf\system\database\table\column\DefaultTrueBooleanDatabaseTableColumn;
use wcf\system\database\table\column\EnumDatabaseTableColumn;
use wcf\system\database\table\column\IntDatabaseTableColumn;
use wcf\system\database\table\column\MediumtextDatabaseTableColumn;
use wcf\system\database\table\column\NotNullInt10DatabaseTableColumn;
use wcf\system\database\table\column\NotNullVarchar255DatabaseTableColumn;
use wcf\system\database\table\column\ObjectIdDatabaseTableColumn;
use wcf\system\database\table\column\TextDatabaseTableColumn;
use wcf\system\database\table\column\VarcharDatabaseTableColumn;
use wcf\system\database\table\DatabaseTable;
use wcf\system\database\table\index\DatabaseTableIndex;
use wcf\system\database\table\index\DatabaseTablePrimaryIndex;

return [
    // Kategorien
    DatabaseTable::create('wbbs1_category')
        ->columns([
            ObjectIdDatabaseTableColumn::create('categoryID'),
            NotNullVarchar255DatabaseTableColumn::create('title'),
            TextDatabaseTableColumn::create('description'),
            NotNullInt10DatabaseTableColumn::create('showOrder')->defaultValue(0),
            DefaultFalseBooleanDatabaseTableColumn::create('isDisabled'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['categoryID']),
        ]),

    // Produkte (Download-Plugins)
    DatabaseTable::create('wbbs1_product')
        ->columns([
            ObjectIdDatabaseTableColumn::create('productID'),
            NotNullInt10DatabaseTableColumn::create('categoryID')->defaultValue(0),
            NotNullVarchar255DatabaseTableColumn::create('title'),
            TextDatabaseTableColumn::create('description'),
            TextDatabaseTableColumn::create('shortDescription'),
            VarcharDatabaseTableColumn::create('packageIdentifier')->length(191),
            NotNullInt10DatabaseTableColumn::create('price')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('currencyID')->defaultValue(1),
            EnumDatabaseTableColumn::create('productType')
                ->enumValues(['download', 'membership', 'free'])
                ->notNull()
                ->defaultValue('download'),
            NotNullInt10DatabaseTableColumn::create('membershipID')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('membershipDuration')->defaultValue(0),
            DefaultFalseBooleanDatabaseTableColumn::create('isDisabled'),
            DefaultFalseBooleanDatabaseTableColumn::create('isFeatured'),
            NotNullInt10DatabaseTableColumn::create('showOrder')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('cumulativeLikes')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('time'),
            NotNullInt10DatabaseTableColumn::create('updateTime'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['productID']),
            DatabaseTableIndex::create('packageIdentifier')->columns(['packageIdentifier']),
            DatabaseTableIndex::create('categoryID')->columns(['categoryID']),
        ]),

    // Produktdateien (Package-Archive)
    DatabaseTable::create('wbbs1_product_file')
        ->columns([
            ObjectIdDatabaseTableColumn::create('fileID'),
            NotNullInt10DatabaseTableColumn::create('productID'),
            NotNullVarchar255DatabaseTableColumn::create('filename'),
            NotNullVarchar255DatabaseTableColumn::create('version'),
            NotNullInt10DatabaseTableColumn::create('filesize')->defaultValue(0),
            NotNullVarchar255DatabaseTableColumn::create('sha256'),
            NotNullInt10DatabaseTableColumn::create('downloads')->defaultValue(0),
            DefaultFalseBooleanDatabaseTableColumn::create('isLatest'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['fileID']),
            DatabaseTableIndex::create('productID')->columns(['productID']),
        ]),

    // Produktbilder & Screenshots
    DatabaseTable::create('wbbs1_product_image')
        ->columns([
            ObjectIdDatabaseTableColumn::create('imageID'),
            NotNullInt10DatabaseTableColumn::create('productID'),
            EnumDatabaseTableColumn::create('imageType')
                ->enumValues(['cover', 'screenshot', 'gallery', 'icon'])
                ->notNull()
                ->defaultValue('gallery'),
            NotNullVarchar255DatabaseTableColumn::create('filename'),
            VarcharDatabaseTableColumn::create('originalFilename')->length(255),
            VarcharDatabaseTableColumn::create('title')->length(255),
            NotNullInt10DatabaseTableColumn::create('filesize')->defaultValue(0),
            VarcharDatabaseTableColumn::create('mimeType')->length(100),
            NotNullInt10DatabaseTableColumn::create('showOrder')->defaultValue(0),
            DefaultFalseBooleanDatabaseTableColumn::create('isCover'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['imageID']),
            DatabaseTableIndex::create('productID')->columns(['productID']),
            DatabaseTableIndex::create('productID_imageType')->columns(['productID', 'imageType']),
        ]),

    // Produkt-Funktionen (Feature-Liste)
    DatabaseTable::create('wbbs1_product_feature')
        ->columns([
            ObjectIdDatabaseTableColumn::create('featureID'),
            NotNullInt10DatabaseTableColumn::create('productID'),
            NotNullVarchar255DatabaseTableColumn::create('title'),
            TextDatabaseTableColumn::create('description'),
            NotNullInt10DatabaseTableColumn::create('showOrder')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['featureID']),
            DatabaseTableIndex::create('productID')->columns(['productID']),
        ]),

    // Produkt-Unterseiten
    DatabaseTable::create('wbbs1_product_page')
        ->columns([
            ObjectIdDatabaseTableColumn::create('pageID'),
            NotNullInt10DatabaseTableColumn::create('productID'),
            NotNullVarchar255DatabaseTableColumn::create('title'),
            NotNullVarchar255DatabaseTableColumn::create('slug'),
            MediumtextDatabaseTableColumn::create('content'),
            NotNullInt10DatabaseTableColumn::create('showOrder')->defaultValue(0),
            DefaultFalseBooleanDatabaseTableColumn::create('isDisabled'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['pageID']),
            DatabaseTableIndex::create('productID')->columns(['productID']),
            DatabaseTableIndex::create('productID_slug')
                ->type(DatabaseTableIndex::UNIQUE_TYPE)
                ->columns(['productID', 'slug']),
        ]),

    // Gutscheine
    DatabaseTable::create('wbbs1_coupon')
        ->columns([
            ObjectIdDatabaseTableColumn::create('couponID'),
            NotNullVarchar255DatabaseTableColumn::create('code'),
            EnumDatabaseTableColumn::create('discountType')
                ->enumValues(['percent', 'fixed'])
                ->notNull()
                ->defaultValue('percent'),
            NotNullInt10DatabaseTableColumn::create('discountValue')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('maxRedemptions')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('redemptionCount')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('minOrderValue')->defaultValue(0),
            IntDatabaseTableColumn::create('validFrom'),
            IntDatabaseTableColumn::create('validTo'),
            DefaultFalseBooleanDatabaseTableColumn::create('isDisabled'),
            TextDatabaseTableColumn::create('productIDs'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['couponID']),
            DatabaseTableIndex::create('code')->type(DatabaseTableIndex::UNIQUE_TYPE)->columns(['code']),
        ]),

    // Mitgliedschaften
    DatabaseTable::create('wbbs1_membership')
        ->columns([
            ObjectIdDatabaseTableColumn::create('membershipID'),
            NotNullVarchar255DatabaseTableColumn::create('title'),
            TextDatabaseTableColumn::create('description'),
            NotNullInt10DatabaseTableColumn::create('groupID'),
            NotNullInt10DatabaseTableColumn::create('durationDays')->defaultValue(30),
            NotNullInt10DatabaseTableColumn::create('price')->defaultValue(0),
            DefaultFalseBooleanDatabaseTableColumn::create('isDisabled'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['membershipID']),
        ]),

    // Benutzer-Mitgliedschaften
    DatabaseTable::create('wbbs1_user_membership')
        ->columns([
            ObjectIdDatabaseTableColumn::create('userMembershipID'),
            NotNullInt10DatabaseTableColumn::create('userID'),
            NotNullInt10DatabaseTableColumn::create('membershipID'),
            NotNullInt10DatabaseTableColumn::create('groupID'),
            IntDatabaseTableColumn::create('validFrom'),
            IntDatabaseTableColumn::create('validTo'),
            DefaultTrueBooleanDatabaseTableColumn::create('isActive'),
            NotNullInt10DatabaseTableColumn::create('orderID')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['userMembershipID']),
            DatabaseTableIndex::create('userID')->columns(['userID']),
        ]),

    // Bestellungen
    DatabaseTable::create('wbbs1_order')
        ->columns([
            ObjectIdDatabaseTableColumn::create('orderID'),
            NotNullVarchar255DatabaseTableColumn::create('orderNumber'),
            NotNullInt10DatabaseTableColumn::create('userID'),
            NotNullInt10DatabaseTableColumn::create('total')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('discount')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('couponID')->defaultValue(0),
            EnumDatabaseTableColumn::create('paymentMethod')
                ->enumValues(['paypal', 'banktransfer', 'free'])
                ->notNull()
                ->defaultValue('banktransfer'),
            EnumDatabaseTableColumn::create('status')
                ->enumValues(['pending', 'awaiting_payment', 'paid', 'cancelled', 'refunded'])
                ->notNull()
                ->defaultValue('pending'),
            VarcharDatabaseTableColumn::create('paymentReference')->length(255),
            MediumtextDatabaseTableColumn::create('billingAddress'),
            NotNullInt10DatabaseTableColumn::create('time'),
            IntDatabaseTableColumn::create('paidTime'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['orderID']),
            DatabaseTableIndex::create('orderNumber')->type(DatabaseTableIndex::UNIQUE_TYPE)->columns(['orderNumber']),
            DatabaseTableIndex::create('userID')->columns(['userID']),
            DatabaseTableIndex::create('status')->columns(['status']),
        ]),

    // Bestellpositionen
    DatabaseTable::create('wbbs1_order_item')
        ->columns([
            ObjectIdDatabaseTableColumn::create('orderItemID'),
            NotNullInt10DatabaseTableColumn::create('orderID'),
            NotNullInt10DatabaseTableColumn::create('productID'),
            NotNullVarchar255DatabaseTableColumn::create('title'),
            NotNullInt10DatabaseTableColumn::create('price')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('quantity')->defaultValue(1),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['orderItemID']),
            DatabaseTableIndex::create('orderID')->columns(['orderID']),
        ]),

    // Rechnungen
    DatabaseTable::create('wbbs1_invoice')
        ->columns([
            ObjectIdDatabaseTableColumn::create('invoiceID'),
            NotNullInt10DatabaseTableColumn::create('orderID'),
            NotNullVarchar255DatabaseTableColumn::create('invoiceNumber'),
            NotNullInt10DatabaseTableColumn::create('userID'),
            NotNullInt10DatabaseTableColumn::create('total')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('taxRate')->defaultValue(0),
            NotNullInt10DatabaseTableColumn::create('taxAmount')->defaultValue(0),
            MediumtextDatabaseTableColumn::create('billingAddress'),
            MediumtextDatabaseTableColumn::create('lineItems'),
            EnumDatabaseTableColumn::create('status')
                ->enumValues(['draft', 'issued', 'paid', 'cancelled'])
                ->notNull()
                ->defaultValue('issued'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['invoiceID']),
            DatabaseTableIndex::create('invoiceNumber')->type(DatabaseTableIndex::UNIQUE_TYPE)->columns(['invoiceNumber']),
            DatabaseTableIndex::create('orderID')->columns(['orderID']),
            DatabaseTableIndex::create('userID')->columns(['userID']),
        ]),

    // Lizenzen (Paketserver-Zugang)
    DatabaseTable::create('wbbs1_license')
        ->columns([
            ObjectIdDatabaseTableColumn::create('licenseID'),
            NotNullInt10DatabaseTableColumn::create('userID'),
            NotNullInt10DatabaseTableColumn::create('productID'),
            NotNullVarchar255DatabaseTableColumn::create('packageIdentifier'),
            NotNullVarchar255DatabaseTableColumn::create('licenseKey'),
            NotNullVarchar255DatabaseTableColumn::create('serialNumber'),
            NotNullInt10DatabaseTableColumn::create('orderID')->defaultValue(0),
            DefaultTrueBooleanDatabaseTableColumn::create('isActive'),
            IntDatabaseTableColumn::create('validTo'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['licenseID']),
            DatabaseTableIndex::create('licenseKey')->type(DatabaseTableIndex::UNIQUE_TYPE)->columns(['licenseKey']),
            DatabaseTableIndex::create('serialNumber')->type(DatabaseTableIndex::UNIQUE_TYPE)->columns(['serialNumber']),
            DatabaseTableIndex::create('userID_package')->columns(['userID', 'packageIdentifier']),
        ]),

    // Warenkorb (Session-basiert, optional persistiert)
    DatabaseTable::create('wbbs1_cart_item')
        ->columns([
            ObjectIdDatabaseTableColumn::create('cartItemID'),
            NotNullInt10DatabaseTableColumn::create('userID'),
            NotNullInt10DatabaseTableColumn::create('productID'),
            NotNullInt10DatabaseTableColumn::create('quantity')->defaultValue(1),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['cartItemID']),
            DatabaseTableIndex::create('userID')->columns(['userID']),
        ]),

    // Download-Protokoll
    DatabaseTable::create('wbbs1_download_log')
        ->columns([
            ObjectIdDatabaseTableColumn::create('logID'),
            NotNullInt10DatabaseTableColumn::create('userID'),
            NotNullInt10DatabaseTableColumn::create('productID'),
            NotNullInt10DatabaseTableColumn::create('fileID'),
            VarcharDatabaseTableColumn::create('ipAddress')->length(39),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['logID']),
            DatabaseTableIndex::create('userID')->columns(['userID']),
        ]),

    // Produkt-Rezensionen
    DatabaseTable::create('wbbs1_product_review')
        ->columns([
            ObjectIdDatabaseTableColumn::create('reviewID'),
            NotNullInt10DatabaseTableColumn::create('productID'),
            NotNullInt10DatabaseTableColumn::create('userID'),
            NotNullInt10DatabaseTableColumn::create('rating'),
            VarcharDatabaseTableColumn::create('title')->length(255),
            TextDatabaseTableColumn::create('message'),
            DefaultFalseBooleanDatabaseTableColumn::create('isDisabled'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['reviewID']),
            DatabaseTableIndex::create('productID')->columns(['productID']),
            DatabaseTableIndex::create('userID_productID')
                ->type(DatabaseTableIndex::UNIQUE_TYPE)
                ->columns(['userID', 'productID']),
        ]),

    // Import-Mapping VieCode → WBB Shop
    DatabaseTable::create('wbbs1_import_map')
        ->columns([
            ObjectIdDatabaseTableColumn::create('mapID'),
            NotNullVarchar255DatabaseTableColumn::create('entityType'),
            NotNullInt10DatabaseTableColumn::create('sourceID'),
            NotNullInt10DatabaseTableColumn::create('targetID'),
            NotNullInt10DatabaseTableColumn::create('time'),
        ])
        ->indices([
            DatabaseTablePrimaryIndex::create()->columns(['mapID']),
            DatabaseTableIndex::create('entityType_sourceID')
                ->type(DatabaseTableIndex::UNIQUE_TYPE)
                ->columns(['entityType', 'sourceID']),
        ]),
];
