<?php

namespace wcf\page;

use Laminas\Diactoros\Response\RedirectResponse;
use Psr\Http\Message\ResponseInterface;
use wcf\data\coupon\Coupon;
use wcf\data\order\Order;
use wcf\system\cart\CartManager;
use wcf\system\checkout\CheckoutManager;
use wcf\system\ShopOption;
use wcf\system\payment\BankTransferPaymentHandler;
use wcf\system\payment\PayPalPaymentHandler;
use wcf\page\AbstractPage;
use wcf\system\exception\IllegalLinkException;
use wcf\system\exception\NamedUserException;
use wcf\system\request\LinkHandler;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class CheckoutPage extends AbstractPage
{
    public $neededPermissions = ['user.shop.canPurchase'];

    public $templateName = 'checkout';

    public $action = '';

    public $orderID = 0;

    /** @var Order|null */
    public $order;

    public $successMessage = '';

    public function readParameters()
    {
        parent::readParameters();

        if (!WCF::getUser()->userID) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.checkout.loginRequired'));
        }

        if (isset($_REQUEST['action'])) {
            $this->action = $_REQUEST['action'];
        }
        if (isset($_REQUEST['orderID'])) {
            $this->orderID = \intval($_REQUEST['orderID']);
        }
    }

    public function readData()
    {
        parent::readData();

        if ($this->action === 'process' && ShopCsrfUtil::isValidPostRequest()) {
            $redirect = $this->processCheckout();
            if ($redirect !== null) {
                return $redirect;
            }
        } elseif ($this->action === 'paypalReturn' && $this->orderID > 0) {
            $this->handlePayPalReturn();
        } elseif ($this->orderID > 0) {
            $this->order = new Order($this->orderID);
            if (!$this->order->orderID || $this->order->userID !== WCF::getUser()->userID) {
                throw new IllegalLinkException();
            }
        }
    }

    private function processCheckout(): ?ResponseInterface
    {
        $cartManager = new CartManager();
        $items = $cartManager->getItems(WCF::getUser()->userID);
        if ($items === []) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.checkout.error.emptyCart'));
        }

        $cartTotal = $cartManager->getTotal(WCF::getUser()->userID);
        $paymentMethod = $_POST['paymentMethod'] ?? ($cartTotal === 0 ? 'free' : 'banktransfer');
        if (!\in_array($paymentMethod, ['paypal', 'banktransfer', 'free'], true)) {
            $paymentMethod = $cartTotal === 0 ? 'free' : 'banktransfer';
        }
        if ($cartTotal === 0) {
            $paymentMethod = 'free';
        }

        $coupon = null;
        $couponCode = \trim($_POST['couponCode'] ?? '');
        if ($couponCode !== '') {
            $statement = WCF::getDB()->prepare('SELECT * FROM wbbs1_coupon WHERE code = ?');
            $statement->execute([$couponCode]);
            $row = $statement->fetch(\PDO::FETCH_ASSOC);
            if ($row) {
                $coupon = new Coupon(null, $row);
                if (!$coupon->isValid($cartManager->getTotal(WCF::getUser()->userID))) {
                    throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.coupon.invalid'));
                }
            }
        }

        $checkoutManager = new CheckoutManager();
        $orderID = $checkoutManager->createOrder(WCF::getUser()->userID, $items, $paymentMethod, $coupon);
        $cartManager->clear(WCF::getUser()->userID);

        $this->order = new Order($orderID);

        if ($paymentMethod === 'paypal' && $this->order->total > 0) {
            $returnUrl = LinkHandler::getInstance()->getLink('Checkout', [
                'action' => 'paypalReturn',
                'orderID' => $orderID,
            ]);
            $cancelUrl = LinkHandler::getInstance()->getLink('Checkout', ['orderID' => $orderID]);
            $approvalUrl = (new PayPalPaymentHandler())->createPayment($orderID, $returnUrl, $cancelUrl);

            return new RedirectResponse($approvalUrl);
        }

        $this->successMessage = WCF::getLanguage()->get('wbb.shop.checkout.success');

        return null;
    }

    private function handlePayPalReturn(): void
    {
        $this->order = new Order($this->orderID);
        if (!$this->order->orderID || $this->order->userID !== WCF::getUser()->userID) {
            throw new IllegalLinkException();
        }

        $paypalOrderID = $_GET['token'] ?? $this->order->paymentReference;
        (new PayPalPaymentHandler())->capturePayment($this->orderID, $paypalOrderID);
        $this->order = new Order($this->orderID);
        $this->successMessage = WCF::getLanguage()->get('wbb.shop.checkout.paid');
    }

    public function assignVariables()
    {
        parent::assignVariables();

        $cartManager = new CartManager();
        $bankHandler = new BankTransferPaymentHandler();

        $cartItems = $cartManager->getItems(WCF::getUser()->userID);
        $cartTotal = $cartManager->getTotal(WCF::getUser()->userID);

        WCF::getTPL()->assign([
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'isFreeCheckout' => $cartTotal === 0 && $cartItems !== [],
            'order' => $this->order,
            'bankDetails' => $bankHandler->getBankDetails(),
            'paypalEnabled' => ShopOption::get('wbb_shop_paypal_client_id') !== '',
            'successMessage' => $this->successMessage,
        ]);
    }
}
