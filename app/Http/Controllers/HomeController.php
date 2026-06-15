<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'upcomingEvents' => Event::published()->with('category')->orderBy('event_date')->take(8)->get(),
            'popularEvents' => Event::published()->withCount('bookings')->orderByDesc('bookings_count')->take(6)->get(),
            'categories' => Category::withCount('events')->orderBy('name')->get(),
        ]);
    }
}
