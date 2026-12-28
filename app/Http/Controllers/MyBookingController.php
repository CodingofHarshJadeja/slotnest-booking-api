<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class MyBookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with('service')
            ->where('user_id', $request->user()->id)
            ->latest('starts_at')
            ->paginate(10);

        return view('bookings', ['bookings' => $bookings]);
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);
        abort_unless($booking->status === 'booked' && $booking->starts_at->isFuture(), 422, 'This booking cannot be cancelled.');

        $booking->update(['status' => 'cancelled']);

        return back()->with('status', 'Booking cancelled.');
    }
}
