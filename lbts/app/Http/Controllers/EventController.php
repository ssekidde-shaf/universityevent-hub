<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the events.
     */
    public function index()
    {
        $events = Event::orderBy('date', 'asc')->get();
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create()
    {
        $organizerTypes = (new Event())->getOrganizerTypes();
        $eventTypes = (new Event())->getEventTypes();

        return view('admin.events.create', compact('organizerTypes', 'eventTypes'));
    }

    /**
     * Store a newly created event in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'venue' => 'required|string|max:255',
            'organizer' => 'required|string|max:255',
            'organizer_type' => 'required|string',
            'event_type' => 'required|string',
            'target_audience' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer|min:1',
        ]);

        Event::create($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully!');
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event)
    {
        $organizerTypes = (new Event())->getOrganizerTypes();
        $eventTypes = (new Event())->getEventTypes();

        return view('admin.events.edit', compact('event', 'organizerTypes', 'eventTypes'));
    }

    /**
     * Update the specified event in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'venue' => 'required|string|max:255',
            'organizer' => 'required|string|max:255',
            'organizer_type' => 'required|string',
            'event_type' => 'required|string',
            'target_audience' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer|min:1',
        ]);

        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified event from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event deleted successfully!');
    }
}
