@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.add_new_car') }}" backLink="{{ route('car_listing') }}" titleimage="/images/return.png" button1Image="/images/return.png" button1Text="Storage" button2Image="/images/return.png" button2Text="Save+Return" />

<form action="{{ route ('store_car') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="tabs">
        <!-- Tab Navigation -->
        <ul class="flex border-b">
            <li class="-mb-px mr-1">
                <a class="text-sm bg-white inline-block py-2 px-4 text-blue-500 hover:text-blue-700 font-semibold border-b-2 border-blue-500" href="#general-info">{{ __('messages.general') }}</a>
            </li>
            <li class="-mb-px mr-1">
                <a class="text-sm bg-white inline-block py-2 px-4 text-blue-500 hover:text-blue-700 font-semibold" href="#pricing">{{ __('messages.pricing') }}</a>
            </li>
            <li class="-mb-px mr-1">
                <a class="text-sm bg-white inline-block py-2 px-4 text-blue-500 hover:text-blue-700 font-semibold" href="#reservation">{{ __('messages.reservations') }}</a>
            </li>
            <li class="-mb-px mr-1">
                <a class="text-sm bg-white inline-block py-2 px-4 text-blue-500 hover:text-blue-700 font-semibold" href="#similar-cars">{{ __('messages.similar_cars') }}</a>
            </li>
        </ul>

        {{-- General Info Tab --}}
        <div id="general-info" class="tab-content">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-white rounded-lg shadow-lg">
                <!-- Title -->
                <div>
                    <label for="title_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_el') }}</label>
                    <input type="text" id="title_el" name="title_el" value="{{ old('title_el') }}" placeholder="Title in Greek" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('title_el')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                @enderror
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title') }}</label>
                    <input type="text" id="title" name="title"  value="{{ old('title') }}" placeholder="Title in English" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    @error('title')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>
                
                <div>
                    <label for="title_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_it') }}</label>
                    <input type="text" id="title_it" name="title_it"  value="{{ old('title_it') }}" placeholder="Title in Italian" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    @error('title_it')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                <!-- Summary title (Model only) -->
                <div>
                    <label for="summary_title" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.summary_title(model only)') }}</label>
                    <input type="text" id="summary_title" name="summary_title"  value="{{ old('summary_title') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    @error('summary_title')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>   
                    @enderror
                </div>

                <!-- Positions -->
                <div>
                    <label for="positions" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.positions') }}</label>
                    <select id="positions" name="positions" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="2">2</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="7">7</option>
                        <option value="9">9</option>
                    </select>
                    @error('positions')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                <!-- Doors -->
                <div>
                    <label for="doors" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.doors') }}</label>
                    <select id="doors" name="doors" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="2">2</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="7">7</option>
                    </select>
                    @error('doors')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                <!-- Air Conditioning -->
                <div>
                    <label for="air_conditioning" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.air_conditioning') }}</label>
                    <select id="air_conditioning" name="air_conditioning" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="Yes">{{ __('messages.yes') }}</option>
                        <option value="No">{{ __('messages.no') }}</option>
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
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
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
                        <option value="Manual" {{ old('type') == 'Manual' ? 'selected' : '' }}>{{ __('messages.manual') }}</option>
                        <option value="Jeep 4x4 open TOP" {{ old('type') == 'Jeep 4x4 open TOP' ? 'selected' : '' }}>{{ __('messages.jeep_4x4_open_top') }}</option>
                        <option value="Open TOP" {{ old('type') == 'Open TOP' ? 'selected' : '' }}>{{ __('messages.open_top') }}</option>
                        <option value="Automatic" {{ old('type') == 'Automatic' ? 'selected' : '' }}>{{ __('messages.automatic') }}</option>
                        <option value="Minibus" {{ old('type') == 'Minibus' ? 'selected' : '' }}>{{ __('messages.minibus') }}</option>
                    </select>
                    @error('type')
                        <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                

                <!-- Motor -->
                <div>
                    <label for="motor" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.motor') }}</label>
                    <input type="text" id="motor" name="motor" value="{{ old('motor') }}" placeholder="100.00" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    @error('motor')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>  
                    @enderror
                </div>

                {{-- Extra Features --}}
                <div class="relative w-full">
                    <label for="extras" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.extras') }}</label>
                    <div class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm cursor-pointer flex flex-wrap gap-2 items-center" onclick="toggleDropdown()">
                        <div id="selected-items" class="flex gap-2 flex-wrap">
                            <span class="text-gray-400" id="placeholder">{{ __('messages.select_extras') }}</span>
                        </div>
                        <svg class="inline-block h-5 w-5 ml-auto" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                
                    <div id="checkbox-dropdown" class="hidden absolute mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg z-10">
                        @foreach($features as $feature)
                            <div class="flex items-center px-4 py-2 hover:bg-gray-100">
                                <input type="checkbox" id="extra-{{ $feature->id }}" name="extras[]" value="{{ $feature->id }}" class="mr-2 rounded text-indigo-600" onchange="updateSelectedItems()">
                                <label for="extra-{{ $feature->id }}" class="text-sm font-medium text-gray-700">{{ $feature->title_en }}</label>
                            </div>
                        @endforeach
                    </div>
                    @error('extras[]')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>   
                    @enderror
                </div>

                <!-- Pictures -->
                <div>
                    <label for="pictures" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.pictures') }}</label>
                    <input type="file" id="pictures" name="pictures" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    @error('pictures')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>   
                    @enderror
                </div>

                <!-- Situation -->
                <div>
                    <label for="situation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.situation') }}</label>
                    <select id="situation" name="situation" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                        <option value="Active" {{ old('situation')== 'Active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                        <option value="Not Visible" {{ old('situation')== 'Not Visible' ? 'selected' : '' }}>{{ __('messages.not_visible') }}</option>
                        <option value="Inactive" {{ old('situation')== 'Inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                    </select>
                </div>

                <!-- Checkboxes -->
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.options') }}</label>
                    <div class="flex items-center mb-2">
                        <input type="checkbox" id="offering" name="offering" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded mr-2">
                        <label for="offering" class="text-sm font-medium text-gray-700">{{ __('messages.offering') }}</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="hot_deal" name="hot_deal" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded mr-2">
                        <label for="hot_deal" class="text-sm font-medium text-gray-700">{{ __('messages.hot_deal') }}</label>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pricing Tab --}}
        <div id="pricing" class="tab-content hidden max-w-[1280px]">
            <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">

                <table class="min-w-full w-full bg-white">
                   <thead>
                       <tr>
                           <th class="py-2 px-4 border-b">{{ __('messages.days') }}</th>
                           <th class="py-2 px-4 border-b">{{ __('messages.off season') }}</th>
                           <th class="py-2 px-4 border-b">{{ __('messages.medium') }}</th>
                           <th class="py-2 px-4 border-b">{{ __('messages.high') }}</th>
                           <th class="py-2 px-4 border-b">{{ __('messages.low') }}</th>
                           <th class="py-2 px-4 border-b">{{ __('messages.extremely high') }}</th>
                           <th class="py-2 px-4 border-b text-right flex space-x-2">
                               <button type="button" onclick="addNewRow()"
                                   class="px-2 py-1 rounded flex items-center text-sm">
                                   <img src="{{ asset('images/add.png') }}" alt="Add" class="h-4 w-4 mr-1" />
                               </button>
                           </th>
                       </tr>
                   </thead>
                   <tbody id="pricing-table-body" class="even:bg-[#F8F8F8]">
                       <tr class="odd:bg-white even:bg-[#F8F8F8]">
                           <td class="py-2 px-4 border-b"><input type="number" name="days[]" class="w-full px-2 py-1 border rounded"></td>
                           <td class="py-2 px-4 border-b"><input type="number" name="prices[off_season][]" class="w-full px-2 py-1 border rounded"></td>
                           <td class="py-2 px-4 border-b"><input type="number" name="prices[medium][]" class="w-full px-2 py-1 border rounded"></td>
                           <td class="py-2 px-4 border-b"><input type="number" name="prices[high][]" class="w-full px-2 py-1 border rounded"></td>
                           <td class="py-2 px-4 border-b"><input type="number" name="prices[low][]" class="w-full px-2 py-1 border rounded"></td>
                           <td class="py-2 px-4 border-b"><input type="number" name="prices[extremely_high][]" class="w-full px-2 py-1 border rounded"></td>
                           <td class="border-b text-center">
                               <button type="button" class="text-red-500 hover:text-red-700" onclick="removeRow(this)">
                                <img src="{{ asset('images/delete.png') }}" alt="Delete" class="mr-1" />
                            </button>
                           </td>
                       </tr>
                   </tbody>
               </table>    
            </div>
            <div class="mt-4 p-4 bg-gray-50 text-sm text-gray-700 rounded-lg">
                <p><strong>{{ __('messages.days') }}</strong> {{ __('messages.day') }}</p>
                <p><strong>{{ __('messages.prices') }}</strong> {{ __('messages.prices') }}</p>
                <p><strong>{{ __('messages.decimal_point') }}</strong> {{ __('messages.decimal_point') }}</p>
                <p><strong>{{ __('messages.to_delete') }}</strong> {{ __('messages.to_delete') }}</p>
            </div>
        </div>
        
        <div id="reservation" class="tab-content hidden max-w-[1280px]">
            <table class="min-w-full table-auto bg-white border border-gray-200 shadow-lg rounded-lg">
                <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.checkin') }}</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.checkout') }}</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.first_name_last_name') }}</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-700">{{ __('messages.edit') }}</th>
                </tr>
                </thead>
                <tbody id="carTableBody">
                    
                </tbody>
            </table>
        </div>

        {{-- Similiar Car Tabs --}}
        <div id="similar-cars" class="tab-content hidden">
            <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
                <div class="relative w-full">
                    <label for="similar_car" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.select_similar_car') }}</label>
                    <div class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm cursor-pointer flex flex-wrap gap-2 items-center" onclick="toggleCarDropdown()">
                        <div id="selected-cars" class="flex gap-2 flex-wrap">
                            <span class="text-gray-400" id="car-placeholder">{{ __('messages.select_similar_car') }}</span>
                        </div>
                        <svg class="inline-block h-5 w-5 ml-auto" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                
                    <div id="car-checkbox-dropdown" class="hidden absolute mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg z-10">
                        @foreach($cars as $car)
                            <div class="flex items-center px-4 py-2 hover:bg-gray-100">
                                <input type="checkbox" id="car-{{ $car->id }}" name="similar_car[]" value="{{ $car->id }}" class="mr-2 rounded text-indigo-600" onchange="updateSelectedCars()">
                                <label for="car-{{ $car->id }}" class="text-sm font-medium text-gray-700">{{ $car->title }}</label>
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
        <div class="col-span-2 flex justify-end mt-3">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out px-3 py-2 rounded flex items-center justify-center">
                <img src="{{ asset('images/ok.png') }}" alt="Button 2" class="h-4 w-4 mr-1" />
                <span>{{ __('messages.save_return') }}</span>
            </button>
        </div>
    </div>

