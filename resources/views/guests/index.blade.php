@extends('layouts.app')

@section('title','Guests')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-xl font-semibold">All Guests</h2>
    <a href="{{ route('guests.create') }}" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
        <i class="fa-solid fa-plus"></i> Add Guest
    </a>
</div>

<div class="bg-white shadow rounded overflow-hidden">
    <table class="min-w-full table-auto">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2">#</th>
                <th class="px-4 py-2">Name</th>
                <th class="px-4 py-2">Event</th>
                <th class="px-4 py-2">Invitation Type</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $guest)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-2">{{ $loop->iteration }}</td>
                <td class="px-4 py-2">{{ $guest->name }}</td>
                <td class="px-4 py-2">{{ $guest->event->title }}</td>
                <td class="px-4 py-2 capitalize">{{ $guest->invitation_type }}</td>
                <td class="px-4 py-2 capitalize">{{ $guest->status }}</td>
                <td class="px-4 py-2 space-x-2">
                    <a href="{{ route('guests.edit', $guest) }}" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                        <i class="fa-solid fa-pen"></i>
                    </a>
                    <form action="{{ route('guests.destroy', $guest) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this guest?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-2 text-center text-gray-500">No guests found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
