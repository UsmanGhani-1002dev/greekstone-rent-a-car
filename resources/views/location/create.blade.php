@extends('layouts.adminmenu')


@section('content')
    <x-navigation title="{{ __('messages.add_new_location') }}" backLink="{{ route(name: 'location.index') }}" titleimage="/images/return.png"
        button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="Save + Return" />

        <form action="{{ route('locations.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-white rounded-lg shadow-lg">


            <div>
                <label for="title_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_greek') }}</label>
                <input type="text" id="title_el" name="title_el" value="{{ old('title_el') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('title_el')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>


            <div>
                <label for="summary_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.summary_greek') }}</label>
                <textarea id="summary_el" name="summary_el"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">{{ old('summary_el') }}</textarea>
            </div>


            <div>
                <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_english') }}</label>
                <input type="text" id="title_en" name="title_en" value="{{ old('title_en') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('title_en')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>


            <div>
                <label for="summary_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.summary_english') }}</label>
                <textarea id="summary_en" name="summary_en"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">{{ old('summary_en') }}</textarea>
            </div>
            
             <div>
                <label for="title_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_italian') }}</label>
                <input type="text" id="title_it" name="title_it" value="{{ old('title_it') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('title_it')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="summary_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.summary_italian') }}</label>
                <textarea id="summary_it" name="summary_it"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">{{ old('summary_it') }}</textarea>
            </div>


            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.price') }} (€)</label>
                <input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('price')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>


            <div>
                <label for="situation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.situation') }}</label>
                <select id="situation" name="situation"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    <option value="active" {{ old('situation') == 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                    <option value="inactive" {{ old('situation') == 'inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                    <option value="not-visible" {{ old('situation') == 'not-visible' ? 'selected' : '' }}>{{ __('messages.not_visible') }}</option>
                </select>
                @error('situation')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>


            <div class="space-y-2">
                <div class="flex items-center space-x-2">
                    <input type="checkbox" id="hide_accomodation" name="hide_accomodation" value="1"
                        {{ old('hide_accomodation') ? 'checked' : '' }}
                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <label for="hide_accomodation" class="text-sm font-medium text-gray-700">{{ __('messages.hide_accomodation') }}</label>
                </div>
                @error('hide_accomodation')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror


                <div class="flex items-center space-x-2">
                    <input type="checkbox" id="use_flight_no" name="use_flight_no" value="1"
                        {{ old('use_flight_no') ? 'checked' : '' }}
                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <label for="use_flight_no" class="text-sm font-medium text-gray-700">{{ __('messages.use_flight_no') }}</label>
                </div>
                @error('use_flight_no')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
            <!-- Submit Button -->
            <div class="col-span-1 md:col-span-2 flex justify-end">
                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                    <img src="{{ asset('/images/ok.png') }}" alt="Button 2" class="h-4 w-4 mr-1" />
                    <span>{{ __('messages.submit') }}</span>
                </button>
            </div>
        </div>
    </form>
@endsection
