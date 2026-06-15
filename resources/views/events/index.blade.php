@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h1 class="h2 mb-4">Events</h1>
    <form class="row g-2 mb-4">
        <div class="col-md-5"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search events"></div>
        <div class="col-md-3"><select class="form-select" name="category"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><select class="form-select" name="sort"><option value="date">Soonest</option><option value="latest" @selected(request('sort') === 'latest')>Latest</option></select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
    </form>
    <div class="row g-4">@foreach($events as $event) @include('partials.event-card', ['event' => $event]) @endforeach</div>
    <div class="mt-4">{{ $events->links() }}</div>
</div>
@endsection
