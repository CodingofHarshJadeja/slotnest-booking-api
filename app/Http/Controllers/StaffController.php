<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        return view('admin.admins', ['admins' => User::where('role', 'admin')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = new User($data);
        $user->role = 'admin';
        $user->save();

        return back()->with('status', 'Admin added.');
    }

    public function destroy(User $user)
    {
        abort_unless($user->role === 'admin', 403);

        // Keep the account and its bookings; only remove admin access
        $user->role = 'customer';
        $user->save();

        return back()->with('status', 'Admin access removed.');
    }
}
