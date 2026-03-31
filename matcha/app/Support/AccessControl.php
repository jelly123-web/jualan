<?php

namespace App\Support;

use App\Models\RolePermission;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class AccessControl
{
    protected static array $permissionCache = [];

    public static function roles(): array
    {
        return ['superadmin', 'pemilik', 'admin', 'manager', 'user'];
    }

    public static function editableRoles(): array
    {
        return ['pemilik', 'admin', 'manager', 'user'];
    }

    public static function permissions(): array
    {
        return [
            'dashboard.view' => ['label' => 'Dashboard', 'group' => 'Umum', 'description' => 'Boleh membuka dashboard.'],
            'users.manage' => ['label' => 'Kelola User', 'group' => 'Manajemen', 'description' => 'Tambah, ubah, dan hapus akun.'],
            'categories.manage' => ['label' => 'Kelola Kategori', 'group' => 'Manajemen', 'description' => 'Kelola kategori menu.'],
            'products.manage' => ['label' => 'Kelola Menu', 'group' => 'Manajemen', 'description' => 'Kelola produk/menu.'],
            'orders.manage' => ['label' => 'Kelola Pesanan', 'group' => 'Transaksi', 'description' => 'Lihat dan ubah status pesanan.'],
            'payments.manage' => ['label' => 'Kelola Pembayaran', 'group' => 'Transaksi', 'description' => 'Verifikasi pembayaran.'],
            'stock.manage' => ['label' => 'Kelola Stok', 'group' => 'Transaksi', 'description' => 'Update stok produk.'],
            'reports.view' => ['label' => 'Lihat Laporan', 'group' => 'Laporan', 'description' => 'Buka, print, export laporan transaksi.'],
            'settings.manage' => ['label' => 'Pengaturan Aplikasi', 'group' => 'Sistem', 'description' => 'Ubah pengaturan aplikasi.'],
            'monitoring.transactions' => ['label' => 'Monitoring Transaksi', 'group' => 'Monitoring', 'description' => 'Pantau transaksi penjualan.'],
            'monitoring.reports' => ['label' => 'Monitoring Laporan', 'group' => 'Monitoring', 'description' => 'Pantau ringkasan keseluruhan.'],
            'monitoring.activity' => ['label' => 'Monitoring Aktivitas', 'group' => 'Monitoring', 'description' => 'Pantau aktivitas user.'],
            'cart.access' => ['label' => 'Keranjang & Checkout', 'group' => 'Pembeli', 'description' => 'Gunakan keranjang dan checkout.'],
            'buyer.orders' => ['label' => 'Riwayat Pesanan', 'group' => 'Pembeli', 'description' => 'Lihat riwayat pesanan sendiri.'],
            'profile.manage' => ['label' => 'Profil', 'group' => 'Umum', 'description' => 'Buka dan ubah profil.'],
            'notifications.access' => ['label' => 'Notifikasi', 'group' => 'Umum', 'description' => 'Lihat dan tandai notifikasi.'],
        ];
    }

    public static function groupedPermissions(): array
    {
        $grouped = [];

        foreach (self::permissions() as $key => $permission) {
            $grouped[$permission['group']][$key] = $permission;
        }

        return $grouped;
    }

    public static function defaultPermissions(string $role): array
    {
        $allFalse = collect(array_keys(self::permissions()))
            ->mapWithKeys(fn ($permission) => [$permission => false])
            ->all();

        $defaults = match ($role) {
            'superadmin' => [
                'dashboard.view' => true,
                'users.manage' => true,
                'categories.manage' => true,
                'products.manage' => true,
                'orders.manage' => true,
                'payments.manage' => true,
                'stock.manage' => true,
                'reports.view' => true,
                'settings.manage' => true,
                'monitoring.transactions' => true,
                'monitoring.reports' => true,
                'monitoring.activity' => true,
                'profile.manage' => true,
                'notifications.access' => true,
            ],
            'pemilik', 'admin', 'manager' => [
                'dashboard.view' => true,
                'categories.manage' => true,
                'products.manage' => true,
                'orders.manage' => true,
                'payments.manage' => true,
                'stock.manage' => true,
                'reports.view' => true,
                'profile.manage' => true,
                'notifications.access' => true,
            ],
            'user' => [
                'dashboard.view' => true,
                'cart.access' => true,
                'buyer.orders' => true,
                'profile.manage' => true,
                'notifications.access' => true,
            ],
            default => [],
        };

        return array_replace($allFalse, $defaults);
    }

    public static function ensureDefaults(): void
    {
        if (!Schema::hasTable('role_permissions')) {
            return;
        }

        foreach (self::editableRoles() as $role) {
            $defaults = self::defaultPermissions($role);

            foreach ($defaults as $permissionKey => $allowed) {
                RolePermission::firstOrCreate(
                    ['role' => $role, 'permission_key' => $permissionKey],
                    ['allowed' => $allowed]
                );
            }
        }
    }

    public static function permissionsForRole(string $role): array
    {
        if ($role === 'superadmin') {
            return self::defaultPermissions($role);
        }

        if (isset(self::$permissionCache[$role])) {
            return self::$permissionCache[$role];
        }

        $defaults = self::defaultPermissions($role);

        if (!Schema::hasTable('role_permissions')) {
            return self::$permissionCache[$role] = $defaults;
        }

        self::ensureDefaults();

        $stored = RolePermission::where('role', $role)
            ->pluck('allowed', 'permission_key')
            ->map(fn ($allowed) => (bool) $allowed)
            ->all();

        return self::$permissionCache[$role] = array_replace($defaults, $stored);
    }

    public static function allows(?User $user, string $permissionKey): bool
    {
        if (!$user) {
            return false;
        }

        $permissions = self::permissionsForRole($user->role);

        return (bool) ($permissions[$permissionKey] ?? false);
    }

    public static function clearCache(): void
    {
        self::$permissionCache = [];
    }
}
