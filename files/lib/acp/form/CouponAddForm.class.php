<?php

namespace wcf\acp\form;

class CouponAddForm extends AbstractCouponForm
{
    public $templateName = 'wbbShopCouponAdd';

    public $formAction = 'create';

    public $objectEditLinkController = CouponEditForm::class;

    #[\Override]
    public function save()
    {
        $this->additionalFields['redemptionCount'] = 0;
        $this->additionalFields['time'] = TIME_NOW;

        parent::save();
    }
}
