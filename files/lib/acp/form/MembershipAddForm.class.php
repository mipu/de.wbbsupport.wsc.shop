<?php

namespace wcf\acp\form;

class MembershipAddForm extends AbstractMembershipForm
{
    public $templateName = 'wbbShopMembershipAdd';

    public $formAction = 'create';

    public $objectEditLinkController = MembershipEditForm::class;

    #[\Override]
    public function save()
    {
        $this->additionalFields['time'] = TIME_NOW;

        parent::save();
    }
}
