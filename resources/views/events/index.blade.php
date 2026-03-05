@extends('layouts.app')
@section('title','Events')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-bold">All Events</h2>
    <a href="{{ route('events.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Event</a>
</div>

<table class="w-full bg-white rounded shadow overflow-hidden">
    <thead class="bg-gray-100 text-left">
        <tr>
            <th class="p-3">Title</th>
            <th class="p-3">Occasion</th>
            <th class="p-3">Event Date</th>
            <th class="p-3">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($events as $event)
        <tr class="border-b">
            <td class="p-3">{{ $event->title }}</td>
            <td class="p-3">{{ $event->occasion }}</td>
            <td class="p-3">{{ $event->event_date }}</td>
            <td class="p-3 space-x-2">
                <a href="{{ route('events.edit',$event->id) }}" class="text-blue-600 hover:underline">Edit</a>
                <form action="{{ route('events.destroy',$event->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
