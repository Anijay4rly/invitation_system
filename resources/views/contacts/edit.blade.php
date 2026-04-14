@extends('layouts.app')
@section('title', 'Edit Event Contact')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6">
            <h2 class="text-2xl font-bold text-white">Edit Contact</h2>
            <p class="text-blue-100 text-sm">Update payment details for: {{ $contact->event->title }}</p>
        </div>

        <form method="POST" action="{{ route('contacts.update', $contact) }}" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Account Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Account Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $contact->name) }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" 
                        placeholder="e.g. Aniceth Nswillah" required>
                </div>

                <!-- Phone/Account Number -->
                <div>
                    <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">Account/Phone Number</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $contact->phone) }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500" 
                        placeholder="07XXXXXXXX" required>
                </div>

                <!-- Account Type -->
                <div>
                    <label for="account_type" class="block text-sm font-bold text-gray-700 mb-2">Account Type</label>
                    <input type="text" name="account_type" id="account_type" value="{{ old('account_type', $contact->account_type) }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500" 
                        placeholder="e.g. M-Pesa or NMB Bank" required>
                </div>

                <!-- Person Role -->
                <div class="md:col-span-2">
                    <label for="person_role" class="block text-sm font-bold text-gray-700 mb-2">Person Role to Event</label>
                    <input type="text" name="person_role" id="person_role" value="{{ old('person_role', $contact->person_role) }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500" 
                        placeholder="e.g. Bride, Groom, MC" required>
                    <input type="hidden" name="event_id" value="{{$contact->event->id}}" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500" readonly>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-100">
                <a href="{{ route('events.show', $contact->event_id) }}" 
                   class="px-6 py-2.5 text-sm font-semibold text-gray-600 hover:text-gray-800 transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-8 py-2.5 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 shadow-md transition transform active:scale-95">
                    Update Contact
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
