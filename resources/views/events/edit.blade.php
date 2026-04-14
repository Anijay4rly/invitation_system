@extends('layouts.app')
@section('title','Edit Event')

@section('content')
<div class="bg-white p-6 rounded shadow-md max-w-4xl mx-auto">
    <h2 class="text-2xl font-semibold mb-6">Edit Event</h2>

    <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block mb-1 font-medium">Event Title</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
            </div>

            <div>
                <label class="block mb-1 font-medium">Location</label>
                <input type="text" name="location" value="{{ old('location', $event->location) }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
            </div>

            <div>
                <label class="block mb-1 font-medium">Occasion</label>
                <select name="occasion" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
                    <option value="">-- Select Occasion --</option>
                    <option value="Ndoa" {{ old('occasion', $event->occasion)=='Ndoa' ? 'selected' : '' }}>Ndoa</option>
                    <option value="Kumbukizi ya siku ya Kuzaliwa" {{ old('occasion', $event->occasion)=='Kumbukizi ya siku ya Kuzaliwa' ? 'selected' : '' }}>Kumbukizi ya siku ya Kuzaliwa</option>
                    <option value="Komunyo wa Kwanza" {{ old('occasion', $event->occasion)=='Komunyo wa Kwanza' ? 'selected' : '' }}>Komunyo wa Kwanza</option>
                    <option value="Kipaimara" {{ old('occasion', $event->occasion)=='Kipaimara' ? 'selected' : '' }}>Kipaimara</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Event Date</label>
                <input type="date" name="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
            </div>

            <div>
                <label class="block mb-1 font-medium">Event Owner</label>
                <input type="text" name="event_owner" value="{{ old('event_owner', $event->event_owner) }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
            </div>

            <div>
                <label class="block mb-1 font-medium">Cover Image (optional)</label>
                @if($event->cover_image)
                    <img src="{{ asset('storage/' . $event->cover_image) }}" alt="Current Cover Image" class="w-full h-32 object-cover rounded mb-2">
                @endif
                <input type="file" name="cover_image" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-1 font-medium">Description</label>
                <textarea name="description" rows="4" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">{{ old('description', $event->description) }}</textarea>
            </div>

            <div>
                <label class="block mb-1 font-medium">Created At</label>
                <p class="w-full border px-3 py-2 rounded bg-gray-100 text-gray-700">{{ $event->created_at->format('d M Y, H:i') }}</p>
            </div>

            <div>
                <label class="block mb-1 font-medium">Last Updated At</label>
                <p class="w-full border px-3 py-2 rounded bg-gray-100 text-gray-700">{{ $event->updated_at->format('d M Y, H:i') }}</p>
            </div>

        </div>

        <div class="flex justify-end mt-6 space-x-3">
            <a href="{{ route('events.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Update</button>
        </div>
    </form>
</div>
@endsection
