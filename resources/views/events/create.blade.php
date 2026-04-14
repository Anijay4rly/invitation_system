@extends('layouts.app')

@section('title', 'Add Event')

@section('content')
<div class="bg-white p-6 rounded shadow-md max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-semibold">Add New Event</h2>
        <a href="{{ route('events.index') }}" class="text-purple-600 hover:underline">← Back to List</a>
    </div>

    {{-- Error Display --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Title --}}
            <div>
                <label class="block mb-1 font-medium">Event Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required
                    class="w-full border @error('title') border-red-500 @enderror px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
            </div>

            {{-- Location --}}
            <div>
                <label class="block mb-1 font-medium">Location</label>
                <input type="text" name="location" value="{{ old('location') }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
            </div>

            {{-- Occasion --}}
            <div>
                <label class="block mb-1 font-medium">Occasion <span class="text-red-500">*</span></label>
                <select name="occasion" required class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
                    <option value="">-- Select Occasion --</option>
                    <option value="Ndoa" {{ old('occasion')=='Ndoa' ? 'selected' : '' }}>Ndoa</option>
                    <option value="Kumbukizi ya siku ya Kuzaliwa" {{ old('occasion')=='Kumbukizi ya siku ya Kuzaliwa' ? 'selected' : '' }}>Kumbukizi ya siku ya Kuzaliwa</option>
                    <option value="Komunyo wa Kwanza" {{ old('occasion')=='Komunyo wa Kwanza' ? 'selected' : '' }}>Komunyo wa Kwanza</option>
                    <option value="Kipaimara" {{ old('occasion')=='Kipaimara' ? 'selected' : '' }}>Kipaimara</option>
                </select>
            </div>

            {{-- Event Date --}}
            <div>
                <label class="block mb-1 font-medium">Event Date <span class="text-red-500">*</span></label>
                <input type="date" name="event_date" value="{{ old('event_date') }}" required
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
            </div>

            {{-- Event Owner --}}
            <div>
                <label class="block mb-1 font-medium">Event Owner</label>
                <input type="text" name="event_owner" value="{{ old('event_owner') }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
            </div>

            {{-- Cover Image --}}
            <div>
                <label class="block mb-1 font-medium">Cover Image (Max 2MB)</label>
                <input type="file" name="cover_image" accept="image/*"
                    class="w-full border @error('cover_image') border-red-500 @enderror px-3 py-1.5 rounded focus:outline-none focus:ring focus:ring-purple-200 file:mr-4 file:py-1 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                <p class="text-xs text-gray-500 mt-1">Allowed: JPG, PNG, GIF, SVG</p>
            </div>

            {{-- Description --}}
            <div class="md:col-span-2">
                <label class="block mb-1 font-medium">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="flex justify-end mt-6 space-x-3">
            <a href="{{ route('events.index') }}" class="px-6 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition font-semibold shadow-sm">
                Save Event
            </button>
        </div>
    </form>
</div>
@endsection
