@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.add_new_period') }}" backLink="{{ route('season_lisitng') }}" titleimage="/images/return.png" button1Image="/images/return.png" button1Text="Storage" button2Image="/images/return.png" button2Text="Save+Return" />

<form action="{{ route('season_store') }}" method="POST">
    @csrf

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
        <!-- Title (el) -->
        <div>
            <label for="SeasonTitleEl" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_el') }}</label>
            <input type="text" name="SeasonTitleEl" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" placeholder="Enter Title (el)" value="{{ old('SeasonTitleEl') }}">
            @error('SeasonTitleEl')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Title -->
        <div>
            <label for="SeasonTitleEn" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_en') }}</label>
            <input type="text" name="SeasonTitleEn" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" placeholder="Enter Title" value="{{ old('SeasonTitleEn') }}">
            @error('SeasonTitleEn')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Date Limits -->
        <div class="flex flex-col items-start">
            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.time_limits') }}</label>
            <table id="date-limit-container" class="w-full table-auto border-collapse">
                <thead>
                    <tr>
                        <th class="border border-gray-300 p-2">{{ __('messages.from_day') }}</th>
                        <th class="border border-gray-300 p-2">{{ __('messages.from_month') }}</th>
                        <th class="border border-gray-300 p-2">{{ __('messages.upto_day') }}</th>
                        <th class="border border-gray-300 p-2">{{ __('messages.upto_month') }}</th>
                        <th class="border border-gray-300 p-2">{{ __('messages.remove') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="date-range">  
                        {{-- <td><label class="text-sm font-medium text-gray-700">From:</label></td> --}}
                        <td class="border border-gray-300 text-center">
                            <input type="number" name="start_day[]" class="border rounded p-2 w-full text-center" placeholder="{{ __('messages.start_day') }}" min="1" max="31">
                        </td>
                        <td class="border border-gray-300 text-center">
                            <select name="start_month[]" class="border rounded p-2 w-full text-center">
                                <option value="1">{{ __('messages.january') }}</option>
                                <option value="2">{{ __('messages.february') }}</option>
                                <option value="3">{{ __('messages.march') }}</option>
                                <option value="4">{{ __('messages.april') }}</option>
                                <option value="5">{{ __('messages.may') }}</option>
                                <option value="6">{{ __('messages.june') }}</option>
                                <option value="7">{{ __('messages.july') }}</option>
                                <option value="8">{{ __('messages.august') }}</option>
                                <option value="9">{{ __('messages.september') }}</option>
                                <option value="10">{{ __('messages.october') }}</option>
                                <option value="11">{{ __('messages.november') }}</option>
                                <option value="12">{{ __('messages.december') }}</option>
                            </select>
                        </td>
                        {{-- <td><label class="text-sm font-medium text-gray-700">Upto:</label></td> --}}
                        <td class="border border-gray-300 text-center">
                            <input type="number" name="stop_day[]" class="border rounded p-2 w-full text-center" placeholder="{{ __('messages.stop_day') }}" min="1" max="31">
                        </td>
                        <td class="border border-gray-300 text-center">
                            <select name="stop_month[]" class="border rounded p-2 w-full text-center">
                                <option value="1">{{ __('messages.january') }}</option>
                                <option value="2">{{ __('messages.february') }}</option>
                                <option value="3">{{ __('messages.march') }}</option>
                                <option value="4">{{ __('messages.april') }}</option>
                                <option value="5">{{ __('messages.may') }}</option>
                                <option value="6">{{ __('messages.june') }}</option>
                                <option value="7">{{ __('messages.july') }}</option>
                                <option value="8">{{ __('messages.august') }}</option>
                                <option value="9">{{ __('messages.september') }}</option>
                                <option value="10">{{ __('messages.october') }}</option>
                                <option value="11">{{ __('messages.november') }}</option>
                                <option value="12">{{ __('messages.december') }}</option>
                            </select>
                        </td>
                        <td class="border border-gray-300 text-center">
                            <button type="button" class="remove-date bg-red-500 text-white px-3 py-1 rounded">✖</button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <button type="button" id="add-date" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded mt-3">{{ __('messages.add_date_range') }}</button>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end mt-4">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                <img src="{{ asset('/images/ok.png') }}" alt="Submit" class="h-4 w-4 mr-2">
                <span>{{ __('messages.submit') }}</span>
            </button>
        </div>
    </div>
</form>

<script>
    document.getElementById('add-date').addEventListener('click', function() {
        let container = document.getElementById('date-limit-container');
        let row = document.createElement('tr');
        row.className = 'date-range';

        row.innerHTML = `
            <td class="border border-gray-300 text-center">
                <input type="number" name="start_day[]" class="border rounded p-2 w-full text-center" placeholder="Start Day" min="1" max="31">
            </td>
            <td class="border border-gray-300 text-center">
                <select name="start_month[]" class="border rounded p-2 w-full text-center">
                    <option value="1">{{ __('messages.january') }}</option>
                    <option value="2">{{ __('messages.february') }}</option>
                    <option value="3">{{ __('messages.march') }}</option>
                    <option value="4">{{ __('messages.april') }}</option>
                    <option value="5">{{ __('messages.may') }}</option>
                    <option value="6">{{ __('messages.june') }}</option>
                    <option value="7">{{ __('messages.july') }}</option>
                    <option value="8">{{ __('messages.august') }}</option>
                    <option value="9">{{ __('messages.september') }}</option>
                    <option value="10">{{ __('messages.october') }}</option>
                    <option value="11">{{ __('messages.november') }}</option>
                    <option value="12">{{ __('messages.december') }}</option>
                </select>
            </td>
            <td class="border border-gray-300 text-center">
                <input type="number" name="stop_day[]" class="border rounded p-2 w-full text-center" placeholder="Stop Day" min="1" max="31">
            </td>
            <td class="border border-gray-300 text-center">
                <select name="stop_month[]" class="border rounded p-2 w-full text-center">
                    <option value="1">{{ __('messages.january') }}</option>
                    <option value="2">{{ __('messages.february') }}</option>
                    <option value="3">{{ __('messages.march') }}</option>
                    <option value="4">{{ __('messages.april') }}</option>
                    <option value="5">{{ __('messages.may') }}</option>
                    <option value="6">{{ __('messages.june') }}</option>
                    <option value="7">{{ __('messages.july') }}</option>
                    <option value="8">{{ __('messages.august') }}</option>
                    <option value="9">{{ __('messages.september') }}</option>
                    <option value="10">{{ __('messages.october') }}</option>
                    <option value="11">{{ __('messages.november') }}</option>
                    <option value="12">{{ __('messages.december') }}</option>
                </select>
            </td>
            <td class="border border-gray-300 text-center">
                <button type="button" class="remove-date bg-red-500 text-white px-3 py-1 rounded">✖</button>
            </td>
        `;
        container.appendChild(row);
    });

    document.getElementById('date-limit-container').addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-date')) {
            event.target.parentElement.parentElement.remove();
        }
    });
</script>

@endsection