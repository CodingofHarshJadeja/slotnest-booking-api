<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_creates_a_customer_and_logs_in(): void
    {
        $this->post('/register', [
            'name' => 'Asha',
            'email' => 'asha@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertFalse(User::first()->fresh()->isAdmin());
    }

    public function test_wrong_password_does_not_log_in(): void
    {
        User::create(['name' => 'Asha', 'email' => 'asha@example.com', 'password' => 'secret123']);

        $this->post('/login', ['email' => 'asha@example.com', 'password' => 'wrong-pass'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
