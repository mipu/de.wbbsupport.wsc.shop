<?php

namespace wcf\acp\form;

use wcf\data\membership\Membership;
use wcf\system\exception\IllegalLinkException;

class MembershipEditForm extends MembershipAddForm
{
    public $formAction = 'update';

    public $templateName = 'wbbShopMembershipAdd';

    #[\Override]
    public function readParameters()
    {
        parent::readParameters();

        if (isset($_REQUEST['id'])) {
            $this->formObject = new Membership(\intval($_REQUEST['id']));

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
