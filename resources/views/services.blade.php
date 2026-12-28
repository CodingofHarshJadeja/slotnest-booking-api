@extends('layouts.app')

@section('title', 'Services | SlotNest Salon')

@section('content')
    <section class="container page narrow">
        <h1>Services and prices</h1>
        <p class="lead">Every price is for one visit.</p>
        @include('partials.rates')
    </section>
@endsection
