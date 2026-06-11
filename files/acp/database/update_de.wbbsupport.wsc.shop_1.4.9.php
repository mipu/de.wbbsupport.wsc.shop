<?php

use wcf\system\database\table\column\DefaultFalseBooleanDatabaseTableColumn;
use wcf\system\database\table\column\NotNullInt10DatabaseTableColumn;
use wcf\system\database\table\column\ObjectIdDatabaseTableColumn;
use wcf\system\database\table\column\TextDatabaseTableColumn;
use wcf\system\database\table\column\VarcharDatabaseTableColumn;
use wcf\system\database\table\DatabaseTable;
use wcf\system\database\table\index\DatabaseTableIndex;
use wcf\system\database\table\index\DatabaseTablePrimaryIndex;
use wcf\system\WCF;

$productTableName = 'wcf' . WCF_N . '_wbbs1_product';
$reviewTableName = 'wcf' . WCF_N . '_wbbs1_product_review';

try {
    $hasCumulativeLikes = false;
    $statement = WCF::getDB()->prepare('SHOW COLUMNS FROM ' . $productTableName);
    $statement->execute();
    while ($row = $statement->fetchArray()) {
        if ($row['Field'] === 'cumulativeLikes') {
            $hasCumulativeLikes = true;
            break;
        }
    }

    if (!$hasCumulativeLikes) {
        WCF::getDB()
            ->prepare('ALTER TABLE ' . $productTableName . ' ADD COLUMN cumulativeLikes INT(10) NOT NULL DEFAULT 0')
            ->execute();
    }
} catch (\Exception) {
}

try {
    WCF::getDB()->prepare('SELECT 1 FROM ' . $reviewTableName . ' LIMIT 1')->execute();
} catch (\Exception) {
    WCF::getDB()->prepare(
        'CREATE TABLE ' . $reviewTableName . ' (
            reviewID INT(10) NOT NULL AUTO_INCREMENT,
            productID INT(10) NOT NULL,
            userID INT(10) NOT NULL,
            rating INT(10) NOT NULL,
            title VARCHAR(255) NOT NULL DEFAULT \'\',
            message TEXT NOT NULL,
            isDisabled TINYINT(1) NOT NULL DEFAULT 0,
            time INT(10) NOT NULL,
            PRIMARY KEY (reviewID),
            KEY productID (productID),
            UNIQUE KEY userID_productID (userID, productID)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_520_ci',
    )->execute();
}

$packageStatement = WCF::getDB()->prepare('SELECT packageID FROM wcf1_package WHERE package = ?');
$packageStatement->execute(['de.wbbsupport.wsc.shop']);
$packageID = (int) $packageStatement->fetchSingleColumn();

if ($packageID > 0) {
    $logCheck = WCF::getDB()->prepare('
        SELECT 1
        FROM wcf1_package_installation_sql_log
        WHERE packageID = ?
          AND sqlTable = ?
          AND sqlColumn = ?
          AND sqlIndex = ?
        LIMIT 1
    ');
    $logCheck->execute([$packageID, $reviewTableName, '', '']);
    if (!$logCheck->fetchSingleColumn()) {
        WCF::getDB()->prepare('
            INSERT INTO wcf1_package_installation_sql_log
                (packageID, sqlTable, sqlColumn, sqlIndex, isDone)
            VALUES (?, ?, ?, ?, ?)
        ')->execute([$packageID, $reviewTableName, '', '', 1]);
    }
}

return [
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
