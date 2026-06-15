@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h1 class="h3 mb-4">Admin Dashboard</h1>
    <div class="d-flex flex-wrap gap-2 mb-4"><a class="btn btn-outline-light" href="{{ route('admin.users.index') }}">Users</a><a class="btn btn-outline-light" href="{{ route('admin.categories.index') }}">Categories</a><a class="btn btn-outline-light" href="{{ route('admin.payments.index') }}">Payments</a></div>
    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card stat p-3"><span class="ld-muted">Users</span><strong class="h3">{{ $users }}</strong></div></div>
        <div class="col-md-4"><div class="card stat p-3"><span class="ld-muted">Events</span><strong class="h3">{{ $events }}</strong></div></div>
        <div class="col-md-4"><div class="card stat p-3"><span class="ld-muted">Bookings</span><strong class="h3">{{ $bookings }}</strong></div></div>
    </div>
    <div class="card p-3"><h2 class="h5">Recent Payments</h2>@include('partials.payments-table', ['payments' => $payments])</div>
</div>
@endsection
