@extends('layouts.app')

@section('title', 'Forgot password | SlotNest Salon')

@section('content')
    <section class="container page">
        <form class="card-form" method="post" action="{{ route('password.email') }}">
            @csrf
            <h1>Forgot password?</h1>
            <p>Enter your email and we will send you a reset link.</p>
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
            <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <button class="btn-salon">Send reset link</button>
            <p><a href="{{ route('login') }}">Back to log in</a></p>
        </form>
    </section>
@endsection
