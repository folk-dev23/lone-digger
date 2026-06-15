@extends('layouts.app')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-6"><div class="card p-4">
    <h1 class="h3 mb-3">Register</h1>
    <form method="post" action="{{ route('register') }}">@csrf
        <input class="form-control mb-2" name="name" placeholder="Name" required>
        <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
        <input class="form-control mb-2" name="phone" placeholder="Phone">
        <select class="form-select mb-2" name="role"><option value="customer">Customer</option><option value="organizer">Organizer</option></select>
        <input class="form-control mb-2" name="password" type="password" placeholder="Password" required>
        <input class="form-control mb-3" name="password_confirmation" type="password" placeholder="Confirm password" required>
        <button class="btn btn-primary w-100">Create account</button>
    </form>
</div></div></div></div>
@endsection
