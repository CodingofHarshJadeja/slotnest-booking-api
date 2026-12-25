<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    // Customers see their own bookings, admin sees all
    public function index(Request $request)
    {
        $user = $request->user();

        return Booking::with('service:id,name', 'user:id,name')
            ->when(! $user->isAdmin(), fn($q) => $q->where('user_id', $user->id))
            ->latest('starts_at')
            ->paginate(20);
    }

    public function store(Request $request, BookingService $bookings)
    {
        $data = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'starts_at' => ['required', 'date_format:Y-m-d H:i', 'after:now'],
        ]);

        $service = Service::where('is_active', true)->findOrFail($data['service_id']);

        $booking = $bookings->book($request->user(), $service, Carbon::parse($data['starts_at']));

        return response()->json($booking, 201);
    }

    public function cancel(Request $request, Booking $booking)
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $booking->user_id === $user->id, 403);
        abort_unless($booking->status === 'booked' && $booking->starts_at->isFuture(), 422, 'This booking cannot be cancelled.');

        $booking->update(['status' => 'cancelled']);

        return $booking;
    }
}
