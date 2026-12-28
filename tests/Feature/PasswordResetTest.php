<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_reset_the_password_with_the_emailed_link(): void
    {
        Notification::fake();

        /** @var User $user */
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])->assertRedirect('/login');

            return true;
        });

        $this->assertTrue(Hash::check('newsecret123', $user->fresh()->password));
    }
}
