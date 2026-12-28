<div style="font-family:Arial,sans-serif;max-width:480px;color:#1e1726">
    <h2 style="color:#3b1f4e">Your booking is confirmed</h2>
    <p>Hi {{ $booking->user->name }},</p>
    <p>
        <strong>{{ $booking->service->name }}</strong><br>
        {{ $booking->starts_at->format('D, d M Y · h:i A') }}<br>
        {{ $booking->service->duration_minutes }} min · ₹{{ number_format($booking->service->price) }}
    </p>
    <p>SlotNest Salon</p>
</div>
