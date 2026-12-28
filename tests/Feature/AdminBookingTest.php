<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_books_for_a_walk_in_customer(): void
    {
        /** @var User $admin */
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();
        $service = Service::create(['name' => 'Haircut', 'duration_minutes' => 30, 'price' => 150]);

        $this->actingAs($admin)->post('/admin/walk-in', [
            'name' => 'Ravi',
            'email' => 'ravi@example.com',
            'service_id' => $service->id,
            'date' => today()->addDay()->toDateString(),
            'time' => '11:00',
        ])->assertRedirect('/admin/bookings');

        $this->assertSame('Ravi', Booking::first()->user->name);
        $this->actingAs($admin)->get('/admin/bookings?customer=Ravi')->assertOk()->assertSee('ravi@example.com');
    }
}
