@extends('layouts.app')
@section('content')
<div class="container py-5"><div class="d-flex justify-content-between mb-3"><h1 class="h3">My Events</h1><a class="btn btn-primary" href="{{ route('organizer.events.create') }}">Create</a></div>
<div class="card p-3"><div class="table-responsive"><table class="table table-dark table-hover"><thead><tr><th>Title</th><th>Date</th><th>Tickets</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($events as $event)<tr><td>{{ $event->title }}</td><td>{{ $event->event_date->format('M d, Y') }}</td><td>{{ $event->available_tickets }}/{{ $event->total_tickets }}</td><td>{{ $event->status }}</td><td class="text-end"><a href="{{ route('organizer.events.attendees', $event) }}">Attendees</a> · <a href="{{ route('organizer.events.edit', $event) }}">Edit</a></td></tr>@endforeach
</tbody></table></div>{{ $events->links() }}</div></div>
@endsection
