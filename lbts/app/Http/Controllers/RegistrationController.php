<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Show the form for creating a new registration.
     */
    public function create()
    {
        $events = Event::where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->get();

        return view('register-event', compact('events'));
    }

    /**
     * Store a newly created registration in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'full_name' => 'required|string|max:255',
            'student_number' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
        ]);

        // Check if event has capacity
        $event = Event::find($validated['event_id']);
        if (!$event->hasAvailableCapacity()) {
            return back()->withErrors([
                'event_id' => 'This event has reached its capacity. Please choose another event.'
            ])->withInput();
        }

        Registration::create($validated);

        return redirect()->route('home')
            ->with('success', 'You have successfully registered for the event!');
    }

    /**
     * Display a listing of registrations for admin.
     */
    public function index()
    {
        $registrations = Registration::with('event')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.registrations.index', compact('registrations'));
    }

    /**
     * Remove the specified registration from storage.
     */
    public function destroy(Registration $registration)
    {
        $registration->delete();

        return redirect()->route('admin.registrations.index')
            ->with('success', 'Registration deleted successfully!');
    }
}
