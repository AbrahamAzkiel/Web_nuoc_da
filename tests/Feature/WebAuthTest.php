<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class WebAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_auth_pages_and_registration_use_the_existing_user_table(): void
    {
        Notification::fake();

        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/forgot-password')->assertOk();

        $this->post('/register', [
            'name' => 'Nguyễn An',
            'email' => 'an@example.test',
            'password' => 'Password-12345',
            'password_confirmation' => 'Password-12345',
        ])->assertRedirect(route('dashboard'));

        $user = User::query()->where('email', 'an@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->is_admin);
        $this->assertFalse($user->hasVerifiedEmail());
    }

    public function test_web_login_logout_and_profile_use_session_authentication(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'an@example.test',
            'password' => 'Password-12345',
        ]);

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password-12345',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get('/profile')->assertOk();
        $this->patch('/profile', [
            'name' => 'Nguyễn An mới',
            'email' => 'an-moi@example.test',
        ])->assertRedirect(route('profile.edit'));

        $this->assertSame('an-moi@example.test', $user->fresh()->email);
        $this->assertNull($user->fresh()->email_verified_at);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_web_password_reset_sends_link_and_updates_existing_account(): void
    {
        Notification::fake();
        $user = User::factory()->create([
            'email' => 'an@example.test',
            'password' => 'Old-Password-12345',
        ]);

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect();

        Notification::assertSentTo($user, ResetPassword::class);
        $token = Notification::sent($user, ResetPassword::class)->first()->token;

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-Password-12345',
            'password_confirmation' => 'New-Password-12345',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('New-Password-12345', $user->fresh()->password));
    }

    public function test_web_email_verification_requires_a_signed_link(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/verify-email')->assertOk();
        $this->actingAs($user)
            ->post('/email/verification-notification')
            ->assertRedirect();

        Notification::assertSentTo($user, VerifyEmail::class);

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())],
        );

        $this->actingAs($user)->get($url)->assertRedirect(route('dashboard').'?verified=1');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }
}
