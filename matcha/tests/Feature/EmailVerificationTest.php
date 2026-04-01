<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_sends_verification_email_and_redirects_to_notice(): void
    {
        Notification::fake();

        Setting::updateOrCreate(['key' => 'captcha_mode'], ['value' => 'offline', 'type' => 'string', 'label' => 'Mode Captcha', 'group' => 'general']);
        $this->get('/register');
        $captchaAnswer = session('captcha_answer_expected');

        $response = $this->post('/register', [
            'name' => 'User Baru',
            'username' => 'userbaru',
            'email' => 'userbaru@example.com',
            'password' => 'secret',
            'password_confirmation' => 'secret',
            'captcha_answer' => $captchaAnswer,
        ]);

        $user = User::where('email', 'userbaru@example.com')->first();

        $this->assertNotNull($user);
        $this->assertNull($user->email_verified_at);
        $response->assertRedirect(route('verification.notice'));

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_unverified_user_can_access_dashboard_without_verification_after_login(): void
    {
        Route::middleware(['auth'])->get('/auth-only-probe', function () {
            return response('ok', 200);
        });

        $user = User::create([
            'name' => 'User Test',
            'username' => 'usertest',
            'email' => 'usertest@example.com',
            'password' => 'secret',
            'role' => 'user',
        ]);

        $response = $this->actingAs($user)->get('/auth-only-probe');

        $response->assertOk();
    }

    public function test_register_allows_multiple_accounts_with_same_email(): void
    {
        Notification::fake();
        Setting::updateOrCreate(['key' => 'captcha_mode'], ['value' => 'offline', 'type' => 'string', 'label' => 'Mode Captcha', 'group' => 'general']);

        User::create([
            'name' => 'User Lama',
            'username' => 'userlama',
            'email' => 'sama@example.com',
            'password' => 'secret',
            'role' => 'user',
        ]);

        $this->get('/register');
        $captchaAnswer = session('captcha_answer_expected');

        $response = $this->post('/register', [
            'name' => 'User Baru',
            'username' => 'userbaru2',
            'email' => 'sama@example.com',
            'password' => 'secret',
            'password_confirmation' => 'secret',
            'captcha_answer' => $captchaAnswer,
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertEquals(2, User::where('email', 'sama@example.com')->count());
    }

    public function test_signed_verification_link_marks_email_as_verified(): void
    {
        $user = User::create([
            'name' => 'User Verify',
            'username' => 'userverify',
            'email' => 'verify@example.com',
            'password' => 'secret',
            'role' => 'user',
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        $response = $this->actingAs($user)->get($verificationUrl);

        $response->assertRedirect(route('dashboard'));
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_register_rejects_wrong_offline_captcha(): void
    {
        Notification::fake();
        Setting::updateOrCreate(['key' => 'captcha_mode'], ['value' => 'offline', 'type' => 'string', 'label' => 'Mode Captcha', 'group' => 'general']);

        $this->get('/register');

        $response = $this->from('/register')->post('/register', [
            'name' => 'Captcha Salah',
            'username' => 'captchasalah',
            'email' => 'captchasalah@example.com',
            'password' => 'secret',
            'password_confirmation' => 'secret',
            'captcha_answer' => '999',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('captcha_answer');
    }

    public function test_register_accepts_google_captcha_when_google_verifies_it(): void
    {
        Notification::fake();
        Setting::updateOrCreate(['key' => 'captcha_mode'], ['value' => 'google', 'type' => 'string', 'label' => 'Mode Captcha', 'group' => 'general']);
        Setting::updateOrCreate(['key' => 'captcha_site_key'], ['value' => 'site-key', 'type' => 'string', 'label' => 'Captcha Site Key', 'group' => 'general']);
        Setting::updateOrCreate(['key' => 'captcha_secret_key'], ['value' => 'secret-key', 'type' => 'string', 'label' => 'Captcha Secret Key', 'group' => 'general']);

        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true], 200),
        ]);

        $response = $this->post('/register', [
            'name' => 'Google Captcha',
            'username' => 'googlecaptcha',
            'email' => 'googlecaptcha@example.com',
            'password' => 'secret',
            'password_confirmation' => 'secret',
            'g-recaptcha-response' => 'token-google',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertDatabaseHas('users', ['username' => 'googlecaptcha']);
    }

    public function test_privileged_role_can_access_dashboard_without_email_verification(): void
    {
        Route::middleware(['auth', 'verified.public'])->get('/verification-probe', function () {
            return response('ok', 200);
        });

        $user = User::create([
            'name' => 'Admin Test',
            'username' => 'admintest',
            'email' => 'admin@example.com',
            'password' => 'secret',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->get('/verification-probe');

        $response->assertOk();
    }
}
