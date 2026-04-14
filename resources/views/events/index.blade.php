@extends('layouts.app')
@section('title','Events')

@section('content')
<div class="card">
    <div class="card-header flex justify-between items-center">
        <h3 class="text-lg font-semibold">Event List</h3>
        <a href="{{ route('events.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Event</a>
    </div>
    <div class="card-body">

        <!-- Entries selector -->
        <form method="GET" class="mb-4">
            <label for="perPage" class="mr-2">Show</label>
            <select name="perPage" id="perPage" onchange="this.form.submit()" class="border px-2 py-1 rounded">
                @foreach([5,10,20,'all'] as $size)
                    <option value="{{ $size }}" {{ request('perPage') == $size ? 'selected' : '' }}>
                        {{ $size }}
                    </option>
                @endforeach
            </select>
            <span>entries</span>
        </form>

        <table class="w-full bg-white rounded shadow overflow-hidden">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-3">Title</th>
                    <th class="p-3">Event Owner</th>
                    <th class="p-3">Occasion</th>
                    <th class="p-3">Event Date</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                <tr class="border-b">
                    <td class="p-3">{{ $event->title }}</td>
                    <td class="p-3">{{ $event->event_owner }}</td>
                    <td class="p-3">{{ $event->occasion }}</td>
                    <td class="p-3">{{ $event->event_date }}</td>
                    <td class="p-3 space-x-2">
                       <a href="{{ route('events.show', $event->id) }}" class="text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-3 text-center">No events found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination links -->
        <div class="mt-4">
            {{ $events->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
