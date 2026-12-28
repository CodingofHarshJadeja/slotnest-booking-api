@extends('layouts.app')

@section('title', 'Book '.$service->name.' | SlotNest Salon')

@section('content')
<section class="container page">
    <form class="card-form" method="post" action="{{ route('book.store', $service) }}">
        @csrf
        <h1>{{ $service->name }}</h1>
        <p>{{ $service->duration_minutes }} min · ₹{{ number_format($service->price) }}</p>
        @foreach ($errors->all() as $error) <p class="error">{{ $error }}</p> @endforeach

        <label>Date
            <input type="date" id="date" name="date" value="{{ old('date', today()->toDateString()) }}"
                min="{{ today()->toDateString() }}" max="{{ today()->addDays(30)->toDateString() }}" required>
        </label>

        <fieldset>
            <legend>Free times</legend>
            <div id="slots" class="slots" aria-live="polite"></div>
        </fieldset>

        <button class="btn-salon" id="confirm" disabled>Confirm booking</button>
    </form>
</section>

<script>
    const date = document.getElementById('date');
    const box = document.getElementById('slots');
    const confirmButton = document.getElementById('confirm');
    const url = @json(url("/api/services/{$service->id}/slots"));

    async function loadSlots() {
        const chosen = date.value;
        confirmButton.disabled = true;
        box.textContent = 'Loading…';

        try {
            const response = await fetch(`${url}?date=${chosen}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error();
            const { slots } = await response.json();
            if (chosen !== date.value) return;

            box.textContent = slots.length ? '' : 'No free times on this date. Try another day.';
            slots.forEach(time => {
                box.insertAdjacentHTML('beforeend', `<label><input type="radio" name="time" value="${time}" required><span>${time}</span></label>`);
            });
        } catch {
            box.textContent = 'Could not load times. Pick the date again.';
        }
    }

    date.addEventListener('change', loadSlots);
    box.addEventListener('change', () => confirmButton.disabled = false);
    loadSlots();
</script>
@endsection
