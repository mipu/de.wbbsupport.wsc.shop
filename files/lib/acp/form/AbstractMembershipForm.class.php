<?php

namespace wcf\acp\form;

use wcf\data\membership\MembershipAction;
use wcf\data\user\group\UserGroupList;
use wcf\form\AbstractFormBuilderForm;
use wcf\system\form\builder\container\FormContainer;
use wcf\system\form\builder\field\BooleanFormField;
use wcf\system\form\builder\field\IntegerFormField;
use wcf\system\form\builder\field\SingleSelectionFormField;
use wcf\system\form\builder\field\TextFormField;
use wcf\system\form\builder\field\MultilineTextFormField;

abstract class AbstractMembershipForm extends AbstractFormBuilderForm
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.membership.list';

    public $neededPermissions = ['admin.shop.canManageMemberships'];

    public $objectActionClass = MembershipAction::class;

    #[\Override]
    protected function createForm()
    {
        parent::createForm();

        $this->form->appendChild(
            FormContainer::create('data')
                ->label('wcf.global.form.data')
                ->appendChildren([
                    TextFormField::create('title')
                        ->label('wbb.shop.membership.title')
                        ->required()
                        ->maximumLength(255)
                        ->autoFocus(),
                    MultilineTextFormField::create('description')
                        ->label('wbb.shop.membership.description'),
                    SingleSelectionFormField::create('groupID')
                        ->label('wbb.shop.membership.groupID')
                        ->description('wbb.shop.membership.groupID.description')
                        ->options($this->getUserGroupOptions())
                        ->required(),
                    IntegerFormField::create('durationDays')
                        ->label('wbb.shop.membership.durationDays')
                        ->description('wbb.shop.membership.durationDays.description')
                        ->minimum(1)
                        ->required()
                        ->value(30),
                    IntegerFormField::create('price')
                        ->label('wbb.shop.membership.price')
                        ->description('wbb.shop.membership.price.description')
                        ->minimum(0)
                        ->value(0),
                    BooleanFormField::create('isDisabled')
                        ->label('wbb.shop.membership.isDisabled'),
                ])
        );
    }

    /**
     * @return array<int, string>
     */
    protected function getUserGroupOptions(): array
    {
        $options = [];
        $userGroupList = new UserGroupList();
        $userGroupList->readObjects();

        foreach ($userGroupList as $group) {
            $options[$group->groupID] = $group->groupName;
        }

        return $options;
    }
}
