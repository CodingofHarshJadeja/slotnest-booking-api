<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_shows_only_active_services(): void
    {
        Service::create(['name' => 'Facial', 'duration_minutes' => 60, 'price' => 800]);
        Service::create(['name' => 'Old Service', 'duration_minutes' => 30, 'price' => 100, 'is_active' => false]);

        foreach (['/', '/services'] as $url) {
            $this->get($url)->assertOk()->assertSee('Facial')->assertDontSee('Old Service');
        }
    }
}
