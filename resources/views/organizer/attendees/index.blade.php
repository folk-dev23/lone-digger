@extends('layouts.app')
@section('content')
<div class="container py-5"><h1 class="h3">{{ $event->title }} Attendees</h1><div class="card p-3"><div class="table-responsive"><table class="table table-dark table-hover"><thead><tr><th>Name</th><th>Qty</th><th>Payment</th><th>Tickets</th></tr></thead><tbody>
@foreach($bookings as $booking)<tr><td>{{ $booking->user->name }}</td><td>{{ $booking->quantity }}</td><td>{{ $booking->payment_status->value }}</td><td>{{ $booking->tickets->count() }}</td></tr>@endforeach
</tbody></table></div>{{ $bookings->links() }}</div></div>
@endsection
