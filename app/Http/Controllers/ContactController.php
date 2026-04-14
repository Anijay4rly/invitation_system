<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Event;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts = Contact::with('event')->get();
        return view('contacts.index', compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     * Accessible via admin.contacts.form
     */
    public function form(Request $request, $id)
    {
        // Ensure the event exists before trying to add a contact to it
        $event = Event::findOrFail($id);
        return view('contacts.create', compact('event'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' =>'required|string|max:100',
            'event_id'     => 'required|exists:events,id',
            'phone'        => 'required|string|max:20',
            'account_type' => 'required|string|max:255',
            'person_role'  => 'required|string|max:255',
        ]);;
        
        Contact::create($validated);

        // Redirect back to the event details page where this contact belongs
        return redirect()->route('events.show', $validated['event_id'])
                         ->with('success', 'Contact added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {        
        // Execute the query with findOrFail to get a single model instance
        $contact = Contact::with('event')->findOrFail($id);
        return view('contacts.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        $contact->load('event');
        return view('contacts.edit', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'event_id' =>'required|integer',
            'name'  => 'required|string|max:100',
            'phone'        => 'required|string|max:20',
            'account_type' => 'required|string|max:255',
            'person_role'  => 'required|string|max:255',
        ]);

        $contact->update($validated);

        return redirect()->route('events.show', $validated['event_id'])
                         ->with('success', 'Contact updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $eventId = $contact->event_id;
        $contact->delete();

        return redirect()->route('events.show', $eventId)
                         ->with('success', 'Contact deleted successfully');
    }
}
