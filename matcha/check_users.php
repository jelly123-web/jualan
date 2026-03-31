<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$count = User::count();
$users = User::all(['id', 'name', 'email', 'role'])->toArray();
echo "COUNT: $count\n";
print_r($users);
