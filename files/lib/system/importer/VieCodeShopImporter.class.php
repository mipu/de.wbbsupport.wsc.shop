<?php

namespace wcf\system\importer;

use wcf\data\coupon\CouponEditor;
use wcf\data\membership\MembershipEditor;
use wcf\data\product\ProductEditor;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

/**
 * Importiert Daten aus VieCode Shop (shop1_* Tabellen) in wbbs1_* Tabellen.
 */
final class VieCodeShopImporter
{
    private VieCodeSchemaHelper $schema;

    private VieCodeImportMapHelper $map;

    public function __construct(
        ?VieCodeSchemaHelper $schema = null,
        ?VieCodeImportMapHelper $map = null,
    ) {
        $this->schema = $schema ?? new VieCodeSchemaHelper();
        $this->map = $map ?? new VieCodeImportMapHelper();
    }

    public function isVieCodeInstalled(): bool
    {
        try {
            $columns = WCF::getDB()->prepare('SHOW COLUMNS FROM shop1_product LIKE ?');
            $columns->execute(['productTypeID']);
            return $columns->fetch() !== false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * @return array{
     *     products: int,
     *     coupons: int,
     *     memberships: int,
     *     licenses: int,
     *     orders: int,
     *     orderItems: int,
     *     invoices: int,
     *     userMemberships: int,
     *     ordersSkipped: int,
     *     productContentUpdated: int,
     *     packages: int,
     *     packagesMissing: int,
     *     packagesSkipped: int,
     *     images: int,
     *     imagesMissing: int,
     *     imagesSkipped: int,
     *     features: int,
     *     productPages: int,
     *     extrasSkipped: int,
     *     categories: int,
     *     categoriesSkipped: int
     * }
     */
    public function importAll(
        bool $importProducts = true,
        bool $importProductContent = true,
        bool $importProductPackages = true,
        bool $importProductImages = true,
        bool $importProductFeatures = true,
        bool $importProductPages = true,
        bool $importCoupons = true,
        bool $importMemberships = true,
        bool $importLicenses = true,
        bool $importOrders = true,
        bool $importInvoices = true,
        bool $importUserMemberships = true,
        bool $importCategories = true,
    ): array {
        if (!$this->isVieCodeInstalled()) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.importer.viecode.notFound'));
        }

        $stats = [
            'products' => 0,
            'coupons' => 0,
            'memberships' => 0,
            'licenses' => 0,
            'orders' => 0,
            'orderItems' => 0,
            'invoices' => 0,
            'userMemberships' => 0,
            'ordersSkipped' => 0,
            'productContentUpdated' => 0,
            'packages' => 0,
            'packagesMissing' => 0,
            'packagesSkipped' => 0,
            'images' => 0,
            'imagesMissing' => 0,
            'imagesSkipped' => 0,
            'features' => 0,
            'productPages' => 0,
            'extrasSkipped' => 0,
            'categories' => 0,
            'categoriesSkipped' => 0,
        ];

        // Reihenfolge: Kategorien vor Produkten (categoryID-Mapping)
        if ($importCategories) {
            $categoryStats = (new VieCodeCategoryImporter($this->schema, $this->map))->importAll();
            $stats['categories'] = $categoryStats['categories'];
            $stats['categoriesSkipped'] = $categoryStats['skipped'];
        }

        // Stammdaten vor Bestellungen (FK-Mapping)
        if ($importProducts || $importProductContent) {
            $productStats = $this->importProducts($importProducts, $importProductContent);
            $stats['products'] = $productStats['created'];
            $stats['productContentUpdated'] = $productStats['contentUpdated'];
        }
        if ($importProductPackages) {
            $packageStats = (new VieCodeProductPackageImporter($this->schema, $this->map))->importAll();
            $stats['packages'] = $packageStats['packages'];
            $stats['packagesMissing'] = $packageStats['missing'];
            $stats['packagesSkipped'] = $packageStats['skipped'];
        }
        if ($importProductImages) {
            $imageStats = (new VieCodeProductImageImporter($this->schema, $this->map))->importAll();
            $stats['images'] = $imageStats['images'];
            $stats['imagesMissing'] = $imageStats['missing'];
            $stats['imagesSkipped'] = $imageStats['skipped'];
        }
        if ($importProductFeatures || $importProductPages) {
            $extraStats = (new VieCodeProductExtraImporter($this->schema, $this->map))->importAll(
                $importProductFeatures,
                $importProductPages,
            );
            $stats['features'] = $extraStats['features'];
            $stats['productPages'] = $extraStats['pages'];
            $stats['extrasSkipped'] = $extraStats['skipped'];
        }
        if ($importCoupons) {
            $stats['coupons'] = $this->importCoupons();
        }
        if ($importMemberships) {
            $stats['memberships'] = $this->importMemberships();
        }
        if ($importLicenses) {
            $stats['licenses'] = $this->importLicenses();
        }

        $orderImporter = new VieCodeOrderImporter($this->schema, $this->map);
        if ($importOrders) {
            $orderStats = $orderImporter->import($importInvoices, $importUserMemberships);
            $stats['orders'] = $orderStats['orders'];
            $stats['orderItems'] = $orderStats['orderItems'];
            $stats['invoices'] = $orderStats['invoices'];
            $stats['userMemberships'] = $orderStats['userMemberships'];
            $stats['ordersSkipped'] = $orderStats['skipped'];
        } else {
            if ($importInvoices) {
                $stats['invoices'] = $orderImporter->importInvoicesOnly();
            }
            if ($importUserMemberships) {
                $stats['userMemberships'] = $orderImporter->importUserMembershipsOnly();
            }
            $orderImporter->remapLicenseReferences();
        }

        return $stats;
    }

    /**
     * @return array{created: int, contentUpdated: int}
     */
    private function importProducts(bool $createProducts = true, bool $importContent = true): array
    {
        $created = 0;
        $contentUpdated = 0;
        $contentResolver = new VieCodeProductContentResolver($this->schema);

        $vieProducts = WCF::getDB()->prepare('SELECT * FROM shop1_product');
        $vieProducts->execute();

        while ($row = $vieProducts->fetch(\PDO::FETCH_ASSOC)) {
            $sourceID = (int) ($row['productID'] ?? 0);
            $content = $contentResolver->resolve($sourceID, $row);

            $title = (string) ($row['title'] ?? 'Importiertes Produkt');
            $packageIdentifier = (string) $this->schema->pickValue($row, [
                'packageName',
                'packageIdentifier',
                'identifier',
            ], '');

            $targetID = $sourceID > 0 ? $this->map->getTargetID('product', $sourceID) : null;
            if ($targetID === null) {
                $targetID = $this->findExistingProductID($title, $packageIdentifier);
            }

            if ($targetID === null && $createProducts) {
                $product = ProductEditor::create([
                    'categoryID' => $this->resolveMappedCategoryID($row),
                    'title' => $title,
                    'description' => $content['description'],
                    'shortDescription' => $content['shortDescription'],
                    'packageIdentifier' => $packageIdentifier,
                    'price' => (int) ($row['price'] ?? 0),
                    'currencyID' => 1,
                    'productType' => $this->mapProductType($row),
                    'membershipID' => (int) ($row['membershipID'] ?? 0),
                    'membershipDuration' => (int) $this->schema->pickValue($row, [
                        'membershipDuration',
                        'duration',
                    ], 0),
                    'isDisabled' => (int) ($row['isDisabled'] ?? 0),
                    'isFeatured' => (int) ($row['isFeatured'] ?? 0),
                    'showOrder' => (int) ($row['showOrder'] ?? 0),
                    'time' => (int) ($row['time'] ?? TIME_NOW),
                    'updateTime' => TIME_NOW,
                ]);
                $targetID = $product->productID;
                $created++;
            } elseif ($targetID !== null) {
                $updates = [];
                if ($importContent && ($content['description'] !== '' || $content['shortDescription'] !== '')) {
                    $updates['description'] = $content['description'];
                    $updates['shortDescription'] = $content['shortDescription'];
                }
                $mappedCategoryID = $this->resolveMappedCategoryID($row);
                if ($mappedCategoryID > 0) {
                    $updates['categoryID'] = $mappedCategoryID;
                }
                if ($updates !== []) {
                    $updates['updateTime'] = TIME_NOW;
                    ProductEditor::createFromID($targetID)->update($updates);
                    if (isset($updates['description']) || isset($updates['shortDescription'])) {
                        $contentUpdated++;
                    }
                }
            }

            if ($sourceID > 0 && $targetID !== null) {
                $this->map->setMapping('product', $sourceID, $targetID);
            }
        }

        return ['created' => $created, 'contentUpdated' => $contentUpdated];
    }

    private function importCoupons(): int
    {
        $count = 0;
        if (!$this->schema->tableExists('shop1_coupon')) {
            return 0;
        }

        $coupons = WCF::getDB()->prepare('SELECT * FROM shop1_coupon');
        $coupons->execute();
        while ($row = $coupons->fetch(\PDO::FETCH_ASSOC)) {
            $sourceID = (int) ($row['couponID'] ?? 0);
            if ($sourceID > 0 && $this->map->hasMapping('coupon', $sourceID)) {
                continue;
            }

            $code = (string) $this->schema->pickValue($row, ['code', 'couponCode'], '');
            if ($code === '') {
                continue;
            }

            $check = WCF::getDB()->prepare('SELECT couponID FROM wbbs1_coupon WHERE code = ?');
            $check->execute([$code]);
            $existingID = $check->fetchSingleColumn();
            if ($existingID !== false) {
                if ($sourceID > 0) {
                    $this->map->setMapping('coupon', $sourceID, (int) $existingID);
                }
                continue;
            }

            $coupon = CouponEditor::create([
                'code' => $code,
                'discountType' => ($this->schema->pickValue($row, ['discountType', 'type'], 'percent') === 'fixed') ? 'fixed' : 'percent',
                'discountValue' => (int) $this->schema->pickValue($row, ['discountValue', 'value', 'amount'], 0),
                'maxRedemptions' => (int) $this->schema->pickValue($row, ['maxRedemptions', 'maxUses'], 0),
                'redemptionCount' => (int) $this->schema->pickValue($row, ['redemptionCount', 'uses'], 0),
                'minOrderValue' => (int) $this->schema->pickValue($row, ['minOrderValue', 'minimum'], 0),
                'validFrom' => $this->schema->pickValue($row, ['validFrom', 'startDate'], null),
                'validTo' => $this->schema->pickValue($row, ['validTo', 'endDate'], null),
                'isDisabled' => (int) ($row['isDisabled'] ?? 0),
                'productIDs' => (string) $this->schema->pickValue($row, ['productIDs', 'products'], ''),
                'time' => (int) ($row['time'] ?? TIME_NOW),
            ]);
            if ($sourceID > 0) {
                $this->map->setMapping('coupon', $sourceID, $coupon->couponID);
            }
            $count++;
        }

        return $count;
    }

    private function importMemberships(): int
    {
        $count = 0;
        if (!$this->schema->tableExists('shop1_membership')) {
            return 0;
        }

        $memberships = WCF::getDB()->prepare('SELECT * FROM shop1_membership');
        $memberships->execute();
        while ($row = $memberships->fetch(\PDO::FETCH_ASSOC)) {
            $sourceID = (int) ($row['membershipID'] ?? 0);
            if ($sourceID > 0 && $this->map->hasMapping('membership', $sourceID)) {
                continue;
            }

            $title = (string) ($row['title'] ?? 'Mitgliedschaft');
            $check = WCF::getDB()->prepare('SELECT membershipID FROM wbbs1_membership WHERE title = ? LIMIT 1');
            $check->execute([$title]);
            $existingID = $check->fetchSingleColumn();
            if ($existingID !== false) {
                if ($sourceID > 0) {
                    $this->map->setMapping('membership', $sourceID, (int) $existingID);
                }
                continue;
            }

            $membership = MembershipEditor::create([
                'title' => $title,
                'description' => (string) ($row['description'] ?? ''),
                'groupID' => (int) ($row['groupID'] ?? 0),
                'durationDays' => (int) $this->schema->pickValue($row, ['durationDays', 'duration'], 30),
                'price' => (int) ($row['price'] ?? 0),
                'isDisabled' => (int) ($row['isDisabled'] ?? 0),
                'time' => (int) ($row['time'] ?? TIME_NOW),
            ]);
            if ($sourceID > 0) {
                $this->map->setMapping('membership', $sourceID, $membership->membershipID);
            }
            $count++;
        }

        return $count;
    }

    private function importLicenses(): int
    {
        $count = 0;
        if (!$this->schema->tableExists('shop1_license')) {
            return 0;
        }

        $licenses = WCF::getDB()->prepare('SELECT * FROM shop1_license');
        $licenses->execute();
        while ($row = $licenses->fetch(\PDO::FETCH_ASSOC)) {
            $key = (string) $this->schema->pickValue($row, ['licenseKey', 'license'], '');
            if ($key === '') {
                continue;
            }

            $check = WCF::getDB()->prepare('SELECT licenseID FROM wbbs1_license WHERE licenseKey = ?');
            $check->execute([$key]);
            if ($check->fetch()) {
                continue;
            }

            $sourceProductID = (int) ($row['productID'] ?? 0);
            $sourceOrderID = (int) ($row['orderID'] ?? 0);

            WCF::getDB()->prepare('
                INSERT INTO wbbs1_license
                    (userID, productID, packageIdentifier, licenseKey, serialNumber, orderID, isActive, validTo, time)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ')->execute([
                (int) ($row['userID'] ?? 0),
                $this->map->getTargetID('product', $sourceProductID) ?? $sourceProductID,
                (string) $this->schema->pickValue($row, ['packageIdentifier', 'packageName'], ''),
                $key,
                (string) $this->schema->pickValue($row, ['serialNumber', 'serial'], ''),
                $this->map->getTargetID('order', $sourceOrderID) ?? 0,
                (int) ($row['isActive'] ?? 1),
                $this->schema->pickValue($row, ['validTo', 'endDate'], null),
                (int) ($row['time'] ?? TIME_NOW),
            ]);
            $count++;
        }

        return $count;
    }

