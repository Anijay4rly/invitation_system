@extends('layouts.app')
@section('title','Select Event for Cards')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow rounded p-6">
    <h2 class="text-2xl font-bold mb-4">Generate Invitation Cards</h2>
    <p class="mb-6 text-gray-600">
        Please select an event to generate all invitation cards for your guests.
    </p>

    <form method="POST" action="{{ route('generate.cards') }}">
        @csrf
        <div class="flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0">
            <select name="event_id" class="border p-3 rounded w-full md:flex-1" required>
                <option value="">-- Select Event --</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}">{{ $event->title }} - {{ $event->occasion }} ({{ $event->event_date }})</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 w-full md:w-auto">
                Generate Cards
            </button>
        </div>
        @error('event_id')
            <p class="text-red-600 mt-2">{{ $message }}</p>
        @enderror
    </form>
</div>
@endsection
