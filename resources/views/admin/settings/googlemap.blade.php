@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.settings') }} : {{ __('messages.google_maps') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="" button1Link="" button2Image="/images/sort_edit.png" button2Text="Classification" />

<form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
        
        <div class="flex items-center">
            <label for="latitude_map_center" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.latitude_map_center') }}</label>
            <input type="text" id="latitude_map_center" name="latitude_map_center" value="{{ get_setting('latitude_map_center') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex items-center">
            <label for="longitude_map_center" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.longitude_map_center') }}</label>
            <input type="text" id="longitude_map_center" name="longitude_map_center" value="{{ get_setting('longitude_map_center') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex items-center">
            <label for="initial_zoom" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.initial_zoom') }}</label>
            <input type="number" id="initial_zoom" name="initial_zoom" value="{{ get_setting('initial_zoom') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex items-center">
            <label for="svoronata_latitude" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.svoronata_latitude') }}</label>
            <input type="text" id="svoronata_latitude" name="svoronata_latitude" value="{{ get_setting('svoronata_latitude') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex items-center">
            <label for="svoronata_longitude" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.svoronata_longitude') }}</label>
            <input type="text" id="svoronata_longitude" name="svoronata_longitude" value="{{ get_setting('svoronata_longitude') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        
        <div class="flex items-center">
            <label for="svoronata_text" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.svoronata_text') }}</label>
            <input type="text" id="svoronata_text" name="svoronata_text" value="{{ get_setting('svoronata_text') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex items-center">
            <label for="latitude_ladder" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.latitude_ladder') }}</label>
            <input type="text" id="latitude_ladder" name="latitude_ladder" value="{{ get_setting('latitude_ladder') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex items-center">
            <label for="longitude_ladder" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.longitude_ladder') }}</label>
            <input type="text" id="longitude_ladder" name="longitude_ladder" value="{{ get_setting('longitude_ladder') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex items-center">
            <label for="staircase_text" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.staircase_text') }}</label>
            <input type="text" id="staircase_text" name="staircase_text" value="{{ get_setting('staircase_text') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out">
                {{ __('messages.save_map_settings') }}
            </button>
        </div>

    </div>
</form>

@endsection
