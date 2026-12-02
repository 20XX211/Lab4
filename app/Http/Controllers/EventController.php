<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Display all events
    public function index(Request $request)
    {
        $query = Event::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query->latest()->paginate(10)->withQueryString();

        return view('events.index', compact('events'));
    }

    // Show the create form
    public function create()
    {
        return view('events.create');
    }

    // Save a new event
    public function store(StoreEventRequest $request)
    {
        Event::create($request->validated());

        return redirect()->route('events.index')
            ->with('success', 'Event created successfully.');
    }

    // Display one event
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    // Show the edit form
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    // Update an event
    public function update(UpdateEventRequest $request, Event $event)
    {
        $event->update($request->validated());

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully.');
    }

    // Delete an event
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }
}
