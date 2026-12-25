<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ServiceController extends Controller
{
    public function index()
    {
        return Service::where('is_active', true)->orderBy('name')->get();
    }

    public function slots(Request $request, Service $service, BookingService $bookings)
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        abort_unless($service->is_active, 404);

        return [
            'date' => $data['date'],
            'slots' => $bookings->freeSlots($service, Carbon::parse($data['date'])),
        ];
    }

    public function store(Request $request)
    {
        $service = Service::create($request->validate($this->rules('required')));

        return response()->json($service, 201);
    }

    public function update(Request $request, Service $service)
    {
        $service->update($request->validate($this->rules('sometimes')));

        return $service;
    }

    private function rules(string $presence): array
    {
        return [
            'name' => [$presence, 'string', 'max:100'],
            'duration_minutes' => [$presence, 'integer', 'min:15', 'max:240'],
            'price' => [$presence, 'numeric', 'min:0', 'max:999999'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
