<ul class="rates">
    @forelse ($services as $service)
        <li>
            <span>{{ $service->name }}<small>{{ $service->duration_minutes }} min</small></span>
            <i></i>
            <b>₹{{ number_format($service->price) }}</b>
            @unless (auth()->user()?->isAdmin())
                <a class="book-link" href="{{ route('book', $service) }}" aria-label="Book {{ $service->name }}">Book</a>
            @endunless
        </li>
    @empty
        <li>Services will be listed here soon.</li>
    @endforelse
</ul>
