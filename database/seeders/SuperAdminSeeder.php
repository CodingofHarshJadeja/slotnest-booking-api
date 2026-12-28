<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Set SUPER_ADMIN_PASSWORD in .env before going live
        $user = User::firstOrNew(['email' => 'super@slotnest.test']);
        $user->fill(['name' => 'Super Admin', 'password' => config('slotnest.super_admin_password')]);
        $user->role = 'super_admin';
        $user->save();
    }
}
