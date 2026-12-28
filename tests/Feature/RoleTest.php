<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role): User
    {
        /** @var User $user */
        $user = User::factory()->create();
        $user->role = $role;
        $user->save();

        return $user;
    }

    public function test_admin_cannot_book(): void
    {
        $service = \App\Models\Service::create(['name' => 'Haircut', 'duration_minutes' => 30, 'price' => 150]);

        $this->actingAs($this->userWithRole('admin'))->get("/book/{$service->id}")->assertForbidden();
    }

    public function test_only_super_admin_can_manage_admins(): void
    {
        $this->actingAs($this->userWithRole('admin'))->get('/admin/admins')->assertForbidden();
        $this->actingAs($this->userWithRole('super_admin'))->get('/admin/admins')->assertOk();
    }

    public function test_customer_cannot_log_in_from_admin_tab(): void
    {
        $user = $this->userWithRole('customer');

        $this->post('/login', ['email' => $user->email, 'password' => 'password', 'login_as' => 'admin'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
