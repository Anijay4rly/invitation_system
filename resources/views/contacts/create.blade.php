@extends('layouts.app')

@section('title', 'Add Event Contact')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-semibold mb-6">Add Contact for: {{ $event->title }}</h2>

    <form method="POST" action="{{ route('contacts.store') }}">
        @csrf
        <!-- Event ID -->
        <input type="hidden" name="event_id" value="{{ $event->id }}" readonly>

        <!-- Phone -->
        <div class="mb-4">
            <label for="phone" class="block text-gray-700 font-medium mb-2">
            (Bank Acount Number or Mobile Money)
            </label>
            <input
                type="text"
                name="phone"
                id="phone"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 placeholder-gray-400 transition"
            >
        </div>

        <!-- Account Type -->
        <!-- Account Type -->
        <div class="mb-4">
            <label for="account_type" class="block text-gray-700 font-medium mb-2">Account Type</label>
            <input 
                type="text" 
                name="account_type" 
                id="account_type"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Lipa no Vodacom or CRDB, NMB bank"
            >
        </div>

        <!-- Account Name -->
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-medium mb-2">Account Name</label>
            <input 
                type="text" 
                name="name" 
                id="name"
                required
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Eg: Aniceth Nswillah"
            >
        </div>



        <!-- Person Role -->
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Person Role to Event</label>
            <input type="text" name="person_role" class="w-full border rounded px-3 py-2" placeholder="Example: Bride, Groom, MC" required>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end space-x-3 mt-6">
            <a href="{{ route('events.show',$event->id) }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Save Contact</button>
        </div>

    </form>

</div>
@endsection
