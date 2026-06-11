<?php

namespace wcf\acp\form;

class CategoryAddForm extends AbstractCategoryForm
{
    public $templateName = 'wbbShopCategoryAdd';

    public $formAction = 'create';

    public $objectEditLinkController = CategoryEditForm::class;

    #[\Override]
    public function save()
    {
        $this->additionalFields['time'] = TIME_NOW;

        parent::save();
    }
}
