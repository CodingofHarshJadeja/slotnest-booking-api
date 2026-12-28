@extends('layouts.app')

@section('title', 'Manage admins | SlotNest Salon')

@section('content')
    <section class="container page narrow">
        <h1>Admins</h1>
        <p><a href="{{ route('admin.dashboard') }}">Back to dashboard</a></p>
        @foreach ($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach

        @forelse ($admins as $admin)
            <article class="booking">
                <div>
                    <h2>{{ $admin->name }}</h2>
                    <p>{{ $admin->email }}</p>
                </div>
                <form method="post" action="{{ route('admin.admins.destroy', $admin) }}" data-confirm="Remove admin access?">
                    @csrf
                    @method('DELETE')
                    <button class="btn-cancel">Remove</button>
                </form>
            </article>
        @empty
            <p>No admins yet.</p>
        @endforelse

        <h2 class="mt-5">Add an admin</h2>
        <form class="service-row" method="post" action="{{ route('admin.admins.store') }}">
            @csrf
            <label>Name <input name="name" value="{{ old('name') }}" required></label>
            <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
            <label>Password <input type="password" name="password" minlength="8" required></label>
            <button class="btn-salon">Add admin</button>
        </form>
    </section>
@endsection
