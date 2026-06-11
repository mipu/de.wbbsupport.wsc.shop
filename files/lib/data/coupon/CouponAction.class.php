<?php

namespace wcf\data\coupon;

use wcf\data\AbstractDatabaseObjectAction;

/**
 * @method Coupon create()
 * @method CouponEditor[] getObjects()
 * @method CouponEditor getSingleObject()
 */
class CouponAction extends AbstractDatabaseObjectAction
{
    protected $permissionsCreate = ['admin.shop.canManageCoupons'];
    protected $permissionsUpdate = ['admin.shop.canManageCoupons'];
    protected $permissionsDelete = ['admin.shop.canManageCoupons'];
    protected $requireACP = ['create', 'update', 'delete'];

    #[\Override]
    public function create()
    {
        $this->removeVirtualFormFields();

        return parent::create();
    }

    #[\Override]
    public function update()
    {
        $this->removeVirtualFormFields();

        return parent::update();
    }

    private function removeVirtualFormFields(): void
    {
        unset(
            $this->parameters['data']['validFromDate'],
            $this->parameters['data']['validToDate']
        );
    }
}
