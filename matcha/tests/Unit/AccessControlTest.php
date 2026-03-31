<?php

namespace Tests\Unit;

use App\Support\AccessControl;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    public function test_user_role_can_buy_but_staff_roles_cannot(): void
    {
        $userPermissions = AccessControl::defaultPermissions('user');
        $adminPermissions = AccessControl::defaultPermissions('admin');
        $managerPermissions = AccessControl::defaultPermissions('manager');
        $pemilikPermissions = AccessControl::defaultPermissions('pemilik');

        $this->assertTrue($userPermissions['cart.access']);
        $this->assertTrue($userPermissions['buyer.orders']);

        $this->assertFalse($adminPermissions['cart.access']);
        $this->assertFalse($adminPermissions['buyer.orders']);
        $this->assertFalse($managerPermissions['cart.access']);
        $this->assertFalse($managerPermissions['buyer.orders']);
        $this->assertFalse($pemilikPermissions['cart.access']);
        $this->assertFalse($pemilikPermissions['buyer.orders']);
    }
}
