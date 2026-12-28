@extends('layouts.app')

@section('title', 'My Bookings | SlotNest Salon')

@section('content')
    <section class="container page narrow">
        <h1>My bookings</h1>

        @forelse ($bookings as $booking)
            @php
                $open = $booking->status === 'booked' && $booking->starts_at->isFuture();
                $label = match ($booking->status) {
                    'cancelled' => 'Cancelled',
                    'completed' => 'Completed',
                    'no_show' => 'Missed',
                    default => $open ? 'Upcoming' : 'Past',
                };
            @endphp
            <article class="booking">
                <div>
                    <h2>{{ $booking->service->name }}</h2>
                    <p>{{ $booking->starts_at->format('D, d M Y · h:i A') }}</p>
                    <span class="badge-{{ strtolower($label) }}">{{ $label }}</span>
                </div>
                @if ($open)
                    <form method="post" action="{{ route('bookings.cancel', $booking) }}" data-confirm="Cancel this booking?">
                        @csrf
                        @method('PATCH')
                        <button class="btn-cancel">Cancel booking</button>
                    </form>
                @endif
            </article>
        @empty
            <p>You have no bookings yet. <a href="{{ route('services') }}">Choose a service</a></p>
        @endforelse

        {{ $bookings->links('pagination::simple-bootstrap-5') }}
    </section>
@endsection
