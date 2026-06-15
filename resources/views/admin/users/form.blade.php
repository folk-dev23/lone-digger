@extends('layouts.app')
@section('content')
<div class="container py-5"><div class="card p-4"><h1 class="h3">Edit User</h1>
<form method="post" action="{{ route('admin.users.update', $user) }}">@csrf @method('put')
<input class="form-control mb-2" name="name" value="{{ old('name', $user->name) }}" required>
<input class="form-control mb-2" name="phone" value="{{ old('phone', $user->phone) }}">
<select class="form-select mb-3" name="role"><option value="customer" @selected($user->role === 'customer')>Customer</option><option value="organizer" @selected($user->role === 'organizer')>Organizer</option><option value="admin" @selected($user->role === 'admin')>Admin</option></select>
<button class="btn btn-primary">Save</button></form></div></div>
@endsection
