<div class="col-md-6 col-xl-3">
    <div class="card h-100 overflow-hidden">
        @if($event->cover_image)
            <img class="event-cover w-100" src="{{ asset('storage/'.$event->cover_image) }}" alt="{{ $event->title }}">
        @else
            <div class="event-cover"></div>
        @endif
        <div class="card-body d-flex flex-column">
            <span class="small ld-muted">{{ $event->category->name ?? 'Event' }} • {{ $event->event_date->format('M d, Y') }}</span>
            <h3 class="h5 mt-2">{{ $event->title }}</h3>
            <p class="ld-muted small">{{ $event->location }}</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
                <strong>฿{{ number_format($event->ticket_price) }}</strong>
                <a class="btn btn-primary btn-sm" href="{{ route('events.show', $event) }}">Details</a>
            </div>
        </div>
    </div>
</div>
