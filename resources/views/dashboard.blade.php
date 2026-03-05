@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white shadow rounded p-6 text-center">
        <i class="fas fa-calendar-alt text-3xl text-blue-500 mb-2"></i>
        <div class="text-gray-600">Total Events</div>
        <div class="text-2xl font-bold">{{ $totalEvents }}</div>
    </div>
    <div class="bg-white shadow rounded p-6 text-center">
        <i class="fas fa-users text-3xl text-green-500 mb-2"></i>
        <div class="text-gray-600">Total Guests</div>
        <div class="text-2xl font-bold">{{ $totalGuests }}</div>
    </div>
    <div class="bg-white shadow rounded p-6 text-center">
        <i class="fas fa-check-circle text-3xl text-purple-500 mb-2"></i>
        <div class="text-gray-600">Attended Guests</div>
        <div class="text-2xl font-bold">{{ $attendedGuests }}</div>
    </div>
</div>
@endsection
