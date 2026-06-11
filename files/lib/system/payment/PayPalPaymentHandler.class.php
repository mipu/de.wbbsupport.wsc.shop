<?php

namespace wcf\system\payment;

use wcf\data\order\OrderEditor;
use wcf\system\checkout\CheckoutManager;
use wcf\system\ShopOption;
use wcf\system\exception\NamedUserException;
use wcf\system\WCF;

/**
 * PayPal-Zahlungsabwicklung (REST API v2).
 */
final class PayPalPaymentHandler
{
    public function createPayment(int $orderID, string $returnUrl, string $cancelUrl): string
    {
        $order = OrderEditor::createFromID($orderID);
        if ($order->paymentMethod !== 'paypal') {
            throw new NamedUserException('Invalid payment method.');
        }

        $clientID = ShopOption::get('wbb_shop_paypal_client_id');
        $clientSecret = ShopOption::get('wbb_shop_paypal_client_secret');
        $sandbox = (bool) ShopOption::get('wbb_shop_paypal_sandbox');

        if ($clientID === '' || $clientSecret === '') {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.payment.paypal.notConfigured'));
        }

        $baseUrl = $sandbox ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';
        $accessToken = $this->getAccessToken($baseUrl, $clientID, $clientSecret);

        $payload = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'reference_id' => $order->orderNumber,
                'amount' => [
                    'currency_code' => 'EUR',
                    'value' => \number_format($order->total / 100, 2, '.', ''),
                ],
            ]],
            'application_context' => [
                'return_url' => $returnUrl,
                'cancel_url' => $cancelUrl,
                'brand_name' => ShopOption::get('wbb_shop_shop_name') ?: 'WBB Support Shop',
                'user_action' => 'PAY_NOW',
            ],
        ];

        $response = $this->request('POST', $baseUrl . '/v2/checkout/orders', $accessToken, $payload);
        if (empty($response['id'])) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.payment.paypal.error'));
        }

        $order->update(['paymentReference' => $response['id']]);

        foreach ($response['links'] ?? [] as $link) {
            if ($link['rel'] === 'approve') {
                return $link['href'];
            }
        }

        throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.payment.paypal.error'));
    }

    public function capturePayment(int $orderID, string $paypalOrderID): void
    {
        $order = OrderEditor::createFromID($orderID);
        $clientID = ShopOption::get('wbb_shop_paypal_client_id');
        $clientSecret = ShopOption::get('wbb_shop_paypal_client_secret');
        $sandbox = (bool) ShopOption::get('wbb_shop_paypal_sandbox');
        $baseUrl = $sandbox ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';

        $accessToken = $this->getAccessToken($baseUrl, $clientID, $clientSecret);
        $response = $this->request('POST', $baseUrl . '/v2/checkout/orders/' . $paypalOrderID . '/capture', $accessToken);

        if (($response['status'] ?? '') !== 'COMPLETED') {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.payment.paypal.captureFailed'));
        }

        (new CheckoutManager())->fulfillOrder($orderID);
    }

    private function getAccessToken(string $baseUrl, string $clientID, string $clientSecret): string
    {
        $ch = \curl_init($baseUrl . '/v1/oauth2/token');
        \curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_USERPWD => $clientID . ':' . $clientSecret,
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $result = \curl_exec($ch);
        \curl_close($ch);

        $data = \json_decode($result ?: '', true);
        if (empty($data['access_token'])) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.payment.paypal.authFailed'));
        }

        return $data['access_token'];
    }

    private function request(string $method, string $url, string $accessToken, ?array $payload = null): array
    {
        $ch = \curl_init($url);
        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
        ];
        \curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        if ($payload !== null) {
            \curl_setopt($ch, CURLOPT_POSTFIELDS, \json_encode($payload, JSON_THROW_ON_ERROR));
        }
        $result = \curl_exec($ch);
        \curl_close($ch);

        return \json_decode($result ?: '{}', true) ?: [];
    }
}
