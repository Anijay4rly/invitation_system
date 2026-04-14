<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EventController extends Controller
{
    /**
     * Display a listing of events
     */
    public function index(Request $request)
    {
        $perPage = $request->perPage == 'all' ? Event::count() : $request->perPage ?? 5;

        $events = Event::orderBy('event_date', 'desc')->paginate($perPage);

        return view('events.index', compact('events'));
    }

    /**
     * Show form for creating event
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a guest and generate QR code
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'event_id' => 'required|exists:events,id',
        'gender' => 'nullable|string',
        'invitation_type' => 'required|in:single,double'
    ]);

    try {

        // 1️⃣ Create guest first
        $guest = Guest::create($validated);

        // 2️⃣ Ensure qrcodes directory exists
        if (!Storage::disk('public')->exists('qrcodes')) {
            Storage::disk('public')->makeDirectory('qrcodes');
        }

        // 3️⃣ Generate QR filename
        $fileName = 'qrcodes/guest_' . $guest->id . '_' . Str::random(6) . '.png';

        // 4️⃣ QR data (link to invitation page)
        $qrData = route('invitation.show', $guest->id);

        // 5️⃣ Generate QR image
        $qrImage = QrCode::format('png')
            ->size(300)
            ->margin(2)
            ->generate($qrData);

        // 6️⃣ Save QR to storage
        Storage::disk('public')->put($fileName, $qrImage);

        // 7️⃣ Update guest with QR path
        $guest->update([
            'qr_code' => $fileName
        ]);

        return redirect()->back()->with('success', 'Guest and QR code created successfully!');

    } catch (\Exception $e) {

        return redirect()->back()->with('error', 'QR generation failed: ' . $e->getMessage());

    }
}

    /**
     * Display a specific event
     */
    public function show($id)
    {
        $event = Event::findOrFail($id);
        $event->load('contacts');
        return view('events.show', compact('event'));
    }

    /**
     * Edit event
     */
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    /**
     * Update event
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'occasion'    => 'required|string|max:255',
            'event_date'  => 'required|date',
            'description' => 'nullable|string',
            'location'    => 'required|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'event_owner' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('cover_image')) {

            if ($event->cover_image) {
                Storage::disk('public')->delete($event->cover_image);
            }

            $path = $request->file('cover_image')->store('event_covers', 'public');

            $validated['cover_image'] = $path;
        }

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Event updated successfully!');
    }

    /**
     * Delete event
     */
    public function destroy(Event $event)
    {
        if ($event->cover_image) {
            Storage::disk('public')->delete($event->cover_image);
        }

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully!');
    }
}
