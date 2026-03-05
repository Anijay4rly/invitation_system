@extends('layouts.app')

@section('title','Add Event')

@section('content')

<div class="bg-white p-6 rounded shadow-md max-w-lg mx-auto">
    <h2 class="text-xl font-semibold mb-4">Add New Event</h2>

    <form action="{{ route('events.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-medium">Event Title</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Occasion</label>
            <select name="occasion" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
                <option value="">-- Select Occasion --</option>
                <option value="Wedding" {{ old('occasion')=='Wedding' ? 'selected' : '' }}>Wedding</option>
                <option value="Birthday" {{ old('occasion')=='Birthday' ? 'selected' : '' }}>Birthday</option>
                <option value="Holy Communion" {{ old('occasion')=='Holy Communion' ? 'selected' : '' }}>Holy Communion</option>
                <option value="Graduation" {{ old('occasion')=='Graduation' ? 'selected' : '' }}>Graduation</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Event Date</label>
            <input type="date" name="event_date" value="{{ old('event_date') }}"
                   class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
        </div>

        <div class="flex justify-end">
            <a href="{{ route('events.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 mr-2">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Save</button>
        </div>
    </form>
</div>

@endsection
