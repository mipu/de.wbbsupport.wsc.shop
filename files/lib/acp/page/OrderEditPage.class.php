<?php

namespace wcf\acp\page;

use Laminas\Diactoros\Response\RedirectResponse;
use wcf\acp\page\OrderListPage;
use wcf\data\order\OrderEditor;
use wcf\system\order\OrderManager;
use wcf\system\payment\BankTransferPaymentHandler;
use wcf\page\AbstractPage;
use wcf\system\exception\NamedUserException;
use wcf\system\request\LinkHandler;
use wcf\system\ShopCsrfUtil;
use wcf\system\WCF;

class OrderEditPage extends AbstractPage
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.order.list';

    public $templateName = 'orderEdit';

    public $neededPermissions = ['admin.shop.canManageOrders'];

    public $orderID = 0;

    public $successMessage = '';

    public function readParameters()
    {
        parent::readParameters();
        $this->orderID = \intval($_REQUEST['id'] ?? 0);
    }

    public function readData()
    {
        parent::readData();

        if (!ShopCsrfUtil::isValidPostRequest()) {
            return;
        }

        if (isset($_POST['deleteOrder']) && $this->orderID > 0) {
            (new OrderManager())->deleteOrder(
                $this->orderID,
                !empty($_POST['deleteRelatedData']),
            );

            return new RedirectResponse(
                LinkHandler::getInstance()->getControllerLink(OrderListPage::class),
            );
        }

        if (isset($_POST['markPaid']) && $this->orderID > 0) {
            (new BankTransferPaymentHandler())->markAsPaid($this->orderID, $_POST['paymentReference'] ?? null);
            $this->successMessage = WCF::getLanguage()->get('wbb.shop.order.markedPaid');
        }
    }

    public function assignVariables()
    {
        parent::assignVariables();

        if ($this->orderID <= 0) {
            throw new NamedUserException(WCF::getLanguage()->get('wbb.shop.error.invalidOrder'));
        }

        $order = OrderEditor::createFromID($this->orderID);
        $items = WCF::getDB()->prepare('SELECT * FROM wbbs1_order_item WHERE orderID = ?');
        $items->execute([$this->orderID]);

        $orderItems = $items->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($orderItems as &$orderItem) {
            $orderItem['formattedPrice'] = \number_format((int) $orderItem['price'] / 100, 2, ',', '.') . ' €';
        }
        unset($orderItem);

        $invoiceStatement = WCF::getDB()->prepare('SELECT * FROM wbbs1_invoice WHERE orderID = ? ORDER BY invoiceID ASC');
        $invoiceStatement->execute([$this->orderID]);
        $invoices = $invoiceStatement->fetchAll(\PDO::FETCH_ASSOC);

        WCF::getTPL()->assign([
            'order' => $order,
            'orderItems' => $orderItems,
            'invoices' => $invoices,
            'successMessage' => $this->successMessage,
        ]);
    }
}
