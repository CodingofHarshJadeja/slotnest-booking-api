<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo admin, for local testing only
        $admin = User::firstOrNew(['email' => 'admin@slotnest.test']);
        $admin->fill(['name' => 'Admin', 'password' => 'password']);
        $admin->role = 'admin';
        $admin->save();

        Service::firstOrCreate(['name' => 'Haircut'], ['duration_minutes' => 30, 'price' => 150]);
        Service::firstOrCreate(['name' => 'Box Cricket Turf'], ['duration_minutes' => 60, 'price' => 800]);
    }
}
