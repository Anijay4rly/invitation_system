<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1️⃣ Summary stats (cached for 5 minutes to reduce DB load)
        $totalEvents = Cache::remember('dashboard_total_events', 300, function() {
            return Event::count();
        });

        $totalGuests = Cache::remember('dashboard_total_guests', 300, function() {
            return Guest::count();
        });

        $attendedGuests = Cache::remember('dashboard_attended_guests', 300, function() {
            return Guest::where('status', 'attended')->count();
        });

        // 2️⃣ Analytics per month (use single grouped queries)
        $currentYear = date('Y');

        $eventsPerMonthRaw = Event::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $attendedPerMonthRaw = Guest::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', $currentYear)
            ->where('status', 'attended')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // 3️⃣ Prepare arrays with zero for missing months
        $months = [];
        $eventsPerMonth = [];
        $attendedPerMonth = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = date('M', mktime(0, 0, 0, $i, 1));
            $eventsPerMonth[] = $eventsPerMonthRaw[$i] ?? 0;
            $attendedPerMonth[] = $attendedPerMonthRaw[$i] ?? 0;
        }

        // 4️⃣ Return optimized view
        return view('dashboard', compact(
            'totalEvents',
            'totalGuests',
            'attendedGuests',
            'months',
            'eventsPerMonth',
            'attendedPerMonth'
        ));
    }
}