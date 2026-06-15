@extends('layouts.app')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-lg-6"><div class="card p-4">
    <h1 class="h3">Book {{ $event->title }}</h1>
    <p class="ld-muted">฿{{ number_format($event->ticket_price) }} per ticket • {{ $event->available_tickets }} remaining</p>
    <form method="post" action="{{ route('bookings.store', $event) }}">@csrf
        <label class="form-label">Quantity</label>
        <input class="form-control mb-3" type="number" min="1" max="10" name="quantity" value="1" required>
        <button class="btn btn-primary w-100">Confirm booking</button>
    </form>
</div></div></div></div>
@endsection
