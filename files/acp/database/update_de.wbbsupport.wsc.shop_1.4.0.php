<?php

use wcf\system\database\table\column\DefaultFalseBooleanDatabaseTableColumn;
use wcf\system\database\table\column\NotNullInt10DatabaseTableColumn;
use wcf\system\database\table\column\NotNullVarchar255DatabaseTableColumn;
use wcf\system\database\table\column\ObjectIdDatabaseTableColumn;
use wcf\system\database\table\column\TextDatabaseTableColumn;
use wcf\system\database\table\column\VarcharDatabaseTableColumn;
use wcf\system\database\table\DatabaseTable;
use wcf\system\database\table\index\DatabaseTableIndex;
use wcf\system\database\table\index\DatabaseTablePrimaryIndex;
use wcf\system\database\table\PartialDatabaseTable;

return [
    PartialDatabaseTable::create('wbbs1_product')
        ->columns([
            NotNullInt10DatabaseTableColumn::create('cumulativeLikes')->defaultValue(0),
        ]),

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
];
