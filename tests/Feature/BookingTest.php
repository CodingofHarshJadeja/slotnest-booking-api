<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_same_slot_cannot_be_booked_twice(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $service = Service::create(['name' => 'Haircut', 'duration_minutes' => 30, 'price' => 150]);
        $payload = ['service_id' => $service->id, 'starts_at' => now()->addDay()->format('Y-m-d') . ' 10:00'];

        $this->postJson('/api/bookings', $payload)->assertCreated();
        $this->postJson('/api/bookings', $payload)->assertUnprocessable();
    }

    public function test_customer_cannot_add_a_service(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/services', ['name' => 'X', 'duration_minutes' => 30, 'price' => 1])
            ->assertForbidden();
    }
}
