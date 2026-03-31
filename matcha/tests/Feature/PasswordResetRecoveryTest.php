<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetRecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_start_password_reset_with_username_and_email(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'username' => 'budireset',
            'name' => 'Budi Reset',
            'email' => 'budi@example.com',
        ]);

        $response = $this->post(route('password.email'), [
            'reset_method' => 'email',
            'account_identity' => 'budireset',
            'email' => 'budi@example.com',
        ]);

        $response->assertRedirect(route('password.reset.manual'));
        $this->assertEquals($user->id, session('manual_password_reset_user_id'));
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'budi@example.com']);
    }

    public function test_user_can_start_password_reset_with_username_and_whatsapp(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'username' => 'wareset',
            'whatsapp_number' => '081234567890',
        ]);

        $response = $this->post(route('password.email'), [
            'reset_method' => 'whatsapp',
            'account_identity' => 'wareset',
            'whatsapp_number' => '6281234567890',
        ]);

        $response->assertRedirect(route('password.reset.manual'));
        $this->assertEquals($user->id, session('manual_password_reset_user_id'));
    }

    public function test_password_is_updated_after_manual_reset_with_valid_token(): void
    {
        $user = User::factory()->create([
            'username' => 'gantipw',
            'email' => 'gantipw@example.com',
        ]);

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => \Illuminate\Support\Facades\Hash::make('123456'),
            'created_at' => now(),
        ]);

        $this->withSession([
            'manual_password_reset_user_id' => $user->id,
            'manual_password_reset_method' => 'email',
            'manual_password_reset_expires_at' => now()->addMinutes(15)->toIso8601String(),
            'manual_password_reset_email' => $user->email,
        ]);

        $response = $this->post(route('password.update.manual'), [
            'token' => '123456',
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('passwordbaru', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_password_reset_fails_with_wrong_token(): void
    {
        $user = User::factory()->create([
            'email' => 'token@example.com',
        ]);

        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => \Illuminate\Support\Facades\Hash::make('123456'),
            'created_at' => now(),
        ]);

        $this->withSession([
            'manual_password_reset_user_id' => $user->id,
            'manual_password_reset_method' => 'email',
            'manual_password_reset_expires_at' => now()->addMinutes(15)->toIso8601String(),
            'manual_password_reset_email' => $user->email,
        ]);

        $response = $this->from(route('password.reset.manual'))->post(route('password.update.manual'), [
            'token' => '000000',
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ]);

        $response->assertRedirect(route('password.reset.manual'));
        $response->assertSessionHasErrors('token');
    }
}
