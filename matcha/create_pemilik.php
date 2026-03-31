<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = User::updateOrCreate(
    ['username' => 'pemilik'],
    [
        'name' => 'Pemilik Toko',
        'email' => 'pemilik@matchaku.com',
        'password' => Hash::make('pemilik'),
        'role' => 'pemilik'
    ]
);

if ($user) {
    echo "User pemilik berhasil dibuat/diperbarui.\n";
} else {
    echo "Gagal membuat user pemilik.\n";
}