</form>

<script>

    // Tabs 
    document.querySelectorAll('.tabs a').forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
                document.querySelector(this.getAttribute('href')).classList.remove('hidden');
                document.querySelectorAll('.tabs a').forEach(link => link.classList.remove('border-b-2', 'border-blue-500'));
                this.classList.add('border-b-2', 'border-blue-500');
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
            tableBody.innerHTML = '';

            const groupedData = {}; 
            
            data.forEach(season => {
                if (!groupedData[season.days]) {
                    groupedData[season.days] = {
                        days: season.days,
                        prices: {} 
                    };
                }
                
                groupedData[season.days].prices[season.season_id] = season.price;
            });

            Object.values(groupedData).forEach(season => {
                const newRow = document.createElement('tr');

                const dayCell = document.createElement('td');
                dayCell.className = 'py-2 px-4 border-b';
                const dayInput = document.createElement('input');
                dayInput.type = 'number';
                dayInput.name = 'days[]';
                dayInput.value = season.days;
                dayInput.className = 'w-full px-2 py-1 border rounded';
                dayCell.appendChild(dayInput);
                newRow.appendChild(dayCell);

                [1, 2, 3, 4, 5].forEach(seasonType => { 
                    const priceCell = document.createElement('td');
                    priceCell.className = 'py-2 px-4 border-b';
                    const priceInput = document.createElement('input');
                    priceInput.type = 'number';
                    priceInput.name = `prices[${seasonType}][]`;
                    priceInput.value = season.prices[seasonType] || 0; 
                    priceInput.className = 'w-full px-2 py-1 border rounded';
                    priceCell.appendChild(priceInput);
                    newRow.appendChild(priceCell);
                });

                tableBody.appendChild(newRow);
            });
        });
}
</script>

<script>
    function addNewRow() {
        let tableBody = document.getElementById("pricing-table-body");

        let newRow = document.createElement("tr");
        newRow.classList.add("odd:bg-white", "even:bg-[#F8F8F8]");
        newRow.innerHTML = `
            <td class="py-2 px-4 border-b"><input type="number" name="days[]" class="w-full px-2 py-1 border rounded"></td>
            <td class="py-2 px-4 border-b"><input type="number" name="prices[off_season][]" class="w-full px-2 py-1 border rounded"></td>
            <td class="py-2 px-4 border-b"><input type="number" name="prices[medium][]" class="w-full px-2 py-1 border rounded"></td>
            <td class="py-2 px-4 border-b"><input type="number" name="prices[high][]" class="w-full px-2 py-1 border rounded"></td>
            <td class="py-2 px-4 border-b"><input type="number" name="prices[low][]" class="w-full px-2 py-1 border rounded"></td>
            <td class="py-2 px-4 border-b"><input type="number" name="prices[extremely_high][]" class="w-full px-2 py-1 border rounded"></td>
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