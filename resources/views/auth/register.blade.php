@extends('layouts.app')

@section('title', 'Register | SlotNest Salon')

@section('content')
    <section class="container page">
        <form class="card-form" method="post" action="{{ route('register') }}">
            @csrf
            <h1>Create your account</h1>
            @foreach ($errors->all() as $error)
                <p class="error">{{ $error }}</p>
            @endforeach
            <label>Name <input type="text" name="name" value="{{ old('name') }}" required autofocus></label>
            <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
            <label>Password (at least 8 characters) <input type="password" name="password" minlength="8" required></label>
            <label>Confirm password <input type="password" name="password_confirmation" required></label>
            <button class="btn-salon">Create account</button>
            <p>Have an account? <a href="{{ route('login') }}">Log in</a></p>
        </form>
    </section>
@endsection
