<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'payment_method')) {
                $table->string('payment_method')->after('total_amount')->nullable();
            }

            if (!Schema::hasColumn('transactions', 'payment_status')) {
                $table->string('payment_status')->after('payment_method')->default('pending');
            }

            if (!Schema::hasColumn('transactions', 'payment_proof')) {
                $table->string('payment_proof')->after('payment_status')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $columnsToDrop = array_filter([
                Schema::hasColumn('transactions', 'payment_method') ? 'payment_method' : null,
                Schema::hasColumn('transactions', 'payment_status') ? 'payment_status' : null,
                Schema::hasColumn('transactions', 'payment_proof') ? 'payment_proof' : null,
            ]);

            if ($columnsToDrop) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
