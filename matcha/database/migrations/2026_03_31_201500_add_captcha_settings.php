<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        $items = [
            [
                'key' => 'captcha_mode',
                'value' => 'offline',
                'type' => 'string',
                'label' => 'Mode Captcha',
                'group' => 'general',
            ],
            [
                'key' => 'captcha_site_key',
                'value' => null,
                'type' => 'string',
                'label' => 'Captcha Site Key',
                'group' => 'general',
            ],
            [
                'key' => 'captcha_secret_key',
                'value' => null,
                'type' => 'string',
                'label' => 'Captcha Secret Key',
                'group' => 'general',
            ],
        ];

        foreach ($items as $item) {
            DB::table('settings')->updateOrInsert(
                ['key' => $item['key']],
                $item + ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')
            ->whereIn('key', ['captcha_mode', 'captcha_site_key', 'captcha_secret_key'])
            ->delete();
    }
};
