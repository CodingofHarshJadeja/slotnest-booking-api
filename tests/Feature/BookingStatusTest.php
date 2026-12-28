<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_completed_booking_counts_in_earnings(): void
    {
        $this->travelTo(now()->setDate(2026, 6, 15)->setTime(15, 0));

        /** @var User $admin */
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();
        $service = Service::create(['name' => 'Facial', 'duration_minutes' => 60, 'price' => 800]);
        $booking = Booking::create([
            'user_id' => $admin->id,
            'service_id' => $service->id,
            'starts_at' => now()->subHours(2),
            'ends_at' => now()->subHour(),
            'status' => 'booked',
        ]);

        $this->actingAs($admin)->patch("/admin/bookings/{$booking->id}/status", ['status' => 'completed']);

        $this->assertSame('completed', $booking->fresh()->status);
        $this->actingAs($admin)->get('/admin')->assertSee('₹800');
    }
}
