<?php

namespace Tests\Feature\Auth;

use App\Modules\UserManagement\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_can_be_rendered(): void
    {
        $this->get('/forgot-password')
            ->assertStatus(200)
            ->assertSee('Lupa kata sandi?');
    }

    public function test_active_user_can_request_and_complete_password_reset(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'dosen@trunojoyo.ac.id',
            'password' => Hash::make('old-password'),
            'is_active' => true,
        ]);

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
            $token = $notification->token;
            return true;
        });

        $this->assertNotNull($token);

        $this->get("/reset-password/{$token}?email=".urlencode($user->email))
            ->assertStatus(200)
            ->assertSee('Buat kata sandi baru');

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-secure-pass',
            'password_confirmation' => 'new-secure-pass',
        ])->assertRedirect('/login');

        $user->refresh();
        $this->assertTrue(Hash::check('new-secure-pass', $user->password));
    }

    public function test_inactive_user_does_not_receive_reset_link(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'nonaktif@trunojoyo.ac.id',
            'is_active' => false,
        ]);

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'nobody@trunojoyo.ac.id',
                'password' => 'wrong',
            ])->assertStatus(302);
        }

        $this->post('/login', [
            'email' => 'nobody@trunojoyo.ac.id',
            'password' => 'wrong',
        ])->assertStatus(429);
    }
}
