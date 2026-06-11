<?php

namespace wcf\acp\form;

use wcf\data\coupon\Coupon;
use wcf\data\coupon\CouponAction;
use wcf\form\AbstractFormBuilderForm;
use wcf\system\form\builder\container\FormContainer;
use wcf\system\form\builder\field\BooleanFormField;
use wcf\system\form\builder\field\IntegerFormField;
use wcf\system\form\builder\field\SingleSelectionFormField;
use wcf\system\form\builder\field\TextFormField;

abstract class AbstractCouponForm extends AbstractFormBuilderForm
{
    public $activeMenuItem = 'wcf.acp.menu.link.wbb.shop.coupon.list';

    public $neededPermissions = ['admin.shop.canManageCoupons'];

    public $objectActionClass = CouponAction::class;

    #[\Override]
    protected function createForm()
    {
        parent::createForm();

        $this->form->appendChild(
            FormContainer::create('data')
                ->label('wcf.global.form.data')
                ->appendChildren([
                    TextFormField::create('code')
                        ->label('wbb.shop.coupon.code')
                        ->required()
                        ->maximumLength(255)
                        ->autoFocus(),
                    SingleSelectionFormField::create('discountType')
                        ->label('wbb.shop.coupon.discountType')
                        ->options([
                            'percent' => 'wbb.shop.coupon.discountType.percent',
                            'fixed' => 'wbb.shop.coupon.discountType.fixed',
                        ])
                        ->required()
                        ->value('percent'),
                    IntegerFormField::create('discountValue')
                        ->label('wbb.shop.coupon.discountValue')
                        ->description('wbb.shop.coupon.discountValue.description')
                        ->minimum(0)
                        ->required()
                        ->value(10),
                    IntegerFormField::create('maxRedemptions')
                        ->label('wbb.shop.coupon.maxRedemptions')
                        ->description('wbb.shop.coupon.maxRedemptions.description')
                        ->minimum(0)
                        ->value(0),
                    IntegerFormField::create('minOrderValue')
                        ->label('wbb.shop.coupon.minOrderValue')
                        ->description('wbb.shop.coupon.minOrderValue.description')
                        ->minimum(0)
                        ->value(0),
                    TextFormField::create('validFromDate')
                        ->label('wbb.shop.coupon.validFrom')
                        ->description('wbb.shop.coupon.validFrom.description'),
                    TextFormField::create('validToDate')
                        ->label('wbb.shop.coupon.validTo')
                        ->description('wbb.shop.coupon.validTo.description'),
                    TextFormField::create('productIDs')
                        ->label('wbb.shop.coupon.productIDs')
                        ->description('wbb.shop.coupon.productIDs.description'),
                    BooleanFormField::create('isDisabled')
                        ->label('wbb.shop.coupon.isDisabled'),
                ])
        );
    }

    #[\Override]
    protected function setFormObjectData()
    {
        parent::setFormObjectData();

        if ($this->formObject instanceof Coupon) {
            $this->form->getNodeById('validFromDate')->value($this->formatDateField($this->formObject->validFrom));
            $this->form->getNodeById('validToDate')->value($this->formatDateField($this->formObject->validTo));
        }
    }

    #[\Override]
    public function save()
    {
        $formData = $this->form->getData();
        $data = $formData['data'] ?? [];

        $this->additionalFields = \array_merge($this->additionalFields, [
            'validFrom' => $this->parseOptionalDate($data['validFromDate'] ?? ''),
            'validTo' => $this->parseOptionalDate($data['validToDate'] ?? ''),
            'productIDs' => \trim((string) ($data['productIDs'] ?? '')),
        ]);

        parent::save();
    }

    protected function parseOptionalDate(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (\is_numeric($value)) {
            return (int) $value > 0 ? (int) $value : null;
        }

        $timestamp = @\strtotime((string) $value);

        return $timestamp === false ? null : $timestamp;
    }

    protected function formatDateField(?int $timestamp): string
    {
        if (!$timestamp) {
            return '';
        }

        return \date('Y-m-d', $timestamp);
    }
}
