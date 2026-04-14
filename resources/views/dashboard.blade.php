@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <!-- Total Events -->
    <div class="bg-white/90 backdrop-blur-md shadow-lg rounded-2xl p-6 text-center hover:scale-105 transition-transform">
        <div class="flex justify-center mb-4">
            <div class="bg-blue-100 text-blue-500 w-14 h-14 flex items-center justify-center rounded-full text-2xl">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
        <div class="text-gray-600 font-medium mb-2">Total Events</div>
        <div class="text-3xl font-bold text-gray-800">{{ $totalEvents }}</div>
    </div>

    <!-- Total Guests -->
    <div class="bg-white/90 backdrop-blur-md shadow-lg rounded-2xl p-6 text-center hover:scale-105 transition-transform">
        <div class="flex justify-center mb-4">
            <div class="bg-green-100 text-green-500 w-14 h-14 flex items-center justify-center rounded-full text-2xl">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="text-gray-600 font-medium mb-2">Total Guests</div>
        <div class="text-3xl font-bold text-gray-800">{{ $totalGuests }}</div>
    </div>

    <!-- Attended Guests -->
    <div class="bg-white/90 backdrop-blur-md shadow-lg rounded-2xl p-6 text-center hover:scale-105 transition-transform">
        <div class="flex justify-center mb-4">
            <div class="bg-purple-100 text-purple-500 w-14 h-14 flex items-center justify-center rounded-full text-2xl">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="text-gray-600 font-medium mb-2">Attended Guests</div>
        <div class="text-3xl font-bold text-gray-800">{{ $attendedGuests }}</div>
    </div>

</div>

<!-- Event Analytics Chart -->
<div class="bg-white/90 backdrop-blur-md shadow-lg rounded-2xl p-6 h-80">
    <h2 class="text-xl font-semibold text-gray-700 mb-4">Event Analytics</h2>
    <canvas id="eventChart" class="w-full h-full"></canvas>
</div>
@endsection

@section('scripts')
<script>
const ctx = document.getElementById('eventChart').getContext('2d');
const eventChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($months) !!},
        datasets: [
            {
                label: 'Total Events',
                data: {!! json_encode($eventsPerMonth) !!},
                borderColor: '#7C3AED',
                backgroundColor: 'rgba(124,58,237,0.2)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7
            },
            {
                label: 'Guests Attended',
                data: {!! json_encode($attendedPerMonth) !!},
                borderColor: '#10B981',
                backgroundColor: 'rgba(16,185,129,0.2)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'top' },
            tooltip: { mode: 'index', intersect: false }
        },
        interaction: { mode: 'nearest', intersect: false },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 5 } }
        }
    }
});
</script>
@endsection
