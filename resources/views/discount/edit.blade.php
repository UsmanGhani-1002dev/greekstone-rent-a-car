@extends('layouts.adminmenu')


@section('content')

<x-navigation title="{{ __('messages.edit_discount') }}: {{ $discount->code }}" backLink="{{ route(name: 'discount_index') }}" titleimage="/images/return.png"
        button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="Save + Return" />
       
        <form action="{{ route('discount_update', $discount->id) }}" method="POST">
            @csrf
       
            <div class="grid grid-cols-1 gap-6 px-6 py-10 bg-white rounded-lg shadow-lg">
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('messages.code') }}</label>
                    <input type="text" name="code" value="{{ $discount->code }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('messages.discount %') }}</label>
                    <input type="number" name="discount" value="{{ $discount->discount }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.reservation') }}</label>

                    @if($bookings->count() > 0)
                        <div class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-sm flex flex-wrap gap-2">
                            @foreach($bookings as $booking)
                                <a href="{{ route('bookings.edit', $booking->id) }}"
                                   class="text-blue-600 hover:underline">
                                
                                   #{{ $booking->id }}
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-sm text-gray-500">
                            -
                        </div>
                    @endif
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('messages.name') }}</label>
                    <input type="text" name="name" value="{{ $bookings->count() > 0 ? $bookings->pluck('first_name')->join(', ') : '-' }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('messages.surname') }}</label>
                    <input type="text" name="surname" value="{{ $bookings->count() > 0 ? $bookings->pluck('last_name')->join(', ') : '-' }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100" readonly>
                </div>

                <div class="flex justify-end mt-3 space-x-4">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                        <img src="{{ asset('/images/ok.png') }}" alt="Submit" class="h-5 w-5 mr-2">
                        <span>{{ __('messages.update') }}</span>
                    </button>

                    <div class="bg-red-600 text-white shadow-sm rounded-md border w-30 h-12 py-2 px-6 flex items-center justify-center">
                        <a href="{{ route('discount_delete', $discount->id) }}" onclick="return confirm('Are you sure you want to delete this Discount Codes?')" class="flex items-center justify-center">
                            <img src="{{ asset('/images/delete.png') }}" alt="Delete" class="h-4 w-4 mr-1" style="filter: invert(1)">
                            <span>{{ __('messages.delete') }}</span>
                        </a>
                    </div>
                </div>

                
            </div>
    
        </form>
       
    
@endsection
