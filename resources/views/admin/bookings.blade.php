@extends('layouts.app')

@section('title', 'All bookings | SlotNest Salon')

@section('content')
    <section class="container page">
        <h1>All bookings</h1>
        <p><a href="{{ route('admin.dashboard') }}">Back to dashboard</a></p>

        <form class="service-row" method="get">
            <label>Date <input type="date" name="date" value="{{ $filters['date'] ?? '' }}"></label>
            <label>Status
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="booked" @selected(($filters['status'] ?? '') === 'booked')>Booked</option>
                    <option value="cancelled" @selected(($filters['status'] ?? '') === 'cancelled')>Cancelled</option>
                    <option value="completed" @selected(($filters['status'] ?? '') === 'completed')>Completed</option>
                    <option value="no_show" @selected(($filters['status'] ?? '') === 'no_show')>No-show</option>
                </select>
            </label>
            <label>Customer <input name="customer" value="{{ $filters['customer'] ?? '' }}"></label>
            <button class="btn-salon">Filter</button>
            <a href="{{ route('admin.bookings') }}">Clear</a>
        </form>

        @forelse ($bookings as $booking)
            <article class="booking">
                <div>
                    <h2>{{ $booking->service->name }} · {{ $booking->user->name }}</h2>
                    <p>{{ $booking->starts_at->format('D, d M Y · h:i A') }} · {{ $booking->user->email }}</p>
                </div>
                <span class="badge-{{ $booking->status }}">{{ ucfirst(str_replace('_', '-', $booking->status)) }}</span>
                @if ($booking->status === 'booked' && !$booking->starts_at->isFuture())
                    <form class="d-flex gap-2" method="post" action="{{ route('admin.bookings.status', $booking) }}">
                        @csrf
                        @method('PATCH')
                        <button class="btn-done" name="status" value="completed">Completed</button>
                        <button class="btn-cancel" name="status" value="no_show">No-show</button>
                    </form>
                @endif
            </article>
        @empty
            <p class="mt-3">No bookings match.</p>
        @endforelse

        {{ $bookings->links('pagination::simple-bootstrap-5') }}
    </section>
@endsection
