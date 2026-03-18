@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8 my-20">
    <h1 class="text-3xl font-bold mb-6 text-center">{{ __('messages.search_booking') }}</h1>

    <!-- Booking Search Form -->
   <form action="{{ route('searchBooking') }}" method="GET" class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="mb-4">
            <label for="token" class="block text-gray-700 font-bold mb-2">{{ __('messages.booking_token') }}:</label>
            <input type="text" name="token" id="token" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
    
        <button type="submit" class="w-full bg-primary-500 text-white font-semibold py-2 rounded-lg hover:bg-primary-600 transition duration-300">
            {{ __('messages.search') }}
        </button>
    </form>

    <!-- Display any errors (e.g., if booking not found) -->
    @if(session('error'))
        <p class="text-center text-red-500 mt-4">{{ session('error') }}</p>
    @endif
</div>

@endsection
