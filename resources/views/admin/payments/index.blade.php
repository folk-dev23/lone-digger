@extends('layouts.app')
@section('content')
<div class="container py-5"><h1 class="h3 mb-3">Payments</h1><div class="card p-3">@include('partials.payments-table', ['payments' => $payments]){{ $payments->links() }}</div></div>
@endsection
