<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect()->intended(route('home'))->with('status', 'Your account is ready.');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // The tab is only a choice on screen; the role in the database decides
        $asAdmin = $request->input('login_as') === 'admin';
        $allowed = fn(User $user) => ! $asAdmin || $user->isAdmin();

        if (! Auth::attemptWhen($data, $allowed, $request->boolean('remember'))) {
            $message = $asAdmin ? 'Wrong details, or this is not an admin account.' : 'Wrong email or password.';

            return back()->withErrors(['email' => $message])->onlyInput('email', 'login_as');
        }

        $request->session()->regenerate();

        return redirect()->intended(route($asAdmin ? 'admin.dashboard' : 'home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
