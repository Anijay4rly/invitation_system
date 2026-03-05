<?php
namespace App\Http\Controllers;
use App\Models\Event;
use App\Models\Guest;

class DashboardController extends Controller
{
    public function index(){
        $totalEvents = Event::count();
        $totalGuests = Guest::count();
        $attendedGuests = Guest::where('status','attended')->count();
        return view('dashboard', compact('totalEvents','totalGuests','attendedGuests'));
    }
}
