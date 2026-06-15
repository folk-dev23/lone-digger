@extends('layouts.app')
@section('content')
<section class="hero">
    <div class="container pb-5">
        <div class="col-lg-7">
            <span class="badge badge-soft mb-3">Bangkok nights, global energy</span>
            <h1 class="display-3 fw-bold">Lone Digger</h1>
            <p class="lead ld-muted">Book club nights, concerts, underground sessions, and private parties with QR tickets built in.</p>
            <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg">Explore Events</a>
        </div>
    </div>
</section>
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h3">Upcoming Events</h2><a href="{{ route('events.index') }}">View all</a></div>
    <div class="row g-4">
        @foreach($upcomingEvents as $event)
            @include('partials.event-card', ['event' => $event])
        @endforeach
    </div>
</section>
<section class="container py-4">
    <h2 class="h3 mb-3">Popular Events</h2>
    <div class="row g-4">
        @foreach($popularEvents as $event)
            @include('partials.event-card', ['event' => $event])
        @endforeach
    </div>
</section>
<section class="container py-5">
    <h2 class="h3 mb-3">Categories</h2>
    <div class="d-flex flex-wrap gap-2">
        @foreach($categories as $category)
            <a class="btn btn-outline-light" href="{{ route('events.index', ['category' => $category->id]) }}">{{ $category->name }} <span class="ld-muted">{{ $category->events_count }}</span></a>
        @endforeach
    </div>
</section>
@endsection
