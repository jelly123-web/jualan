<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

Schema::table('transactions', function (Blueprint $table) {
    if (!Schema::hasColumn('transactions', 'delivery_type')) {
        $table->string('delivery_type')->default('pickup')->after('payment_method');
    }
    if (!Schema::hasColumn('transactions', 'address')) {
        $table->text('address')->nullable()->after('delivery_type');
    }
});

echo "Columns added successfully!\n";
