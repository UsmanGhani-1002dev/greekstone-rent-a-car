@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.edit_season') }}: {{ $season->title_en }}" backLink="{{ route(name: 'season_lisitng') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="{{ __('messages.storage') }}" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.save_return') }}" />

    <form action="{{ route('update_season',$season->id) }}" method="POST">
        @csrf
        @method('PATCH')
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
    
        <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
            <!-- Title (el) -->
            <div>
                <label for="SeasonTitleEl" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_el') }}</label>
                <input type="text" name="SeasonTitleEl" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" placeholder="Enter Title (el)" value="{{ $season->title_el }}">
                @error('SeasonTitleEl')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
    
            <!-- Title -->
            <div>
                <label for="SeasonTitleEn" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title') }}</label>
                <input type="text" name="SeasonTitleEn" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" placeholder="Enter Title" value="{{ $season->title_en }}">
                @error('SeasonTitleEn')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
    
            <!-- Date Limits -->
            <div class="flex flex-col items-start">
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.time_limits') }}</label>
                <div id="date-limit-container" class="w-full">
                    <table class="w-full border border-gray-300">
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
                            @foreach($season->ranges as $range)
                            <tr class="date-range">
                                <td class="border border-gray-300">
                                    <input type="number" name="start_day[]" class="border rounded p-2 w-full text-center" placeholder="Start Day" min="1" max="31" value="{{ $range->start_day }}">
                                </td>
                                <td class="border border-gray-300">
                                    <select name="start_month[]" class="border rounded p-2 w-full text-center">
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $range->start_month == $i ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $i, 10)) }}</option>
                                        @endfor
                                    </select>
                                </td>
                                <td class="border border-gray-300">
                                    <input type="number" name="stop_day[]" class="border rounded p-2 w-full text-center" placeholder="Stop Day" min="1" max="31" value="{{ $range->stop_day }}">
                                </td>
                                <td class="border border-gray-300">
                                    <select name="stop_month[]" class="border rounded p-2 w-full text-center">
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $range->stop_month == $i ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $i, 10)) }}</option>
                                        @endfor
                                    </select>
                                </td>
                                <td class="border border-gray-300 text-center">
                                    <button type="button" class="remove-date bg-red-500 text-red-50 px-3 py-1 rounded">✖</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button type="button" id="add-date" class="bg-green-600 hover:bg-green-600 text-white px-4 py-2 rounded mt-3 flex items-center">
                    <img src="{{ asset('/images/add.png') }}" alt="Add" class="h-4 w-4 mr-2">
                    <span>{{ __('messages.add_date_range') }}</span>
                </button>                
            </div>                  
    
            <!-- Submit Button -->
            <div class="flex justify-end mt-4 space-x-4">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 h-12 rounded-md hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                    <img src="{{ asset('/images/ok.png') }}" alt="Submit" class="h-4 w-4 mr-2">
                    <span>{{ __('messages.update') }}</span>
                </button>
            </div>
        </div>
    </form>
    
    <script>
        document.getElementById('add-date').addEventListener('click', function() {
            let container = document.querySelector('#date-limit-container tbody');
            let tr = document.createElement('tr');
            tr.className = 'date-range';
            tr.innerHTML = `
                <td class="border border-gray-300">
                    <input type="number" name="start_day[]" class="border rounded p-2 w-full text-center" placeholder="Start Day" min="1" max="31">
                </td>
                <td class="border border-gray-300">
                    <select name="start_month[]" class="border rounded p-2 w-full text-center">
                        <option value="1">January</option>
                        <option value="2">February</option>
                        <option value="3">March</option>
                        <option value="4">April</option>
                        <option value="5">May</option>
                        <option value="6">June</option>
                        <option value="7">July</option>
                        <option value="8">August</option>
                        <option value="9">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </select>
                </td>
                <td class="border border-gray-300">
                    <input type="number" name="stop_day[]" class="border rounded p-2 w-full text-center" placeholder="Stop Day" min="1" max="31">
                </td>
                <td class="border border-gray-300">
                    <select name="stop_month[]" class="border rounded p-2 w-full text-center">
                        <option value="1">January</option>
                        <option value="2">February</option>
                        <option value="3">March</option>
                        <option value="4">April</option>
                        <option value="5">May</option>
                        <option value="6">June</option>
                        <option value="7">July</option>
                        <option value="8">August</option>
                        <option value="9">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>
                    </select>
                </td>
                <td class="border border-gray-300 text-center">
                    <button type="button" class="remove-date bg-red-500 text-red-50 px-3 py-1 rounded">✖</button>
                </td>
            `;
            container.appendChild(tr);
        });
    
        document.getElementById('date-limit-container').addEventListener('click', function(event) {
            if (event.target.classList.contains('remove-date')) {
                event.target.closest('tr').remove();
            }
        });
    </script>

@endsection