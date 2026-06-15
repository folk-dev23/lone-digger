@extends('layouts.app')
@section('content')
<div class="container py-5"><div class="card p-4">
<h1 class="h3">{{ $event->exists ? 'Edit Event' : 'Create Event' }}</h1>
<form method="post" enctype="multipart/form-data" action="{{ $event->exists ? route('organizer.events.update', $event) : route('organizer.events.store') }}">@csrf @if($event->exists) @method('put') @endif
<div class="row g-3">
<div class="col-md-8"><input class="form-control" name="title" value="{{ old('title', $event->title) }}" placeholder="Title" required></div>
<div class="col-md-4"><select class="form-select" name="category_id">@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $event->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
<div class="col-12"><textarea class="form-control" name="description" rows="5" placeholder="Description" required>{{ old('description', $event->description) }}</textarea></div>
<div class="col-md-6"><input class="form-control" name="location" value="{{ old('location', $event->location) }}" placeholder="Location" required></div>
<div class="col-md-3"><input class="form-control" type="date" name="event_date" value="{{ old('event_date', optional($event->event_date)->toDateString()) }}" required></div>
<div class="col-md-3"><select class="form-select" name="status"><option value="draft">Draft</option><option value="published" @selected(old('status', $event->status) === 'published')>Published</option><option value="cancelled" @selected(old('status', $event->status) === 'cancelled')>Cancelled</option></select></div>
<div class="col-md-3"><input class="form-control" type="time" name="start_time" value="{{ old('start_time', '20:00') }}" required></div>
<div class="col-md-3"><input class="form-control" type="time" name="end_time" value="{{ old('end_time', '02:00') }}" required></div>
<div class="col-md-3"><input class="form-control" type="number" step="0.01" name="ticket_price" value="{{ old('ticket_price', $event->ticket_price) }}" placeholder="Price" required></div>
<div class="col-md-3"><input class="form-control" type="number" name="total_tickets" value="{{ old('total_tickets', $event->total_tickets) }}" placeholder="Tickets" required></div>
<div class="col-12"><input class="form-control" type="file" name="cover_image"></div>
</div><button class="btn btn-primary mt-3">Save</button></form></div></div>
@endsection
