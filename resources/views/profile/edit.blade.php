@extends('layouts.app')
@section('content')
<div class="container py-5"><div class="row g-4">
<div class="col-lg-7"><div class="card p-4"><h1 class="h3">Profile</h1>
<form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">@csrf @method('patch')
<input class="form-control mb-2" name="name" value="{{ old('name', $user->name) }}" required>
<input class="form-control mb-2" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Phone">
<input class="form-control mb-2" type="file" name="avatar">
<input class="form-control mb-2" type="password" name="password" placeholder="New password">
<input class="form-control mb-3" type="password" name="password_confirmation" placeholder="Confirm password">
<button class="btn btn-primary">Update profile</button></form></div></div>
<div class="col-lg-5"><div class="card p-4"><h2 class="h5">Delete Account</h2><form method="post" action="{{ route('profile.destroy') }}">@csrf @method('delete')<input class="form-control mb-3" type="password" name="password" placeholder="Password" required><button class="btn btn-outline-light">Delete</button></form></div></div>
</div></div>
@endsection