    private function findExistingProductID(string $title, string $packageIdentifier): ?int
    {
        if ($packageIdentifier !== '') {
            $statement = WCF::getDB()->prepare('
                SELECT productID FROM wbbs1_product WHERE packageIdentifier = ? LIMIT 1
            ');
            $statement->execute([$packageIdentifier]);
            $id = $statement->fetchSingleColumn();
            if ($id !== false) {
                return (int) $id;
            }
        }

        $statement = WCF::getDB()->prepare('SELECT productID FROM wbbs1_product WHERE title = ? LIMIT 1');
        $statement->execute([$title]);
        $id = $statement->fetchSingleColumn();

        return $id !== false ? (int) $id : null;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function resolveMappedCategoryID(array $row): int
    {
        $sourceCategoryID = (int) $this->schema->pickValue($row, ['categoryID', 'category_id'], 0);
        if ($sourceCategoryID <= 0) {
            return 0;
        }

        return $this->map->getTargetID('category', $sourceCategoryID) ?? 0;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapProductType(array $row): string
    {
        $raw = \strtolower((string) $this->schema->pickValue($row, [
            'productType',
            'type',
            'productTypeID',
        ], 'download'));

        return match (true) {
            \str_contains($raw, 'member') => 'membership',
            \str_contains($raw, 'free') => 'free',
            default => 'download',
        };
    }
}
