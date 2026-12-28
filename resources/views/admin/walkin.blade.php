@extends('layouts.app')

@section('title', 'Walk-in booking | SlotNest Salon')

@section('content')
<section class="container page">
    <form class="card-form" method="post" action="{{ route('admin.walkin.store') }}">
        @csrf
        <h1>Walk-in booking</h1>
        @foreach ($errors->all() as $error) <p class="error">{{ $error }}</p> @endforeach
        <label>Customer name <input name="name" value="{{ old('name') }}" required></label>
        <label>Customer email <input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Service
            <select name="service_id" id="service" class="form-select">
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Date <input type="date" name="date" id="date" value="{{ old('date', today()->toDateString()) }}" min="{{ today()->toDateString() }}" required></label>
        <label>Free time <select name="time" id="time" class="form-select" required></select></label>
        <button class="btn-salon">Book for customer</button>
    </form>
</section>

<script>
    const service = document.getElementById('service');
    const date = document.getElementById('date');
    const time = document.getElementById('time');
    const base = @json(url('/api/services'));
    let latest = 0;

    async function loadTimes() {
        const current = ++latest;
        time.replaceChildren();

        try {
            const response = await fetch(`${base}/${service.value}/slots?date=${date.value}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error();
            const { slots } = await response.json();
            if (current !== latest) return;

            slots.forEach(slot => time.add(new Option(slot, slot)));
            if (!slots.length) time.add(new Option('No free times', ''));
        } catch {
            time.add(new Option('Could not load times', ''));
        }
    }

    service.addEventListener('change', loadTimes);
    date.addEventListener('change', loadTimes);
    loadTimes();
</script>
@endsection
