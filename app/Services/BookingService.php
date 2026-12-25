<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    /** Free start times ("H:i") for a service on a date. */
    public function freeSlots(Service $service, Carbon $date): array
    {
        $open = $date->copy()->setTimeFromTimeString(config('slotnest.open'));
        $close = $date->copy()->setTimeFromTimeString(config('slotnest.close'));

        $booked = $service->bookings()
            ->where('status', 'booked')
            ->where('starts_at', '<', $close)
            ->where('ends_at', '>', $open)
            ->get();

        $slots = [];

        for ($start = $open->copy(); ; $start->addMinutes($service->duration_minutes)) {
            $end = $start->copy()->addMinutes($service->duration_minutes);

            if ($end->gt($close)) {
                break;
            }

            $taken = $booked->contains(fn ($b) => $b->starts_at->lt($end) && $b->ends_at->gt($start));

            if (! $taken && $start->isFuture()) {
                $slots[] = $start->format('H:i');
            }
        }

        return $slots;
    }

    public function book(User $user, Service $service, Carbon $start): Booking
    {
        return DB::transaction(function () use ($user, $service, $start) {
            // Lock the service row so two people cannot book the same slot together
            $service = Service::whereKey($service->id)->lockForUpdate()->firstOrFail();

            if (! in_array($start->format('H:i'), $this->freeSlots($service, $start->copy()->startOfDay()), true)) {
                throw ValidationException::withMessages(['starts_at' => 'This slot is not available.']);
            }

            return Booking::create([
                'user_id' => $user->id,
                'service_id' => $service->id,
                'starts_at' => $start,
                'ends_at' => $start->copy()->addMinutes($service->duration_minutes),
                'status' => 'booked',
            ]);
        });
    }
}
