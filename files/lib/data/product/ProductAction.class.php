<?php

namespace wcf\data\product;

use wcf\data\AbstractDatabaseObjectAction;
use wcf\system\html\ShopHtmlUtil;

/**
 * @method Product create()
 * @method ProductEditor[] getObjects()
 * @method ProductEditor getSingleObject()
 */
class ProductAction extends AbstractDatabaseObjectAction
{
    protected $permissionsCreate = ['admin.shop.canManageProducts'];
    protected $permissionsUpdate = ['admin.shop.canManageProducts'];
    protected $permissionsDelete = ['admin.shop.canManageProducts'];
    protected $requireACP = ['create', 'update', 'delete'];

    #[\Override]
    public function create()
    {
        $this->sanitizeDescription();

        return parent::create();
    }

    #[\Override]
    public function update()
    {
        $this->sanitizeDescription();

        return parent::update();
    }

    private function sanitizeDescription(): void
    {
        if (!isset($this->parameters['data']['description'])) {
            return;
        }

        $this->parameters['data']['description'] = ShopHtmlUtil::sanitize(
            (string) $this->parameters['data']['description'],
        );
    }
}
