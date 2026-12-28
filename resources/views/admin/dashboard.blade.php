@extends('layouts.app')

@section('title', 'Admin | SlotNest Salon')

@section('content')
    <section class="container page">
        <h1>Dashboard</h1>
        <p><a href="{{ route('admin.services') }}">Manage services</a>
            · <a href="{{ route('admin.bookings') }}">All bookings</a>
            · <a href="{{ route('admin.walkin') }}">Walk-in booking</a>
            @if (auth()->user()->isSuperAdmin())
                · <a href="{{ route('admin.admins') }}">Manage admins</a>
            @endif
        </p>

        <div class="stats">
            <p><b>{{ $today }}</b> bookings today</p>
            <p><b>{{ $total }}</b> upcoming</p>
            <p><b>{{ $active }}</b> active services</p>
            <p><b>{{ $completed }}</b> completed this month</p>
            <p><b>₹{{ number_format($earnings) }}</b> earned this month</p>
        </div>

        <h2>Upcoming bookings</h2>
        @forelse ($bookings as $booking)
            <article class="booking">
                <div>
                    <h2>{{ $booking->service->name }} · {{ $booking->user->name }}</h2>
                    <p>{{ $booking->starts_at->format('D, d M Y · h:i A') }} · {{ $booking->user->email }}</p>
                </div>
                <form method="post" action="{{ route('admin.bookings.cancel', $booking) }}"
                    data-confirm="Cancel this booking?">
                    @csrf
                    @method('PATCH')
                    <button class="btn-cancel">Cancel booking</button>
                </form>
            </article>
        @empty
            <p>No upcoming bookings.</p>
        @endforelse

        {{ $bookings->links('pagination::simple-bootstrap-5') }}
    </section>
@endsection
