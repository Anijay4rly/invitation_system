<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index(){ $events = Event::orderBy('event_date','desc')->get(); return view('events.index', compact('events')); }
    public function create(){ return view('events.create'); }
    public function store(Request $request){
        $validated = $request->validate([
            'title'=>'required|string|max:255',
            'occasion'=>'required|string|max:255',
            'event_date'=>'required|date'
        ]);
        Event::create($validated);
        return redirect()->route('events.index')->with('success','Event created!');
    }
    public function edit(Event $event){ return view('events.edit', compact('event')); }
    public function update(Request $request, Event $event){
        $validated = $request->validate([
            'title'=>'required|string|max:255',
            'occasion'=>'required|string|max:255',
            'event_date'=>'required|date'
        ]);
        $event->update($validated);
        return redirect()->route('events.index')->with('success','Event updated!');
    }
    public function destroy(Event $event){ $event->delete(); return redirect()->route('events.index')->with('success','Event deleted!'); }
}
