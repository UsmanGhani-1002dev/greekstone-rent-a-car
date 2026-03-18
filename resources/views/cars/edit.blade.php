@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.edit_car') }}: {{ $car->title }}" backLink="{{ route('car_listing') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="{{ __('messages.storage') }}" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.save + return') }}" />

<form action="{{ route ('update_car',$car->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="tabs">
        <!-- Tab Navigation -->
        <ul class="flex border-b">
            <li class="-mb-px mr-1">
                <a class="text-sm bg-white inline-block py-2 px-4 text-blue-500 hover:text-blue-700 font-semibold border-b-2 border-blue-500" href="#general-info">{{ __('messages.edit') }}</a>
            </li>
            <li class="-mb-px mr-1">
                <a class="text-sm bg-white inline-block py-2 px-4 text-blue-500 hover:text-blue-700 font-semibold" href="#pricing">{{ __('messages.pricing') }}</a>
            </li>
            <li class="-mb-px mr-1">
                <a class="text-sm bg-white inline-block py-2 px-4 text-blue-500 hover:text-blue-700 font-semibold" href="#reservation">{{ __('messages.reservations') }}</a>
            </li>
            <li class="-mb-px mr-1">
                <a class="text-sm bg-white inline-block py-2 px-4 text-blue-500 hover:text-blue-700 font-semibold" href="#similar-cars">{{ __('messages.similar cars') }}</a>
            </li>
        </ul>

        <div id="general-info" class="tab-content">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-white rounded-lg shadow-lg">
                <!-- Title -->
                <div>
                    <label for="title_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_el') }}</label>
                    <input type="text" id="title_el" name="title_el" value="{{ $car->title_el }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('title_el')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                @enderror
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title') }}</label>
                    <input type="text" id="title" name="title"  value="{{ $car->title }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    @error('title')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>
                
                <div>
                    <label for="title_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_it') }}</label>
                    <input type="text" id="title_it" name="title_it"  value="{{ $car->title_it }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    @error('title_it')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                <!-- Summary title (Model only) -->
                <div>
                    <label for="summary_title" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.summary_title(model only)') }}</label>
                    <input type="text" id="summary_title" name="summary_title" value="{{ $car->summary_title }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                </div>

                <!-- Positions -->
                <div>
                    <label for="positions" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.positions') }}</label>
                    <select id="positions" name="positions" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="2" {{ $car->positions == 2 ? 'selected' : '' }}>2</option>
                        <option value="4" {{ $car->positions == 4 ? 'selected' : '' }}>4</option>
                        <option value="5" {{ $car->positions == 5 ? 'selected' : '' }}>5</option>
                        <option value="7" {{ $car->positions == 7 ? 'selected' : '' }}>7</option>
                        <option value="9" {{ $car->positions == 9 ? 'selected' : '' }}>9</option>
                    </select>
                    @error('positions')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                <!-- Doors -->
                <div>
                    <label for="doors" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.doors') }}</label>
                    <select id="doors" name="doors" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="2" {{ $car->doors == 2 ? 'selected' : '' }}>2</option>
                        <option value="4" {{ $car->doors == 4 ? 'selected' : '' }}>4</option>
                        <option value="5" {{ $car->doors == 5 ? 'selected' : '' }}>5</option>
                        <option value="7" {{ $car->doors == 7 ? 'selected' : '' }}>7</option>
                    </select>
                    @error('doors')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                <!-- Air Conditioning -->
                <div>
                    <label for="air_conditioning" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.air_conditioning') }}</label>
                    <select id="air_conditioning" name="air_conditioning" value="{{ $car->air_conditioning }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="Yes" {{ $car->air_conditioning == 'Yes' ? 'selected' : '' }}>{{ __('messages.yes') }}</option>
                        <option value="No" {{ $car->air_conditioning == 'No' ? 'selected' : '' }}>{{ __('messages.no') }}</option>
                    </select>
                    @error('air_conditioning')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.category') }}</label>
                    <select id="category_id" name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="">{{ __('messages.select_categories') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $car->car_category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                <!-- Type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.type') }}</label>
                    <select id="type" name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="Manual" {{ $car->type == 'Manual' ? 'selected' : '' }}>{{ __('messages.manual') }}</option>
                        <option value="Jeep 4x4 open TOP" {{ $car->type == 'Jeep 4x4 open TOP' ? 'selected' : '' }}>{{ __('messages.jeep_4x4_open_top') }}</option>
                        <option value="Open TOP" {{ $car->type == 'Open TOP' ? 'selected' : '' }}>{{ __('messages.open_top') }}</option>
                        <option value="Automatic" {{ $car->type == 'Automatic' ? 'selected' : '' }}>{{ __('messages.automatic') }}</option>
                        <option value="Minibus" {{ $car->type == 'Minibus' ? 'selected' : '' }}>{{ __('messages.minibus') }}</option>
                    </select>
                </div>

                <!-- Motor -->
                <div>
                    <label for="motor" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.motor') }}</label>
                    <input type="text" id="motor" name="motor" value="{{ $car->motor }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    @error('motor')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                {{-- Features --}}
                <div class="relative w-full">
                    <label for="extras" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.extras') }}</label>
                    <div class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm cursor-pointer flex flex-wrap gap-2 items-center" onclick="toggleDropdown()">
                        <div id="selected-items" class="flex gap-2 flex-wrap">
                            @if ($car->features->isNotEmpty())
                                @foreach ($car->features as $feature)
                                    <span class="selected-item bg-indigo-100 text-indigo-600 rounded-full px-2 py-1">{{ $feature->title_en }}</span>
                                @endforeach
                            @else
                                <span class="text-gray-400" id="placeholder">{{ __('messages.select_extras') }}</span>
                            @endif
                        </div>
                        <svg class="inline-block h-5 w-5 ml-auto" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                
                    <div id="checkbox-dropdown" class="hidden absolute mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg z-10">
                        @foreach($features as $feature)
                            <div class="flex items-center px-4 py-2 hover:bg-gray-100">
                                <input type="checkbox" 
                                    id="extra-{{ $feature->id }}" 
                                    name="extras[]" 
                                    value="{{ $feature->id }}" 
                                    class="mr-2 rounded text-indigo-600" 
                                    onchange="updateSelectedItems()"
                                    @if(in_array($feature->id, old('extras', $car->features->pluck('id')->toArray()))) checked @endif>
                                <label for="extra-{{ $feature->id }}" class="text-sm font-medium text-gray-700">{{ $feature->title_en }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('extras[]')
                        <div class="text-sm font-semibold text-red-600">{{ $message }}</div>   
                    @enderror
                </div>
                
                <!-- Pictures Section -->
                @php
                    $imagePath = storage_path('app/' . $car->pictures);

                    $fileSize = file_exists($imagePath) ? filesize($imagePath) : 0;
                    $formattedFileSize = $fileSize >= 1048576 ? round($fileSize / 1048576, 2) . ' MB' : round($fileSize / 1024, 2) . ' KB';

                    $dateAdded = file_exists($imagePath) ? date("Y-m-d h:i:s", filemtime($imagePath)) : 'N/A';
                @endphp
                
                <div>
                    <label for="pictures" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.picture') }}</label>

                    <input type="file" id="pictures" name="pictures" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">

                    @if($car->pictures)
                        <div id="imagePreview" class="relative mb-3 inline-block">

                            <img src="{{ asset('storage/' . $car->pictures) }}" alt="Car Image" class="w-20 h-auto mt-1 border rounded-md">

                            <div class="text-sm text-gray-500 mt-1">
                                <span class="text-xs font-medium text-zinc-500">{{ basename($car->pictures) }}</span>
                                <br>
                                <span class="text-xs text-gray-500">File Size: {{ $formattedFileSize }}</span>
                                <br>
                                <span class="text-xs text-gray-500">{{ $dateAdded }}</span>
                            </div>

                            <button type="button" id="removeImageBtn" class="absolute top-4 right-0 w-6 h-6 flex items-center justify-center text-xs">
                                <img src="{{ asset('/images/delete.png') }}" alt="Delete" class="h-4 w-4">
                            </button>
                        </div>
                    @endif
                </div>
        
                <input type="hidden" name="remove_picture" id="remove_picture" value="0">
                
                <script>
                    document.getElementById('removeImageBtn').addEventListener('click', function() {
                        document.getElementById('imagePreview').style.display = 'none';

                        document.getElementById('remove_picture').value = '1';
                    });
                </script>
            
                    
                <!-- Situation -->
                <div>
                    <label for="situation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.situation') }}</label>
                    <select id="situation" name="situation" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="Active" {{ $car->situation == 'Active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                        <option value="Not Visible" {{ $car->situation == 'Not Visible' ? 'selected' : '' }}>{{ __('messages.not_visible') }}</option>
                        <option value="Inactive" {{ $car->situation == 'Inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                    </select>
                </div>

                <!-- Checkboxes -->
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.options') }}</label>

                    <div class="flex items-center mb-2">
                        <input type="checkbox" id="offering" name="offering" 
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded mr-2"
                            {{ old('offering', $car->offering ?? false) ? 'checked' : '' }}>
                        <label for="offering" class="text-sm font-medium text-gray-700">{{ __('messages.offering') }}</label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="hot_deal" name="hot_deal" 
                            class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded mr-2"
                            {{ old('hot_deal', $car->hot_deal ?? false) ? 'checked' : '' }}>
                        <label for="hot_deal" class="text-sm font-medium text-gray-700">{{ __('messages.hot_deal') }}</label>
                    </div>
                </div>
            </div>
        </div>

        <div id="pricing" class="tab-content hidden max-w-[1280px]">
            <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
        
                <table class="min-w-full w-full bg-white">
                   <thead>
                       <tr>
                           <th class="py-2 px-4 border-b">{{ __('messages.days') }}</th>
                           @foreach($seasons as $season)
                               <th class="py-2 px-4 border-b">{{ $season->title_en }}</th>  {{-- Get Season Name --}}
                           @endforeach
                           <th class="py-2 px-4 border-b text-right">
                               <button type="button" onclick="addNewRow()" class="px-2 py-1 rounded flex items-center text-sm">
                                   <img src="{{ asset('/images/add.png') }}" alt="Add" class="h-4 w-4 mr-1" />
                               </button>
                           </th>
                       </tr>
                   </thead>
                   <tbody id="pricing-table-body" class="even:bg-[#F8F8F8]">

                    {{-- Get Pricing Accordin to Days --}}
                       @foreach($pricing as $day => $seasonPrices)
                       <tr class="odd:bg-white even:bg-[#F8F8F8]">
                           <td class="py-2 px-4 border-b">
                               <input type="number" name="days[]" value="{{ $day }}" class="w-full px-2 py-1 border rounded">
                           </td>
                           @foreach($seasons as $season)
                               <td class="py-2 px-4 border-b">
                                   @php
                                       $price = $seasonPrices->firstWhere('season_id', $season->id)['price'] ?? '';
                                   @endphp
                                   <input type="number" name="prices[{{ $season->id }}][]" value="{{ $price }}" class="w-full px-2 py-1 border rounded">
                               </td>
                           @endforeach
                           <td class="border-b text-center">
                               <button type="button" class="text-red-500 hover:text-red-700" onclick="removeRow(this)">
                                   <img src="{{ asset('/images/delete.png') }}" alt="Delete" class="mr-1" />
                               </button>
                           </td>
                       </tr>
                       @endforeach
                   </tbody>
               </table>     
            </div>
            <div class="mt-4 p-4 bg-gray-50 text-sm text-gray-700 rounded-lg">
            <p><strong>{{ __('messages.days') }}:</strong> {{ __('messages.day') }}</p>
            <p><strong>{{ __('messages.prices') }}:</strong> {{ __('messages.prices') }}</p>
            <p><strong>{{ __('messages.decimal_point') }}:</strong> {{ __('messages.decimal_point') }}</p>
            <p><strong>{{ __('messages.to_delete') }}:</strong> {{ __('messages.to_delete') }}</p>
            </div>
        </div>
        
         <div id="reservation" class="tab-content hidden max-w-[1280px]">
            <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
                <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700"></th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.checkin') }}</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.checkout') }}</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.first_name_last_name') }}</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.edit') }}</th>
                </tr>
                </thead>
                <tbody id="carTableBody">
                    @foreach($reservations as $reservation)
                        <tr class="odd:bg-white even:bg-[#F8F8F8]">
                            <td class="px-4 py-2 border-b text-sm text-gray-700">{{ \Carbon\Carbon::parse($reservation->date_start)->format('j.n.Y') }}</td>
                            <td class="px-4 py-2 border-b text-sm text-gray-700">{{ \Carbon\Carbon::parse($reservation->date_stop)->format('j.n.Y') }}</td>
                            <td class="px-4 py-2 border-b text-sm text-gray-700">{{ $reservation->last_name }} - {{ $reservation->first_name }}</td>
                            <td class="px-4 py-2 border-b text-sm text-gray-700">
                                <a href="{{ route('bookings.edit', $reservation->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                    <img src="{{ asset('/images/edit.png') }}" alt="Edit" class="h-4 w-4">
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
    
        <div id="similar-cars" class="tab-content hidden">
            <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
                <div class="relative w-full">
                    <label for="similar_car" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.select_similar_car') }}</label>
                    <div class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm cursor-pointer flex flex-wrap gap-2 items-center" onclick="toggleCarDropdown()">
                        <div id="selected-cars" class="flex gap-2 flex-wrap">
                            @if ($car->similarCars->isNotEmpty())
                                @foreach ($car->similarCars as $similar_car)
                                    <span class="selected-item bg-indigo-100 text-indigo-600 rounded-full px-2 py-1">{{ $similar_car->title }}</span>
                                @endforeach
                            @else
                                <span class="text-gray-400" id="placeholder">Select Similar Car...</span>
                            @endif
                        </div>
                        <svg class="inline-block h-5 w-5 ml-auto" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                
                    <div id="car-checkbox-dropdown" class="hidden absolute mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg z-10">
                        @foreach($cars as $carOption)
                            <div class="flex items-center px-4 py-2 hover:bg-gray-100">
                                <input 
                                    type="checkbox" 
                                    id="car-{{ $carOption->id }}" 
                                    name="similar_car[]" 
                                    value="{{ $carOption->id }}" 
                                    class="mr-2 rounded text-indigo-600" 
                                    onchange="updateSelectedCars()"
                                    {{ in_array($carOption->id, old('similar_car', $car->similarCars->pluck('id')->toArray())) ? 'checked' : '' }}>
                                <label for="car-{{ $carOption->id }}" class="text-sm font-medium text-gray-700">{{ $carOption->title }}</label>
                            </div>
                        @endforeach
                    </div>                    
                    @error('similar_car[]')
                        <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div> 

        <!-- Save button -->
        <div class="col-span-2 flex justify-end mt-3 space-x-4">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-4 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out px-3 py-2 rounded flex items-center justify-center">
                <img src="{{ asset('/images/ok.png') }}" alt="Button 2" class="h-4 w-4 mr-1" />
                <span>{{ __('messages.update_return') }}</span>
            </button>
        </div>
    </div>
</form>

<script>

    //Tabs 
     document.querySelectorAll('.tabs a').forEach(tab => {
        tab.addEventListener('click', function(e) {
            // Only handle tab switching if the link is a tab (not an "Edit" link)
            if (this.getAttribute('href').startsWith('#')) {
                e.preventDefault(); // Prevent default behavior for tabs
                document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden')); // Hide all tab content
                document.querySelector(this.getAttribute('href')).classList.remove('hidden'); // Show the selected tab content
                document.querySelectorAll('.tabs a').forEach(link => link.classList.remove('border-b-2', 'border-blue-500')); // Remove active styles
                this.classList.add('border-b-2', 'border-blue-500'); // Add active style to the clicked tab
            }
        });
    });



    function toggleDropdown() {
        const dropdown = document.getElementById('checkbox-dropdown');
        dropdown.classList.toggle('hidden');
    }

    function updateSelectedItems() {
        const checkboxes = document.querySelectorAll('#checkbox-dropdown input[type="checkbox"]');
        const selectedItems = document.getElementById('selected-items');
        selectedItems.innerHTML = ''; 

        let hasSelection = false;

        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                hasSelection = true;
                const label = checkbox.nextElementSibling.innerText;

                const tag = document.createElement('span');
                tag.className = 'bg-indigo-100 text-indigo-700 px-2 py-1 rounded flex items-center gap-1 cursor-pointer';

                tag.innerHTML = `${label} <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" onclick="removeSelected('${checkbox.id}')"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>`;
                
                selectedItems.appendChild(tag);
            }
        });

        if (!hasSelection) {
            selectedItems.innerHTML = '<span class="text-gray-400">Select Extras...</span>';
        }
    }

    function removeSelected(checkboxId) {
        const checkbox = document.getElementById(checkboxId);
        checkbox.checked = false; 
        updateSelectedItems(); 
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('checkbox-dropdown');
        const trigger = dropdown.previousElementSibling;
        if (!dropdown.contains(event.target) && !trigger.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });

    function toggleCarDropdown() {
        const dropdown = document.getElementById('car-checkbox-dropdown');
        dropdown.classList.toggle('hidden');
    }

    function updateSelectedCars() {
        const checkboxes = document.querySelectorAll('#car-checkbox-dropdown input[type="checkbox"]');
        const selectedCars = document.getElementById('selected-cars');
        selectedCars.innerHTML = ''; 

        let hasSelection = false;

        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                hasSelection = true;
                const label = checkbox.nextElementSibling.innerText;

                const tag = document.createElement('span');
                tag.className = 'bg-indigo-100 text-indigo-700 px-2 py-1 rounded flex items-center gap-1 cursor-pointer';

                tag.innerHTML = `${label} <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" onclick="removeSelectedCar('${checkbox.id}')"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>`;
                
                selectedCars.appendChild(tag);
            }
        });

        if (!hasSelection) {
            selectedCars.innerHTML = '<span class="text-gray-400">Select Similar Car...</span>';
        }
    }

    function removeSelectedCar(checkboxId) {
        const checkbox = document.getElementById(checkboxId);
        checkbox.checked = false; 
        updateSelectedCars(); 
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('car-checkbox-dropdown');
        const trigger = dropdown.previousElementSibling;
        if (!dropdown.contains(event.target) && !trigger.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });
    // Pricing Function 
    function showInputs() {
        const tableBody = document.querySelector('table tbody');
        if (!tableBody) return;

        const newRow = document.createElement('tr');

        for (let i = 0; i < 6; i++) {
            const newCell = document.createElement('td');
            newCell.className = 'py-2 px-4 border-b';
            const newInput = document.createElement('input');
            newInput.type = 'number';
            newInput.name = i === 0 ? 'days[]' : `prices[${['off_season', 'medium', 'high', 'low', 'extremely_high'][i-1]}][]`;
            newInput.className = 'w-full px-2 py-1 border rounded';
            newCell.appendChild(newInput);
            newRow.appendChild(newCell);
        }

        tableBody.appendChild(newRow);
    }

    function showEditInputs() {
        fetch('/car-seasons')
            .then(response => response.json())
            .then(data => {
                const tableBody = document.querySelector('table tbody');
                if (!tableBody) return;

                if (data.length === 0) return; // Avoid clearing existing data if the response is empty

                tableBody.innerHTML = '';

                const groupedData = data.reduce((acc, season) => {
                    if (!acc[season.days]) {
                        acc[season.days] = { days: season.days, prices: {} };
                    }
                    acc[season.days].prices[season.season_id] = season.price;
                    return acc;
                }, {});

                Object.values(groupedData).forEach(season => {
                    const newRow = document.createElement('tr');

                    // Days input
                    const dayCell = document.createElement('td');
                    dayCell.className = 'py-2 px-4 border-b';
                    const dayInput = document.createElement('input');
                    dayInput.type = 'number';
                    dayInput.name = 'days[]';
                    dayInput.value = season.days;
                    dayInput.className = 'w-full px-2 py-1 border rounded';
                    dayCell.appendChild(dayInput);
                    newRow.appendChild(dayCell);

                    // Price inputs
                    const priceKeys = ['off_season', 'medium', 'high', 'low', 'extremely_high']; 
                    priceKeys.forEach((key, index) => {
                        const priceCell = document.createElement('td');
                        priceCell.className = 'py-2 px-4 border-b';
                        const priceInput = document.createElement('input');
                        priceInput.type = 'number';
                        priceInput.name = `prices[${key}][]`;
                        priceInput.value = season.prices[index + 1] || 0; 
                        priceInput.className = 'w-full px-2 py-1 border rounded';
                        priceCell.appendChild(priceInput);
                        newRow.appendChild(priceCell);
                    });

                    tableBody.appendChild(newRow);
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    }
    </script>

    <script>
     let rowCount = 0;

        function addNewRow() {
            rowCount++; 

            let tableBody = document.getElementById("pricing-table-body");

            let newRow = document.createElement("tr");
            newRow.classList.add("odd:bg-white", "even:bg-[#F8F8F8]");
            newRow.innerHTML = `
                <td class="py-2 px-4 border-b">
                    <input type="number" name="days[${rowCount}]" class="w-full px-2 py-1 border rounded">
                </td>
                <td class="py-2 px-4 border-b">
                    <input type="number" name="prices[off_season][${rowCount}]" class="w-full px-2 py-1 border rounded">
                </td>
                <td class="py-2 px-4 border-b">
                    <input type="number" name="prices[extremely_high][${rowCount}]" class="w-full px-2 py-1 border rounded">
                </td>
                <td class="py-2 px-4 border-b">
                    <input type="number" name="prices[medium][${rowCount}]" class="w-full px-2 py-1 border rounded">
                </td>
                <td class="py-2 px-4 border-b">
                    <input type="number" name="prices[high][${rowCount}]" class="w-full px-2 py-1 border rounded">
                </td>
                <td class="py-2 px-4 border-b">
                    <input type="number" name="prices[low][${rowCount}]" class="w-full px-2 py-1 border rounded">
                </td>
                
                <td class="py-2 px-4 border-b text-center">
                    <button type="button" class="text-red-500 hover:text-red-700" onclick="removeRow(this)">
                        <img src="{{ asset('/images/delete.png') }}" alt="Delete" class="mr-1" />    
                    </button>
                </td>
            `;

            tableBody.appendChild(newRow);
        }

        function removeRow(button) {
            button.closest("tr").remove();
        }
    </script>

@endsection