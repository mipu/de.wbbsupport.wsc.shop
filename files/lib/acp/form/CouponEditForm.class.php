<?php

namespace wcf\acp\form;

use wcf\data\coupon\Coupon;
use wcf\system\exception\IllegalLinkException;

class CouponEditForm extends CouponAddForm
{
    public $formAction = 'update';

    public $templateName = 'wbbShopCouponAdd';

    #[\Override]
    public function readParameters()
    {
        parent::readParameters();

        if (isset($_REQUEST['id'])) {
            $this->formObject = new Coupon(\intval($_REQUEST['id']));

            if (!$this->formObject->getObjectID()) {
                throw new IllegalLinkException();
            }
        }
    }

    #[\Override]
    public function save()
    {
        $this->additionalFields = [];

        parent::save();
    }
}
