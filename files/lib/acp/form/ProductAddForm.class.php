<?php

namespace wcf\acp\form;

class ProductAddForm extends AbstractProductForm
{
    public $templateName = 'wbbShopProductAdd';

    public $formAction = 'create';

    public $objectEditLinkController = ProductEditForm::class;

    #[\Override]
    public function save()
    {
        $this->additionalFields = \array_merge($this->additionalFields, [
            'currencyID' => 1,
            'time' => TIME_NOW,
            'updateTime' => TIME_NOW,
        ]);

        parent::save();
    }
}
