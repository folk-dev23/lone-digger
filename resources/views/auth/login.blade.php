@extends('layouts.app')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-5"><div class="card p-4">
    <h1 class="h3 mb-3">Login</h1>
    <form method="post" action="{{ route('login') }}">@csrf
        <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
        <input class="form-control mb-2" name="password" type="password" placeholder="Password" required>
        <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember"> Remember me</label>
        <button class="btn btn-primary w-100">Login</button>
    </form>
</div></div></div></div>
@endsection
