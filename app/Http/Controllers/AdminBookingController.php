<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'status' => ['nullable', 'in:booked,cancelled,completed,no_show'],
            'customer' => ['nullable', 'string', 'max:100'],
        ]);

        $bookings = Booking::with('service', 'user')
            ->when($filters['date'] ?? null, fn($q, $date) => $q->whereDate('starts_at', $date))
            ->when($filters['status'] ?? null, fn($q, $status) => $q->where('status', $status))
            ->when($filters['customer'] ?? null, fn($q, $name) => $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$name}%")))
            ->latest('starts_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bookings', ['bookings' => $bookings, 'filters' => $filters]);
    }

    public function mark(Request $request, Booking $booking)
    {
        $data = $request->validate(['status' => ['required', 'in:completed,no_show']]);

        abort_unless($booking->status === 'booked' && ! $booking->starts_at->isFuture(), 422, 'This booking cannot be marked yet.');

        $booking->update($data);

        return back()->with('status', 'Booking updated.');
    }

    public function create()
    {
        return view('admin.walkin', ['services' => Service::where('is_active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request, BookingService $bookings)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'service_id' => ['required', 'exists:services,id'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
        ]);

        $service = Service::where('is_active', true)->findOrFail($data['service_id']);

        // If the slot is taken, the transaction also undoes the new customer
        DB::transaction(function () use ($data, $service, $bookings) {
            $customer = User::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => Str::random(32)]
            );

            $bookings->book($customer, $service, Carbon::parse($data['date'] . ' ' . $data['time']));
        });

        return redirect()->route('admin.bookings')->with('status', 'Walk-in booking added.');
    }
}
