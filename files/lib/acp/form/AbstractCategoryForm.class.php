<?php

namespace wcf\acp\form;

use wcf\data\product\category\ProductCategoryAction;
use wcf\form\AbstractFormBuilderForm;
use wcf\system\form\builder\container\FormContainer;
use wcf\system\form\builder\field\BooleanFormField;
use wcf\system\form\builder\field\IntegerFormField;
use wcf\system\form\builder\field\TextFormField;
use wcf\system\form\builder\field\MultilineTextFormField;

abstract class AbstractCategoryForm extends AbstractFormBuilderForm
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.category.list';

    public $neededPermissions = ['admin.shop.canManageProducts'];

    public $objectActionClass = ProductCategoryAction::class;

    #[\Override]
    protected function createForm()
    {
        parent::createForm();

        $this->form->appendChild(
            FormContainer::create('data')
                ->label('wcf.global.form.data')
                ->appendChildren([
                    TextFormField::create('title')
                        ->label('wbb.shop.category.title')
                        ->required()
                        ->maximumLength(255)
                        ->autoFocus(),
                    MultilineTextFormField::create('description')
                        ->label('wbb.shop.category.description'),
                    IntegerFormField::create('showOrder')
                        ->label('wbb.shop.category.showOrder')
                        ->minimum(0)
                        ->value(0),
                    BooleanFormField::create('isDisabled')
                        ->label('wbb.shop.category.isDisabled'),
                ])
        );
    }
}
