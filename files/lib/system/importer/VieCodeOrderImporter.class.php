<?php

namespace wcf\system\importer;

use wcf\system\WCF;

/**
 * Importiert Bestellungen, Positionen, Rechnungen und Kunden-Mitgliedschaften aus VieCode Shop.
 */
final class VieCodeOrderImporter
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

    /**
     * @return array{orders: int, orderItems: int, invoices: int, userMemberships: int, skipped: int}
     */
    public function import(bool $importInvoices = true, bool $importUserMemberships = true): array
    {
        $stats = [
            'orders' => 0,
            'orderItems' => 0,
            'invoices' => 0,
            'userMemberships' => 0,
            'skipped' => 0,
        ];

        if ($this->schema->tableExists('shop1_order')) {
            $orders = WCF::getDB()->prepare('SELECT * FROM shop1_order ORDER BY orderID ASC');
            $orders->execute();

            while ($row = $orders->fetch(\PDO::FETCH_ASSOC)) {
                $sourceOrderID = (int) ($row['orderID'] ?? 0);
                if ($sourceOrderID <= 0) {
                    continue;
                }

                if ($this->map->hasMapping('order', $sourceOrderID)) {
                    $stats['skipped']++;
                    continue;
                }

                $targetOrderID = $this->importOrder($row);
                if ($targetOrderID === null) {
                    continue;
                }

                $this->map->setMapping('order', $sourceOrderID, $targetOrderID);
                $stats['orders']++;
                $stats['orderItems'] += $this->importOrderItems($sourceOrderID, $targetOrderID);
            }
        }

        if ($importInvoices) {
            $stats['invoices'] = $this->importInvoices();
        }

        if ($importUserMemberships) {
            $stats['userMemberships'] = $this->importUserMemberships();
        }

        $this->remapLicenseOrderReferences();

        return $stats;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function importOrder(array $row): ?int
    {
        $sourceOrderID = (int) ($row['orderID'] ?? 0);
        $orderNumber = (string) $this->schema->pickValue($row, [
            'identifier',
            'orderNumber',
            'orderCode',
            'orderNo',
            'code',
        ], 'VIE-' . $sourceOrderID);

        $existing = WCF::getDB()->prepare('SELECT orderID FROM wbbs1_order WHERE orderNumber = ? LIMIT 1');
        $existing->execute([$orderNumber]);
        $existingID = $existing->fetchSingleColumn();
        if ($existingID !== false) {
            $this->map->setMapping('order', $sourceOrderID, (int) $existingID);

            return (int) $existingID;
        }

        $userID = (int) $this->schema->pickValue($row, ['userID', 'customerID'], 0);
        $total = (int) $this->schema->pickValue($row, ['total', 'sum', 'price', 'orderTotal', 'amount'], 0);
        $discount = (int) $this->schema->pickValue($row, ['discount', 'discountSum', 'discountTotal'], 0);
        $sourceCouponID = (int) $this->schema->pickValue($row, ['couponID', 'voucherID'], 0);
        $couponID = $this->map->getTargetID('coupon', $sourceCouponID) ?? 0;

        $time = (int) $this->schema->pickValue($row, ['time', 'orderTime', 'orderDate', 'created'], TIME_NOW);
        $paidTime = (int) $this->schema->pickValue($row, ['paidTime', 'paymentTime', 'paidDate', 'paymentDate'], 0);

        WCF::getDB()->prepare('
            INSERT INTO wbbs1_order
                (orderNumber, userID, total, discount, couponID, paymentMethod, status, paymentReference, billingAddress, time, paidTime)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ')->execute([
            $orderNumber,
            $userID,
            $total,
            $discount,
            $couponID,
            $this->mapPaymentMethod($row),
            $this->mapOrderStatus($row),
            (string) $this->schema->pickValue($row, ['paymentReference', 'transactionID', 'paymentID', 'reference'], ''),
            $this->buildBillingAddress($row),
            $time,
            $paidTime,
        ]);

        return (int) WCF::getDB()->getInsertID();
    }

    private function importOrderItems(int $sourceOrderID, int $targetOrderID): int
    {
        $itemTable = $this->schema->resolveOrderItemTable();
        if ($itemTable === null) {
            return 0;
        }

        $orderColumn = $this->schema->pickColumn($itemTable, ['orderID', 'order_id']) ?? 'orderID';
        $statement = WCF::getDB()->prepare('SELECT * FROM ' . $itemTable . ' WHERE ' . $orderColumn . ' = ?');
        $statement->execute([$sourceOrderID]);

        $count = 0;
        while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
            $sourceProductID = (int) $this->schema->pickValue($row, ['productID', 'product_id'], 0);
            $targetProductID = $this->map->getTargetID('product', $sourceProductID) ?? $sourceProductID;

            $title = (string) $this->schema->pickValue($row, [
                'title',
                'productTitle',
                'name',
                'label',
            ], '');

            if ($title === '' && $sourceProductID > 0) {
                $title = $this->resolveProductTitle($sourceProductID);
            }
            if ($title === '') {
                $title = 'Importierte Position';
            }

            $price = (int) $this->schema->pickValue($row, [
                'price',
                'unitPrice',
                'productPrice',
                'amount',
            ], 0);
            $quantity = (int) $this->schema->pickValue($row, ['quantity', 'amount', 'count', 'qty'], 1);
            if ($quantity <= 0) {
                $quantity = 1;
            }

            WCF::getDB()->prepare('
                INSERT INTO wbbs1_order_item (orderID, productID, title, price, quantity)
                VALUES (?, ?, ?, ?, ?)
            ')->execute([$targetOrderID, $targetProductID, $title, $price, $quantity]);
            $count++;
        }

        return $count;
    }

    private function importInvoices(): int
    {
        $invoiceTable = $this->schema->resolveInvoiceTable();
        if ($invoiceTable === null) {
            return 0;
        }

        $invoiceIDColumn = $this->schema->pickColumn($invoiceTable, ['invoiceID', 'invoice_id']) ?? 'invoiceID';
        $statement = WCF::getDB()->prepare('SELECT * FROM ' . $invoiceTable . ' ORDER BY ' . $invoiceIDColumn . ' ASC');
        $statement->execute();

        $count = 0;
        while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
            $sourceInvoiceID = (int) $this->schema->pickValue($row, ['invoiceID', 'invoice_id'], 0);
            if ($sourceInvoiceID > 0 && $this->map->hasMapping('invoice', $sourceInvoiceID)) {
                continue;
            }

            $sourceOrderID = (int) $this->schema->pickValue($row, ['orderID', 'order_id'], 0);
            $targetOrderID = $this->map->getTargetID('order', $sourceOrderID);
            if ($targetOrderID === null) {
                continue;
            }

            $invoiceNumber = (string) $this->schema->pickValue($row, [
                'invoiceNumber',
                'identifier',
                'invoiceCode',
                'number',
            ], 'INV-VIE-' . $sourceInvoiceID);

            $check = WCF::getDB()->prepare('SELECT invoiceID FROM wbbs1_invoice WHERE invoiceNumber = ? LIMIT 1');
            $check->execute([$invoiceNumber]);
            if ($check->fetch()) {
                continue;
            }

            $userID = (int) $this->schema->pickValue($row, ['userID', 'customerID'], 0);
            $total = (int) $this->schema->pickValue($row, ['total', 'sum', 'price', 'amount'], 0);
            $taxRate = (int) $this->schema->pickValue($row, ['taxRate', 'tax_rate'], 0);
            $taxAmount = (int) $this->schema->pickValue($row, ['taxAmount', 'tax_amount', 'tax'], 0);
            $time = (int) $this->schema->pickValue($row, ['time', 'invoiceDate', 'created'], TIME_NOW);

            $lineItems = $this->schema->pickValue($row, ['lineItems', 'items', 'positions']);
            if (!\is_string($lineItems) || $lineItems === '') {
                $lineItems = $this->buildInvoiceLineItems($targetOrderID);
            }

            WCF::getDB()->prepare('
                INSERT INTO wbbs1_invoice
                    (orderID, invoiceNumber, userID, total, taxRate, taxAmount, billingAddress, lineItems, status, time)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ')->execute([
                $targetOrderID,
                $invoiceNumber,
                $userID,
                $total,
                $taxRate,
                $taxAmount,
                (string) $this->schema->pickValue($row, ['billingAddress', 'address'], ''),
                $lineItems,
                $this->mapInvoiceStatus($row),
                $time,
            ]);

            $targetInvoiceID = (int) WCF::getDB()->getInsertID();
            if ($sourceInvoiceID > 0) {
                $this->map->setMapping('invoice', $sourceInvoiceID, $targetInvoiceID);
            }
            $count++;
        }

        return $count;
    }

    public function importInvoicesOnly(): int
    {
        return $this->importInvoices();
    }

    public function importUserMembershipsOnly(): int
    {
        return $this->importUserMemberships();
    }

    public function remapLicenseReferences(): void
    {
        $this->remapLicenseOrderReferences();
    }

    private function importUserMemberships(): int
    {
        if (!$this->schema->tableExists('shop1_user_membership')) {
            return 0;
        }

        $statement = WCF::getDB()->prepare('SELECT * FROM shop1_user_membership');
        $statement->execute();

        $count = 0;
        while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
            $sourceID = (int) $this->schema->pickValue($row, ['userMembershipID', 'membershipUserID'], 0);
            if ($sourceID > 0 && $this->map->hasMapping('userMembership', $sourceID)) {
                continue;
            }

            $userID = (int) $this->schema->pickValue($row, ['userID'], 0);
            $sourceMembershipID = (int) $this->schema->pickValue($row, ['membershipID'], 0);
            $membershipID = $this->map->getTargetID('membership', $sourceMembershipID) ?? $sourceMembershipID;
            $sourceOrderID = (int) $this->schema->pickValue($row, ['orderID'], 0);
            $orderID = $this->map->getTargetID('order', $sourceOrderID) ?? 0;

            $check = WCF::getDB()->prepare('
                SELECT userMembershipID FROM wbbs1_user_membership
                WHERE userID = ? AND membershipID = ? AND validFrom = ?
                LIMIT 1
            ');
            $validFrom = (int) $this->schema->pickValue($row, ['validFrom', 'startDate'], TIME_NOW);
            $check->execute([$userID, $membershipID, $validFrom]);
            if ($check->fetch()) {
                continue;
            }

            WCF::getDB()->prepare('
                INSERT INTO wbbs1_user_membership
                    (userID, membershipID, groupID, validFrom, validTo, isActive, orderID, time)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ')->execute([
                $userID,
                $membershipID,
                (int) $this->schema->pickValue($row, ['groupID'], 0),
                $validFrom,
                $this->schema->pickValue($row, ['validTo', 'endDate'], null),
                (int) $this->schema->pickValue($row, ['isActive'], 1),
                $orderID,
                (int) $this->schema->pickValue($row, ['time'], TIME_NOW),
            ]);

            $targetID = (int) WCF::getDB()->getInsertID();
            if ($sourceID > 0) {
                $this->map->setMapping('userMembership', $sourceID, $targetID);
            }
            $count++;
        }

        return $count;
    }

    private function remapLicenseOrderReferences(): void
    {
        if (!$this->schema->tableExists('shop1_license')) {
            return;
        }

        $licenses = WCF::getDB()->prepare('
            SELECT licenseID, orderID, productID, licenseKey, license FROM shop1_license
        ');
        $licenses->execute();

        while ($row = $licenses->fetch(\PDO::FETCH_ASSOC)) {
            $licenseKey = (string) ($row['licenseKey'] ?? $row['license'] ?? '');
            if ($licenseKey === '') {
                continue;
            }

            $targetOrderID = $this->map->getTargetID('order', (int) ($row['orderID'] ?? 0));
            $targetProductID = $this->map->getTargetID('product', (int) ($row['productID'] ?? 0));

            if ($targetOrderID === null && $targetProductID === null) {
                continue;
            }

            $update = [];
            $params = [];
            if ($targetOrderID !== null) {
                $update[] = 'orderID = ?';
                $params[] = $targetOrderID;
            }
            if ($targetProductID !== null) {
                $update[] = 'productID = ?';
                $params[] = $targetProductID;
            }
            $params[] = $licenseKey;

            WCF::getDB()->prepare('
                UPDATE wbbs1_license SET ' . \implode(', ', $update) . ' WHERE licenseKey = ?
            ')->execute($params);
        }
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapOrderStatus(array $row): string
    {
        $raw = $this->schema->pickValue($row, ['status', 'orderStatus', 'state', 'statusID'], 'pending');
        $status = \strtolower((string) $raw);

        return match (true) {
            \in_array($status, ['paid', 'completed', 'complete', 'success', 'delivered', '2', '3'], true) => 'paid',
            \in_array($status, ['awaiting_payment', 'awaiting', 'unpaid', 'open', 'pending_payment'], true) => 'awaiting_payment',
            \in_array($status, ['cancelled', 'canceled', 'rejected', '4', '5'], true) => 'cancelled',
            \in_array($status, ['refunded', 'refund', '6'], true) => 'refunded',
            \in_array($status, ['free', '0'], true) => 'paid',
            default => 'pending',
        };
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapPaymentMethod(array $row): string
    {
        $raw = $this->schema->pickValue($row, [
            'paymentMethod',
            'paymentMethodName',
            'paymentType',
            'paymentMethodID',
        ], 'banktransfer');
        $method = \strtolower((string) $raw);

        return match (true) {
            \str_contains($method, 'paypal') => 'paypal',
            \in_array($method, ['free', 'none', '0'], true) => 'free',
            default => 'banktransfer',
        };
    }

    /**
     * @param array<string, mixed> $row
     */
    private function mapInvoiceStatus(array $row): string
    {
        $raw = \strtolower((string) $this->schema->pickValue($row, ['status', 'invoiceStatus'], 'issued'));

        return match (true) {
            \in_array($raw, ['paid', 'completed'], true) => 'paid',
            \in_array($raw, ['cancelled', 'canceled'], true) => 'cancelled',
            \in_array($raw, ['draft'], true) => 'draft',
            default => 'issued',
        };
    }

    /**
     * @param array<string, mixed> $row
     */
    private function buildBillingAddress(array $row): string
    {
        $direct = $this->schema->pickValue($row, ['billingAddress', 'invoiceAddress', 'address']);
        if (\is_string($direct) && $direct !== '') {
            return $direct;
        }

        $parts = [];
        foreach ([
            'firstname' => ['firstname', 'firstName', 'billingFirstName'],
            'lastname' => ['lastname', 'lastName', 'billingLastName'],
            'company' => ['company', 'billingCompany'],
            'street' => ['street', 'billingStreet', 'address'],
            'zipcode' => ['zipcode', 'zipCode', 'billingZipCode', 'postalCode'],
            'city' => ['city', 'billingCity'],
            'country' => ['country', 'billingCountry', 'countryCode'],
            'email' => ['email', 'billingEmail'],
        ] as $key => $candidates) {
            $value = $this->schema->pickValue($row, $candidates);
            if ($value !== null && $value !== '') {
                $parts[$key] = $value;
            }
        }

        if ($parts === []) {
            return '';
        }

        return \json_encode($parts, JSON_THROW_ON_ERROR);
    }

    private function buildInvoiceLineItems(int $orderID): string
    {
        $statement = WCF::getDB()->prepare('SELECT * FROM wbbs1_order_item WHERE orderID = ?');
        $statement->execute([$orderID]);

        return \json_encode($statement->fetchAll(\PDO::FETCH_ASSOC), JSON_THROW_ON_ERROR);
    }

    private function resolveProductTitle(int $sourceProductID): string
    {
        if (!$this->schema->tableExists('shop1_product')) {
            return '';
        }

        $statement = WCF::getDB()->prepare('SELECT title FROM shop1_product WHERE productID = ?');
        $statement->execute([$sourceProductID]);
        $title = $statement->fetchSingleColumn();

        return $title !== false ? (string) $title : '';
    }
}
