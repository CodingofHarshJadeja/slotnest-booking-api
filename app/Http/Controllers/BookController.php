<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BookController extends Controller
{
    public function show(Service $service)
    {
        abort_unless($service->is_active, 404);
        abort_if(auth()->user()->isAdmin(), 403, 'Admins cannot book. Use a customer account.');

        return view('book', ['service' => $service]);
    }

    public function store(Request $request, Service $service, BookingService $bookings)
    {
        abort_unless($service->is_active, 404);
        abort_if(auth()->user()->isAdmin(), 403, 'Admins cannot book. Use a customer account.');

        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:' . today()->addDays(30)->toDateString()],
            'time' => ['required', 'date_format:H:i'],
        ]);

        // Same service class as the API, so double booking is blocked in one place
        $booking = $bookings->book($request->user(), $service, Carbon::parse($data['date'] . ' ' . $data['time']));

        return redirect()->route('bookings')
            ->with('status', "Booked: {$service->name} on {$booking->starts_at->format('d M, h:i A')}.");
    }
}
