<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->published()
            ->with('category')
            ->when($request->search, fn ($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($request->category, fn ($query, $category) => $query->where('category_id', $category))
            ->orderBy('event_date', $request->sort === 'latest' ? 'desc' : 'asc')
            ->paginate(12)
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Event $event): View
    {
        abort_unless($event->status === 'published' || auth()->id() === $event->organizer_id, 404);

        return view('events.show', [
            'event' => $event->load(['category', 'organizer']),
        ]);
    }
}
