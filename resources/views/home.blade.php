@extends('layouts.app')

@section('content')
    <section class="container hero">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <h1>Your chair is ready when you are.</h1>
                <p class="lead">Choose your service and see the price and time it takes before you visit.</p>
                <a class="btn-salon" href="{{ route('services') }}">See services and prices</a>
            </div>
            <div class="col-lg-5">
                <div class="mirror">
                    <h2>Rate card</h2>
                    @include('partials.rates')
                </div>
            </div>
        </div>
    </section>

    <section class="steps">
        <div class="container">
            <h2>Booking takes three steps</h2>
            <ol class="row g-4">
                <li class="col-md-4">
                    <h3>Choose a service</h3>
                    <p>Compare price and duration.</p>
                </li>
                <li class="col-md-4">
                    <h3>Pick a free time</h3>
                    <p>Only open slots are shown.</p>
                </li>
                <li class="col-md-4">
                    <h3>Walk in on time</h3>
                    <p>Your slot is held for you.</p>
                </li>
            </ol>
        </div>
    </section>
@endsection
