<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class SalonSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Haircut', 30, 150],
            ['Beard Trim', 30, 100],
            ['Hair Spa', 60, 600],
            ['Facial', 60, 800],
            ['Hair Colour', 90, 1200],
        ];

        foreach ($services as [$name, $minutes, $price]) {
            Service::updateOrCreate(['name' => $name], ['duration_minutes' => $minutes, 'price' => $price, 'is_active' => true]);
        }

        // Hide the old turf demo service
        Service::where('name', 'Box Cricket Turf')->update(['is_active' => false]);
    }
}
