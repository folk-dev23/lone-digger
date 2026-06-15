<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('organizer.events.index', [
            'events' => auth()->user()->organizedEvents()->with('category')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('organizer.events.form', [
            'event' => new Event(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(EventRequest $request)
    {
        $data = $request->validated();
        $data['organizer_id'] = $request->user()->id;
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(6));
        $data['available_tickets'] = $data['total_tickets'];

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('event-covers', 'public');
        }

        Event::create($data);

        return redirect()->route('organizer.events.index')->with('status', 'Event created.');
    }

    public function edit(Event $event): View
    {
        $this->authorizeEvent($event);

        return view('organizer.events.form', [
            'event' => $event,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(EventRequest $request, Event $event)
    {
        $this->authorizeEvent($event);
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('event-covers', 'public');
        }

        $sold = $event->total_tickets - $event->available_tickets;
        $data['available_tickets'] = max(0, $data['total_tickets'] - $sold);
        $event->update($data);

        return redirect()->route('organizer.events.index')->with('status', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $this->authorizeEvent($event);
        $event->delete();

        return back()->with('status', 'Event deleted.');
    }

    private function authorizeEvent(Event $event): void
    {
        abort_unless(auth()->user()->role === 'admin' || $event->organizer_id === auth()->id(), 403);
    }
}
