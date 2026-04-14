@extends('layouts.app')
@section('title', 'Event Details')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
        
        <!-- Header Section with Cover Image -->
        <div class="relative h-64 w-full">
            @if($event->cover_image)
                <img src="{{ asset('storage/' . $event->cover_image) }}" alt="Cover" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center">
                    <span class="text-white text-3xl font-bold">{{ $event->title }}</span>
                </div>
            @endif
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-6">
                <h2 class="text-3xl font-bold text-white">{{ $event->title }}</h2>
                <p class="text-gray-200"><i class="fas fa-calendar-alt mr-2"></i>{{ $event->event_date }}</p>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left: Event Info -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Information</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-400">LOCATION</label>
                                <p class="text-gray-800 font-medium">{{ $event->location }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400">OCCASION</label>
                                <p class="text-gray-800 font-medium">{{ $event->occasion }}</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-400">OWNER</label>
                                <p class="text-gray-800 font-medium">{{ $event->event_owner }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-2">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Description</h3>
                        <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">
                            {{ $event->description ?? 'No description provided.' }}
                        </p>
                    </div>
                </div>

                <!-- Right: Contacts Section -->
                <div class="lg:col-span-2">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-800">Payment Contacts</h3>
                        <a href="{{ route('admin.contacts.form', $event->id) }}" 
                           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Add Contact
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($event->contacts as $contact)
                            <div class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition relative group">
                                <div class="flex justify-between items-start">
                                    <div class="space-y-1">
                                        <span class="px-2 py-0.5 bg-indigo-100 text-indigo-700 text-xs font-bold rounded-full uppercase">
                                            {{ $contact->person_role }}
                                        </span>
                                        <p class="font-bold text-gray-900 text-lg">{{ $contact->name }}</p>
                                        <p class="text-sm text-gray-600 font-mono">{{ $contact->phone }}</p>
                                        <p class="text-xs text-gray-400">{{ $contact->account_type }}</p>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <!-- Edit -->
                                        <a href="{{ route('contacts.edit', $contact->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                        <!-- Delete -->
                                        <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Remove this contact?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-2 text-center py-10 border-2 border-dashed border-gray-200 rounded-xl">
                                <p class="text-gray-400">No payment contacts found for this event.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="mt-12 pt-6 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('events.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Events
                </a>
                <div class="flex space-x-3">
                    <a href="{{ route('events.edit', $event->id) }}" class="px-6 py-2 border border-blue-600 text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition">Edit Event</a>
                    <form action="{{ route('events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Delete this entire event?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="px-6 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition shadow-md">Delete Event</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
