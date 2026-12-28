<?php

namespace App\Models;

use App\Mail\BookingConfirmed;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Mail;

class Booking extends Model
{
    protected $fillable = ['user_id', 'service_id', 'starts_at', 'ends_at', 'status'];

    protected static function booted(): void
    {
        // Runs for website, walk-in and API bookings; waits until the transaction is saved
        static::created(function (Booking $booking) {
            Mail::to($booking->user->email)->queue((new BookingConfirmed($booking))->afterCommit());
        });
    }

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
