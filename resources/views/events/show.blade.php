@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7">
            @if($event->cover_image)<img class="event-cover w-100 rounded" src="{{ asset('storage/'.$event->cover_image) }}" alt="{{ $event->title }}">@else<div class="event-cover rounded"></div>@endif
            <h1 class="mt-4">{{ $event->title }}</h1>
            <p class="ld-muted">{{ $event->description }}</p>
        </div>
        <aside class="col-lg-5">
            <div class="card p-4">
                <span class="badge badge-soft align-self-start">{{ $event->category->name }}</span>
                <p class="mt-3 mb-1"><strong>Date:</strong> {{ $event->event_date->format('M d, Y') }}</p>
                <p class="mb-1"><strong>Time:</strong> {{ $event->start_time->format('H:i') }} - {{ $event->end_time->format('H:i') }}</p>
                <p class="mb-1"><strong>Location:</strong> {{ $event->location }}</p>
                <p class="mb-1"><strong>Remaining:</strong> {{ $event->available_tickets }} tickets</p>
                <p class="h3 mt-3">฿{{ number_format($event->ticket_price) }}</p>
                <a class="btn btn-primary btn-lg mt-2" href="{{ route('bookings.create', $event) }}">Buy Ticket</a>
            </div>
        </aside>
    </div>
</div>
@endsection
