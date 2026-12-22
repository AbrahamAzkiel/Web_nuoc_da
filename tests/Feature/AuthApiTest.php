<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_login_profile_update_and_password_change_work(): void
    {
        Notification::fake();

        $this->postJson('/api/register', [
            'name' => 'Nguyễn An',
            'email' => 'an@example.test',
            'password' => 'Password-12345',
            'password_confirmation' => 'Password-12345',
        ])->assertCreated()
            ->assertJsonPath('data.email', 'an@example.test')
            ->assertJsonMissingPath('data.password');

        $user = User::query()->where('email', 'an@example.test')->firstOrFail();
        $this->assertFalse($user->hasVerifiedEmail());

        $this->postJson('/api/logout')->assertOk();
        $this->postJson('/api/login', [
            'email' => 'an@example.test',
            'password' => 'wrong-password',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->postJson('/api/login', [
            'email' => 'an@example.test',
            'password' => 'Password-12345',
        ])->assertOk()
            ->assertJsonPath('data.id', $user->id);

        $user->forceFill(['email_verified_at' => now()])->save();
        $this->patchJson('/api/profile', [
            'name' => 'Nguyễn An mới',
            'email' => 'an-moi@example.test',
        ])->assertOk()
            ->assertJsonPath('data.email', 'an-moi@example.test');
        $this->assertNull($user->fresh()->email_verified_at);

        $this->putJson('/api/password', [
            'current_password' => 'Password-12345',
            'password' => 'New-Password-12345',
            'password_confirmation' => 'New-Password-12345',
        ])->assertOk();
        $this->assertTrue(Hash::check('New-Password-12345', $user->fresh()->password));
    }

    public function test_email_verification_is_signed_and_account_deletion_keeps_order_snapshots(): void
    {
        $user = User::query()->create([
            'name' => 'Nguyễn An',
            'email' => 'an@example.test',
            'password' => 'Password-12345',
        ]);
        $order = Order::query()->create([
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'phone' => '0900',
            'address' => 'Địa chỉ',
            'status' => 'pending',
            'total' => '12.00',
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'api.verification.verify',
            now()->addMinutes(30),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())],
        );

        $this->actingAs($user)
            ->getJson($verificationUrl)
            ->assertOk()
            ->assertJsonPath('message', 'Email address verified.');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        $this->actingAs($user)
            ->deleteJson('/api/profile', ['password' => 'Password-12345'])
            ->assertOk();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'user_id' => null]);
    }

    public function test_order_history_is_private_and_requires_authentication(): void
    {
        $owner = User::query()->create([
            'name' => 'Nguyễn An',
            'email' => 'an@example.test',
            'password' => 'Password-12345',
        ]);
        $otherUser = User::query()->create([
            'name' => 'Trần Bình',
            'email' => 'binh@example.test',
            'password' => 'Password-12345',
        ]);
        $order = Order::query()->create([
            'user_id' => $owner->id,
            'customer_name' => $owner->name,
            'customer_email' => $owner->email,
            'phone' => '0900',
            'address' => 'Địa chỉ',
            'status' => 'pending',
            'total' => '12.00',
        ]);

        $this->getJson('/api/orders')->assertUnauthorized();
        $this->actingAs($otherUser)->getJson('/api/orders/'.$order->id)->assertNotFound();
        $this->actingAs($owner)
            ->getJson('/api/orders')
            ->assertOk()
            ->assertJsonPath('data.0.id', $order->id);
    }

    public function test_password_reset_sends_a_token_and_updates_the_existing_user(): void
    {
        Notification::fake();
        $user = User::query()->create([
            'name' => 'Nguyễn An',
            'email' => 'an@example.test',
            'password' => 'Old-Password-12345',
        ]);
        $rememberToken = $user->getRememberToken();

        $this->postJson('/api/forgot-password', ['email' => $user->email])
            ->assertOk();

        Notification::assertSentTo($user, ResetPassword::class);
        $token = Notification::sent($user, ResetPassword::class)->first()->token;

        $this->postJson('/api/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-Password-12345',
            'password_confirmation' => 'New-Password-12345',
        ])->assertOk();

        $user->refresh();
        $this->assertTrue(Hash::check('New-Password-12345', $user->password));
        $this->assertNotSame($rememberToken, $user->getRememberToken());
    }
}
