@extends('layouts.app')

@section('title', 'Manage services | SlotNest Salon')

@section('content')
    <section class="container page">
        <h1>Services</h1>
        <p><a href="{{ route('admin.dashboard') }}">Back to dashboard</a></p>
        @foreach ($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach

        @foreach ($services->concat([new \App\Models\Service(['is_active' => true])]) as $service)
            <form class="service-row" method="post"
                action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
                @csrf
                @if ($service->exists)
                    @method('PATCH')
                @endif
                <label>Name <input name="name" value="{{ $service->name }}" required></label>
                <label>Minutes <input type="number" name="duration_minutes" value="{{ $service->duration_minutes }}"
                        min="15" max="240" required></label>
                <label>Price (₹) <input type="number" name="price" value="{{ $service->price }}" min="0"
                        step="0.01" required></label>
                <label><input type="checkbox" name="is_active" value="1" @checked($service->is_active)> Active</label>
                <button class="btn-salon">{{ $service->exists ? 'Save' : 'Add service' }}</button>
            </form>
        @endforeach
    </section>
@endsection
