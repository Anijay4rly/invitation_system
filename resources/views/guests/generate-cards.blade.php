@extends('layouts.app')

@section('title','Generate Invitation Cards')

@section('content')

<div class="max-w-5xl mx-auto">
    <h2 class="text-xl font-semibold mb-6">Invitation Cards</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($guests as $guest)
        <div class="relative bg-white shadow-lg rounded p-6 border">
            <!-- Card Message -->
            <div class="mb-4">
                <p class="text-gray-800 text-lg">
                    Familia ya bwana na bibi <strong>{{ $guest->event->title }}</strong>
                    wanayofuraha kukuarika <br>
                    {{ $guest->name }} kwenye sherehe ya {{ $guest->event->occasion }} yao.
                </p>
            </div>

            <!-- QR Code -->
            <div class="mt-4 flex justify-center">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ $guest->id }}" alt="QR Code">
            </div>

            <!-- Footer -->
            <div class="mt-4 text-center text-sm text-gray-500">
                Scan this QR at the welcome desk
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection
