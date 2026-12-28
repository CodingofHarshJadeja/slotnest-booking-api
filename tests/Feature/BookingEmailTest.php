<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmed;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_queues_a_confirmation_email(): void
    {
        Mail::fake();

        /** @var User $user */
        $user = User::factory()->create();
        $service = Service::create(['name' => 'Haircut', 'duration_minutes' => 30, 'price' => 150]);

        $this->actingAs($user)->post("/book/{$service->id}", [
            'date' => today()->addDay()->toDateString(),
            'time' => '10:00',
        ]);

        Mail::assertQueued(BookingConfirmed::class, fn($mail) => $mail->hasTo($user->email));
    }
}
