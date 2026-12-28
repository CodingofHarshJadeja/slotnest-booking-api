<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $service = Service::create(['name' => 'Haircut', 'duration_minutes' => 30, 'price' => 150]);

        $this->get("/book/{$service->id}")->assertRedirect('/login');
    }

    public function test_customer_books_a_slot_only_once(): void
    {
        $service = Service::create(['name' => 'Haircut', 'duration_minutes' => 30, 'price' => 150]);
        $slot = ['date' => today()->addDay()->toDateString(), 'time' => '10:00'];

        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post("/book/{$service->id}", $slot)->assertRedirect('/my-bookings');
        $this->post("/book/{$service->id}", $slot)->assertSessionHasErrors('starts_at');

        $this->assertSame(1, Booking::count());
    }
}
