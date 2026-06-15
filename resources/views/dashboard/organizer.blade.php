@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4"><h1 class="h3">Organizer Dashboard</h1><a class="btn btn-primary" href="{{ route('organizer.events.create') }}">Create Event</a></div>
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card stat p-3"><span class="ld-muted">Total Events</span><strong class="h3">{{ $totalEvents }}</strong></div></div>
        <div class="col-md-3"><div class="card stat p-3"><span class="ld-muted">Revenue</span><strong class="h3">฿{{ number_format($totalRevenue) }}</strong></div></div>
        <div class="col-md-3"><div class="card stat p-3"><span class="ld-muted">Attendees</span><strong class="h3">{{ $totalAttendees }}</strong></div></div>
        <div class="col-md-3"><div class="card stat p-3"><span class="ld-muted">Pending</span><strong class="h3">{{ $pendingPayments }}</strong></div></div>
    </div>
    <div class="row g-4"><div class="col-lg-6"><div class="card p-3"><canvas id="revenueChart"></canvas></div></div><div class="col-lg-6"><div class="card p-3"><canvas id="salesChart"></canvas></div></div></div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    new Chart(document.getElementById('revenueChart'), {type:'line', data:{labels:@json($revenueLabels), datasets:[{label:'Revenue', data:@json($revenueData), borderColor:'#8b5cf6'}]}});
    new Chart(document.getElementById('salesChart'), {type:'bar', data:{labels:@json($salesLabels), datasets:[{label:'Tickets', data:@json($salesData), backgroundColor:'#f43f5e'}]}});
});
</script>
@endsection
