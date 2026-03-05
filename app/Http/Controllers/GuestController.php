<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Guest;
use App\Models\Event;

class GuestController extends Controller
{
    public function index(){ $guests = Guest::with('event')->orderBy('created_at','desc')->get(); return view('guests.index', compact('guests')); }
    public function create(){ $events = Event::orderBy('event_date','desc')->get(); return view('guests.create', compact('events')); }
    public function store(Request $request){
        $validated = $request->validate([
            'name'=>'required|string|max:255',
            'event_id'=>'required|exists:events,id',
            'invitation_type'=>'required|in:single,double'
        ]);
        Guest::create($validated);
        return redirect()->route('guests.index')->with('success','Guest added!');
    }
    public function edit(Guest $guest){ $events = Event::orderBy('event_date','desc')->get(); return view('guests.edit', compact('guest','events')); }
    public function update(Request $request, Guest $guest){
        $validated = $request->validate([
            'name'=>'required|string|max:255',
            'event_id'=>'required|exists:events,id',
            'invitation_type'=>'required|in:single,double'
        ]);
        $guest->update($validated);
        return redirect()->route('guests.index')->with('success','Guest updated!');
    }
    public function destroy(Guest $guest){ $guest->delete(); return redirect()->route('guests.index')->with('success','Guest deleted!'); }

    public function markAttended(Guest $guest){ $guest->update(['status'=>'attended']); return response()->json(['success'=>true,'message'=>'Guest marked attended']); }

    // Card generation
    public function selectEvent(){ $events = Event::orderBy('event_date','desc')->get(); return view('guests.select-event', compact('events')); }
    public function generateCards(Request $request){
        $request->validate(['event_id'=>'required|exists:events,id']);
        $event = Event::with('guests')->findOrFail($request->event_id);
        $guests = $event->guests;
        return view('guests.generate-cards', compact('event','guests'));
    }
}
