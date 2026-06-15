@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h1 class="h3">Booking #{{ $booking->id }}</h1>
    <div class="row g-4">
        <div class="col-lg-6"><div class="card p-4">
            <h2 class="h5">{{ $booking->event->title }}</h2>
            <p class="ld-muted">{{ $booking->quantity }} tickets • ฿{{ number_format($booking->total_price) }}</p>
            <p>Status: {{ $booking->booking_status->value }} / {{ $booking->payment_status->value }}</p>
            @if($booking->tickets->isNotEmpty())
                @foreach($booking->tickets as $ticket)
                    <div class="border rounded p-3 mb-2"><strong>{{ $ticket->ticket_code }}</strong><br><img width="140" src="data:image/png;base64,{{ $ticket->qr_code }}" alt="QR"><br><a href="{{ route('tickets.download', $ticket) }}">Download PDF</a></div>
                @endforeach
            @endif
        </div></div>
        <div class="col-lg-6"><div class="card p-4">
            <h2 class="h5">Upload Payment Slip</h2>
            <form method="post" action="{{ route('payments.store', $booking) }}" enctype="multipart/form-data">@csrf
                <input class="form-control mb-2" type="file" name="slip_image" required>
                <input class="form-control mb-2" type="number" step="0.01" name="amount" value="{{ $booking->total_price }}" required>
                <input class="form-control mb-3" type="date" name="payment_date" value="{{ now()->toDateString() }}" required>
                <button class="btn btn-primary">Submit slip</button>
            </form>
        </div></div>
    </div>
</div>
@endsection
