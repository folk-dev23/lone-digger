@extends('layouts.app')
@section('content')
<div class="container py-5"><h1 class="h3 mb-3">Users</h1><div class="card p-3"><div class="table-responsive"><table class="table table-dark table-hover"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th></th></tr></thead><tbody>
@foreach($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td><td class="text-end"><a href="{{ route('admin.users.edit', $user) }}">Edit</a></td></tr>@endforeach
</tbody></table></div>{{ $users->links() }}</div></div>
@endsection
