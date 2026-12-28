<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $upcoming = Booking::where('status', 'booked')->where('starts_at', '>', now());

        $month = Booking::where('status', 'completed')
            ->whereBetween('starts_at', [now()->startOfMonth(), now()->endOfMonth()]);

        return view('admin.dashboard', [
            'completed' => (clone $month)->count(),
            // Uses today's service price; the booking does not store its own price
            'earnings' => $month->join('services', 'services.id', '=', 'bookings.service_id')->sum('services.price'),
            'today' => Booking::where('status', 'booked')->whereDate('starts_at', today())->count(),
            'total' => (clone $upcoming)->count(),
            'active' => Service::where('is_active', true)->count(),
            'bookings' => $upcoming->with('service', 'user')->orderBy('starts_at')->paginate(15),
        ]);
    }

    public function cancel(Booking $booking)
    {
        abort_unless($booking->status === 'booked' && $booking->starts_at->isFuture(), 422, 'This booking cannot be cancelled.');

        $booking->update(['status' => 'cancelled']);

        return back()->with('status', 'Booking cancelled.');
    }

    public function services()
    {
        return view('admin.services', ['services' => Service::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));

        return back()->with('status', 'Service added.');
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request));

        return back()->with('status', 'Service saved.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:240'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999'],
        ]);

        return $data + ['is_active' => $request->boolean('is_active')];
    }
}
