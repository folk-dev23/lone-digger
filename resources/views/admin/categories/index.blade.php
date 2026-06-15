@extends('layouts.app')
@section('content')
<div class="container py-5"><div class="d-flex justify-content-between mb-3"><h1 class="h3">Categories</h1><a class="btn btn-primary" href="{{ route('admin.categories.create') }}">Create</a></div>
<div class="card p-3"><table class="table table-dark table-hover"><thead><tr><th>Name</th><th>Events</th><th></th></tr></thead><tbody>@foreach($categories as $category)<tr><td>{{ $category->name }}</td><td>{{ $category->events_count }}</td><td class="text-end"><a href="{{ route('admin.categories.edit', $category) }}">Edit</a></td></tr>@endforeach</tbody></table>{{ $categories->links() }}</div></div>
@endsection
