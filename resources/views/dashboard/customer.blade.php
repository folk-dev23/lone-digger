@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h1 class="h3 mb-4">Customer Dashboard</h1>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card stat p-3"><span class="ld-muted">Total Bookings</span><strong class="h3">{{ $totalBookings }}</strong></div></div>
        <div class="col-md-4"><div class="card stat p-3"><span class="ld-muted">Approved Tickets</span><strong class="h3">{{ $approvedTickets }}</strong></div></div>
        <div class="col-md-4"><div class="card stat p-3"><span class="ld-muted">Pending Payments</span><strong class="h3">{{ $pendingPayments }}</strong></div></div>
    </div>
    <div class="card p-3"><h2 class="h5">Booking History</h2><div class="table-responsive"><table class="table table-dark table-hover"><thead><tr><th>Event</th><th>Qty</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
        @foreach($bookings as $booking)<tr><td>{{ $booking->event->title }}</td><td>{{ $booking->quantity }}</td><td>฿{{ number_format($booking->total_price) }}</td><td>{{ $booking->payment_status->value }}</td><td><a href="{{ route('bookings.show', $booking) }}">View</a></td></tr>@endforeach
    </tbody></table></div>{{ $bookings->links() }}</div>
</div>
@endsection
