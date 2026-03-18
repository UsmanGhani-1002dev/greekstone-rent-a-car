<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greekstones Rent a car in Kefalonia Car Rental Cephalonia car hire</title>
    <script src="https://cdn.tailwindcss.com"></script> 
    <!--@vite(['resources/css/app.css', 'resources/js/app.js'])-->
</head>
<body class="bg-gray-100 px-6">
    <!-- Container -->
    <div class="mx-auto p-6 bg-white shadow-lg rounded-md mt-10">
        <!-- Back Button -->
        <div class="mb-3">
            <a href="{{ route('car_listing') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md shadow-sm hover:bg-gray-300 transition-all duration-200">
                <img src="/images/return.png" alt="Back" class="w-5 h-5 mr-2">
                <span class="-mt-0.5 font-semibold">{{ __('messages.back') }}</span>
            </a>
        </div>
        <!-- Dropdown form for selecting a season -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">
                <!-- Display the selected season and its date range -->
                @if($season)
                    {{ $season->title_en }}
                    @foreach($season->ranges as $range)
                        ({{ $range->start_day }}/{{ $range->start_month }} - {{ $range->stop_day }}/{{ $range->stop_month }})
                    @endforeach
                @else
                    {{ __('messages.price_list') }}
                @endif
            </h2>
            <!-- Filter Form -->
            <form method="GET" action="{{ route('pricing_list') }}" class="flex items-center space-x-4 bg-gray-100 p-4 rounded-lg shadow-md">
                <label for="season_name" class="text-gray-700 font-medium">{{ __('messages.select_season') }}</label>
                <select name="season_name" id="season_name" class="border border-gray-300 rounded-md p-2">
                    @foreach($seasons as $seasonOption)
                        <option value="{{ $seasonOption->title_en }}" {{ $seasonOption->title_en == request('season_name', 'Off Season') ? 'selected' : '' }}>
                            {{ $seasonOption->title_en }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-[#1F2937] text-white font-medium rounded-md hover:bg-blue-900 transition-all duration-300">
                    {{ __('messages.filter') }}
                </button>
            </form>
        </div>
        <!-- Car Prices Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-lg">
                <thead>
                    <tr class="bg-gradient-to-r from-[#1F2937] to-[#1F2937] text-white">
                        <th class="px-4 py-3 text-left font-semibold w-1/2">{{ __('messages.car_name') }}</th> <!-- Increased width to 1/2 -->
                        <!-- Loop through days from 1 to 30 -->
                        @for ($day = 1; $day <= 30; $day++)
                            <th class="px-4 py-3 text-center font-semibold">{{ $day }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($cars as $car)
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="px-4 py-2 text-left font-semibold text-gray-900 w-1/2">{{ $car->title }}</td> <!-- Increased column size to 1/2 -->
                            @php
                                // Create a map of days to prices for easier lookup
                                $carPriceMap = $car->seasons->pluck('pivot.price', 'pivot.days')->toArray();
                            @endphp
                            @for ($day = 1; $day <= 30; $day++)
                                <td class="px-4 py-2 text-center text-gray-700">
                                    {{ isset($carPriceMap[$day]) ? number_format($carPriceMap[$day], 2) : '-' }}
                                </td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- End Container -->
</body>
</html>
