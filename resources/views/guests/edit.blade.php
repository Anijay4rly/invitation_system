@extends('layouts.app')

@section('title','Edit Guest')

@section('content')

<div class="bg-white p-6 rounded shadow-md max-w-lg mx-auto">
    <h2 class="text-xl font-semibold mb-4">Edit Guest</h2>

    <form action="{{ route('guests.update', $guest) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 font-medium">Guest Name</label>
            <input type="text" name="name" value="{{ old('name', $guest->name) }}"
                   class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
        </div>

        {{-- gender--}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Gender</label>
            <select name="gender" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
                <option value="">-- Select Gender --</option>
                <option value="Male" {{ old('gender', $guest->gender)=='Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender', $guest->gender)=='Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Event</label>
            <select name="event_id" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
                @foreach($events as $event)
                    <option value="{{ $event->id }}" {{ old('event_id', $guest->event_id)==$event->id ? 'selected' : '' }}>
                        {{ $event->title }} ({{ $event->occasion }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Invitation Type</label>
            <select name="invitation_type" class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-purple-200">
                <option value="single" {{ old('invitation_type', $guest->invitation_type)=='single' ? 'selected' : '' }}>Single</option>
                <option value="double" {{ old('invitation_type', $guest->invitation_type)=='double' ? 'selected' : '' }}>Double</option>
            </select>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('guests.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 mr-2">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">Update</button>
        </div>

    </form>
</div>

@endsection
