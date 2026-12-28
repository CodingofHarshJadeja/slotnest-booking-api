@extends('layouts.app')

@section('title', 'Log in | SlotNest Salon')

@section('content')
    <section class="container page">
        <form class="card-form" method="post" action="{{ route('login') }}">
            @csrf
            <h1>Welcome back</h1>
            <div class="tabs" role="radiogroup" aria-label="Log in as">
                <label><input type="radio" name="login_as" value="customer"
                        @checked(old('login_as', 'customer') === 'customer')><span>Customer</span></label>
                <label><input type="radio" name="login_as" value="admin"
                        @checked(old('login_as') === 'admin')><span>Admin</span></label>
            </div>
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
            <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label>Password <input type="password" name="password" required></label>
            <label class="check"><input type="checkbox" name="remember"> Keep me logged in</label>
            <button class="btn-salon">Log in</button>
            <p><a href="{{ route('password.request') }}">Forgot password?</a></p>
            <p>New here? <a href="{{ route('register') }}">Create an account</a></p>
        </form>
    </section>
@endsection
