<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('role_permissions')) {
            return;
        }

        $buyerPermissions = ['cart.access', 'buyer.orders', 'profile.manage', 'notifications.access'];
        foreach ($buyerPermissions as $permissionKey) {
            DB::table('role_permissions')->updateOrInsert(
                ['role' => 'user', 'permission_key' => $permissionKey],
                ['allowed' => true, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        $ownerPermissions = [
            'dashboard.view', 'users.manage', 'categories.manage', 'products.manage', 
            'orders.manage', 'payments.manage', 'stock.manage', 'reports.view', 
            'profile.manage', 'settings.manage', 'monitoring.transactions', 
            'monitoring.reports', 'monitoring.activity', 'notifications.access'
        ];
        foreach ($ownerPermissions as $permissionKey) {
            DB::table('role_permissions')->updateOrInsert(
                ['role' => 'pemilik', 'permission_key' => $permissionKey],
                ['allowed' => true, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

    public function down(): void
    {
        // No down needed
    }
};
