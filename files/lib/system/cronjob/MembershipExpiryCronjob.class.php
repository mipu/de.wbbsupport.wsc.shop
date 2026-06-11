<?php

namespace wcf\system\cronjob;

use wcf\system\membership\MembershipManager;

class MembershipExpiryCronjob
{
    public function execute(): void
    {
        (new MembershipManager())->expireMemberships();
    }
}
