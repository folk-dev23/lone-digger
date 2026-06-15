@extends('layouts.app')
@section('content')
<div class="container py-5"><div class="card p-4"><h1 class="h3">{{ $category->exists ? 'Edit Category' : 'Create Category' }}</h1>
<form method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">@csrf @if($category->exists) @method('put') @endif
<input class="form-control mb-3" name="name" value="{{ old('name', $category->name) }}" required><button class="btn btn-primary">Save</button></form></div></div>
@endsection
