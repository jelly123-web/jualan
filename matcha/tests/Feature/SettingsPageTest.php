<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemilik_can_open_settings_page_even_when_optional_settings_are_missing(): void
    {
        $pemilik = User::factory()->create([
            'role' => 'pemilik',
        ]);

        $this->actingAs($pemilik)
            ->get(route('settings.index'))
            ->assertOk()
            ->assertSee('Pengaturan Sistem')
            ->assertSee('Lokasi Pickup / Ambil Sendiri');
    }

    public function test_settings_update_preserves_existing_metadata(): void
    {
        $pemilik = User::factory()->create([
            'role' => 'pemilik',
        ]);

        Setting::create([
            'key' => 'feature_checkout',
            'value' => 'false',
            'type' => 'boolean',
            'label' => 'Checkout Aktif',
            'group' => 'feature',
        ]);

        $this->actingAs($pemilik)
            ->post(route('settings.update'), [
                'settings' => [
                    'feature_checkout' => 'true',
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('settings', [
            'key' => 'feature_checkout',
            'value' => 'true',
            'type' => 'boolean',
            'label' => 'Checkout Aktif',
            'group' => 'feature',
        ]);
    }
}
