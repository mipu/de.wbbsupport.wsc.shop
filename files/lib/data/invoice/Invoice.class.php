<?php



namespace wcf\data\invoice;



use wcf\data\DatabaseObject;

use wcf\system\WCF;



/**

 * @property-read int $invoiceID

 * @property-read int $orderID

 * @property-read string $invoiceNumber

 * @property-read int $userID

 * @property-read int $total

 * @property-read int $taxRate

 * @property-read int $taxAmount

 * @property-read string $billingAddress

 * @property-read string $lineItems

 * @property-read string $status

 * @property-read int $time

 */

class Invoice extends DatabaseObject

{

    protected static $databaseTableName = 'wbbs1_invoice';



    public function getFormattedTotal(): string
    {
        return \number_format($this->total / 100, 2, ',', '.') . ' €';
    }

    public function getFormattedTaxAmount(): string
    {
        return \number_format($this->taxAmount / 100, 2, ',', '.') . ' €';
    }



    public static function formatMoney(int $amountInCents): string

    {

        return \number_format($amountInCents / 100, 2, ',', '.') . ' EUR';

    }



    /**

     * @return list<array<string, mixed>>

     */

    public function getLineItemsArray(): array

    {

        if ($this->lineItems === '') {

            return [];

        }



        try {

            $items = \json_decode($this->lineItems, true, 512, JSON_THROW_ON_ERROR);

        } catch (\JsonException) {

            return [];

        }



        return \is_array($items) ? $items : [];

    }



    /**

     * @return list<string>

     */

    public function getBillingAddressLines(): array

    {

        if ($this->billingAddress === '') {

            return [WCF::getLanguage()->get('wbb.shop.invoice.noBillingAddress')];

        }



        try {

            $data = \json_decode($this->billingAddress, true, 512, JSON_THROW_ON_ERROR);

            if (\is_array($data)) {

                $lines = [];

                foreach (['company', 'name', 'username', 'street', 'zip', 'city', 'country', 'email'] as $key) {

                    if (!empty($data[$key])) {

                        $lines[] = (string) $data[$key];

                    }

                }

                if ($lines !== []) {

                    return $lines;

                }

            }

        } catch (\JsonException) {

            // Plain text fallback

        }



        return \preg_split('/\r\n|\r|\n/', $this->billingAddress) ?: [$this->billingAddress];

    }

}

