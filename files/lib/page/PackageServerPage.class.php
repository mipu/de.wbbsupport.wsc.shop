<?php

namespace wcf\page;

use wcf\system\packageserver\PackageServerHandler;
use wcf\page\AbstractPage;

class PackageServerPage extends AbstractPage
{
    public $useTemplate = false;

    public function readData()
    {
        parent::readData();
        (new PackageServerHandler())->handleRequest();
    }
}
