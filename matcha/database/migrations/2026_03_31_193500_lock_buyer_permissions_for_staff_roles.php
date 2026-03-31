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

        $staffRoles = ['pemilik', 'admin', 'manager'];
        $buyerPermissions = ['cart.access', 'buyer.orders'];

        foreach ($staffRoles as $role) {
            foreach ($buyerPermissions as $permissionKey) {
                DB::table('role_permissions')->updateOrInsert(
                    ['role' => $role, 'permission_key' => $permissionKey],
                    ['allowed' => false, 'updated_at' => now(), 'created_at' => now()]
                );
            }
        }

        foreach ($buyerPermissions as $permissionKey) {
            DB::table('role_permissions')->updateOrInsert(
                ['role' => 'user', 'permission_key' => $permissionKey],
                ['allowed' => true, 'updated_at' => now(), 'created_at' => now()]
            );
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('role_permissions')) {
            return;
        }

        DB::table('role_permissions')
            ->whereIn('role', ['pemilik', 'admin', 'manager', 'user'])
            ->whereIn('permission_key', ['cart.access', 'buyer.orders'])
            ->delete();
    }
};
