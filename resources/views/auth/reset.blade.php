@extends('layouts.app')

@section('title', 'New password | SlotNest Salon')

@section('content')
    <section class="container page">
        <form class="card-form" method="post" action="{{ route('password.update') }}">
            @csrf
            <h1>Set a new password</h1>
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
            <input type="hidden" name="token" value="{{ $token }}">
            <label>Email <input type="email" name="email" value="{{ old('email', $email) }}" required></label>
            <label>New password <input type="password" name="password" minlength="8" required></label>
            <label>Confirm password <input type="password" name="password_confirmation" required></label>
            <button class="btn-salon">Change password</button>
        </form>
    </section>
@endsection
