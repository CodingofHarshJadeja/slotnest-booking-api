<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_the_owner_can_cancel(): void
    {
        /** @var User $owner */
        $owner = User::factory()->create();
        /** @var User $other */
        $other = User::factory()->create();

        $service = Service::create(['name' => 'Haircut', 'duration_minutes' => 30, 'price' => 150]);
        $booking = Booking::create([
            'user_id' => $owner->id,
            'service_id' => $service->id,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addMinutes(30),
            'status' => 'booked',
        ]);
        $url = "/my-bookings/{$booking->id}/cancel";

        $this->actingAs($other)->patch($url)->assertForbidden();
        $this->actingAs($owner)->patch($url)->assertRedirect();

        $this->assertSame('cancelled', $booking->fresh()->status);
    }
}
