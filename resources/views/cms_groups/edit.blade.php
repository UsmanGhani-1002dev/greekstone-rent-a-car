@extends('layouts.adminmenu')


@section('content')
<x-navigation title="{{ __('messages.group') }} : {{ $role->name }}" backLink="{{ route('roles.index') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="Save + Return" />


    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')
   
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
   
        <div class="p-6 bg-white rounded-lg shadow-lg">
           
            <!-- Role Name -->
            <div class="mb-6 flex items-center">
                <label for="name" class="block text-sm font-semibold text-gray-700 w-1/4">{{ __('messages.role_name') }}</label>
                <input type="text" id="name" name="name" value="{{ $role->name }}"
                    class="w-3/4 px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" required>
                @error('name')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
   
            <!-- Rights Selection -->
        <div class="flex items-center mb-6">
            <label for="rights" class="block text-sm font-semibold text-gray-700 mb-1 w-1/4">{{ __('messages.select_rights') }}</label>

            <div class="w-3/4 relative">
                <div class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm cursor-pointer flex flex-wrap gap-2 items-center" onclick="toggleDropdown('rights-dropdown')">
                    <div id="selected-rights" class="flex gap-2 flex-wrap">
                        @if (!empty($selectedRights))
                            @foreach ($selectedRights as $right)
                                <span class="selected-item bg-indigo-100 text-indigo-600 rounded px-2 py-1 flex items-center">
                                    {{ ucfirst($right) }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" onclick="removeSelectedItem('{{ $right }}')">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </span>
                            @endforeach
                        @else
                            <span class="text-gray-400" id="rights-placeholder">{{ __('messages.select_rights') }}...</span>
                        @endif
                    </div>
                    <!-- Dropdown Icon -->
                    <svg class="inline-block h-5 w-5 ml-auto" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </div>


                <!-- Rights Options Dropdown -->
                <div id="rights-dropdown" class="hidden absolute mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg z-10">
                    @foreach($rightsOptions as $right)
                        <div class="flex items-center px-4 py-2 hover:bg-gray-100">
                            <input type="checkbox"
                                id="right-{{ $right }}"
                                name="rights[]"
                                value="{{ $right }}"
                                class="mr-2 rounded text-indigo-600"
                                onchange="updateSelectedItems('rights')"
                                {{ in_array($right, $selectedRights) ? 'checked' : '' }}>
                            <label for="right-{{ $right }}" class="text-sm font-medium text-gray-700">{{ ucfirst($right) }}</label>
                        </div>
                    @endforeach
                </div>
            </div>


            @error('rights')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>


   
            <!-- Default Checkbox -->
            <div class="flex items-center mb-6">
                <label for="default" class="block text-sm font-medium text-gray-700 w-1/4"></label>
                <div class="w-3/4 flex items-center">
                    <input type="hidden" name="default" value="0">
                    <input type="checkbox" id="default" name="default" value="1"
                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded" {{ $role->default ? 'checked' : '' }}>
                    <label for="default" class="ml-2 text-sm font-medium text-gray-700">{{ __('messages.set_as_default') }}</label>
                </div>
            </div>
   
            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                    <img src="{{ asset('/images/ok.png') }}" alt="Submit" class="h-4 w-4 mr-1" />
                    <span>{{ __('messages.update_role') }}</span>
                </button>
            </div>
        </div>
    </form>
   
   


<script>
     function toggleDropdown(dropdownId) {
        const dropdown = document.getElementById(dropdownId);
        dropdown.classList.toggle('hidden');
    }


    function updateSelectedItems(type) {
        const selectedItemsContainer = document.getElementById(`selected-${type}`);
        const checkboxes = document.querySelectorAll(`input[name="${type}[]"]`);
        const placeholder = document.getElementById(`${type}-placeholder`);


        selectedItemsContainer.innerHTML = '';


        let hasSelectedItems = false;


        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                hasSelectedItems = true;
                const label = document.querySelector(`label[for="${checkbox.id}"]`).innerText;
                const selectedItem = `
                    <span class="selected-item bg-indigo-100 text-indigo-600 rounded-sm px-2 py-1 flex items-center">
                        ${label}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1 cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" onclick="removeSelectedItem('${checkbox.value}')">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </span>`;
                selectedItemsContainer.innerHTML += selectedItem;
            }
        });


        if (!hasSelectedItems) {
            placeholder.style.display = 'block';
        } else {
            placeholder.style.display = 'none';
        }
    }


    function removeSelectedItem(value) {
        // Uncheck the corresponding checkbox
        const checkbox = document.querySelector(`input[value="${value}"]`);
        if (checkbox) {
            checkbox.checked = false;
            updateSelectedItems('rights');
        }
    }


    document.addEventListener('click', function (event) {
        const dropdowns = ['rights-dropdown'];
        dropdowns.forEach(id => {
            const dropdown = document.getElementById(id);
            const isClickInside = dropdown.parentElement.contains(event.target);


            if (!isClickInside) {
                dropdown.classList.add('hidden');
            }
        });
    });
</script>


@endsection
    