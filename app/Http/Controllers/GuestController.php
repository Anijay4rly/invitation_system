<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\Event;

class GuestController extends Controller
{
    /**
     * Display a listing of the guests.
     */
    public function index()
    {
        $guests = Guest::with('event')->orderBy('created_at', 'desc')->get();
        return view('guests.index', compact('guests'));
    }

    /**
     * Show the form for creating a new guest.
     */
    public function create()
    {
        $events = Event::orderBy('event_date', 'desc')->get();
        return view('guests.create', compact('events'));
    }

    /**
     * Store a newly created guest in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'gender'          => 'nullable|in:Male,Female',
            'event_id'        => 'required|exists:events,id',
            'invitation_type' => 'required|in:single,double',
            'qr_code'         => 'nullable|string|max:255'
        ]);

        // Generate a unique token if qr_code is empty (optional but recommended)
        if (empty($validated['qr_code'])) {
            $validated['qr_code'] = bin2hex(random_bytes(10));
        }

        Guest::create($validated);
        return redirect()->route('guests.index')->with('success', 'Guest added!');
    }

    /**
     * Show the form for editing the specified guest.
     */
    public function edit(Guest $guest)
    {
        $events = Event::orderBy('event_date', 'desc')->get();
        return view('guests.edit', compact('guest', 'events'));
    }

    /**
     * Update the specified guest in storage.
     */
    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'gender'          => 'nullable|in:Male,Female',
            'event_id'        => 'required|exists:events,id',
            'invitation_type' => 'required|in:single,double',
            'qr_code'         => 'nullable|string|max:255'
        ]);

        $guest->update($validated);
        return redirect()->route('guests.index')->with('success', 'Guest updated!');
    }

    /**
     * Remove the specified guest from storage.
     */
    public function destroy(Guest $guest)
    {
        $guest->delete();
        return redirect()->route('guests.index')->with('success', 'Guest deleted!');
    }

    /**
     * Mark guest as attended via AJAX.
     */
    public function markAttended(Guest $guest)
    {
        $guest->update(['status' => 'attended']);
        return response()->json(['success' => true, 'message' => 'Guest marked attended']);
    }

    /**
     * Show the event selection page for card generation.
     */
    public function selectEvent()
    {
        $events = Event::orderBy('event_date', 'desc')->get();
        return view('guests.select-event', compact('events'));
    }

    /**
     * Dedicated Search Method for Invitation Cards.
     * This separates card searching from the general guest list.
     */
    public function searchGuest(Request $request)
    {
        $searchTerm = $request->input('search');

        $guests = Guest::with(['event.contacts'])
            ->when($searchTerm, function ($query, $searchTerm) {
                return $query->where('name', 'LIKE', "%{$searchTerm}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('guests.generate_cards', compact('guests'));
    }

    /**
     * Default card generation view (Page 1).
     */
    public function generateCards()
    {
        $guests = Guest::with(['event.contacts'])
            ->latest()
            ->paginate(10);

        return view('guests.generate_cards', compact('guests'));
    }

    /**
     * Public landing page for the scanned QR Code.
     */
    public function invitationShow($token)
    {
        // Ensure column name matches your migration (qr_code or qr_token)
        $guest = Guest::where('qr_code', $token)->firstOrFail();
        $event = $guest->event;
        
        return view('guests.invitation', compact('guest', 'event'));
    }
}
