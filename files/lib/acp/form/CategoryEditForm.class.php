<?php

namespace wcf\acp\form;

use wcf\data\product\category\ProductCategory;
use wcf\system\exception\IllegalLinkException;

class CategoryEditForm extends CategoryAddForm
{
    public $formAction = 'update';

    public $templateName = 'wbbShopCategoryAdd';

    #[\Override]
    public function readParameters()
    {
        parent::readParameters();

        if (isset($_REQUEST['id'])) {
            $this->formObject = new ProductCategory(\intval($_REQUEST['id']));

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
