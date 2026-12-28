<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_open_admin(): void
    {
        /** @var User $customer */
        $customer = User::factory()->create();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_add_a_service(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/services')->assertOk();
        $this->actingAs($admin)->post('/admin/services', ['name' => 'Facial', 'duration_minutes' => 60, 'price' => 800, 'is_active' => 1]);

        $this->assertTrue(Service::where('name', 'Facial')->first()->is_active);
    }
}
