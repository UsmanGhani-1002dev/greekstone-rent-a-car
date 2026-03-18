@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.users') }}" backLink="{{ route('cmsuser_index') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="Save + Return" />

<form action="{{ route('cmsuser_store') }}" method="POST">
    @csrf

    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
        <!-- Username -->
        <div class="">
            <label for="username" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.username') }}</label>
            <input type="text" id="username" name="username" placeholder="{{ __('messages.username_placeholder') }}" value="{{ old('username') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"> 
            @error('username')
            <div class="text-red-500 text-sm font-semibold">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="">
            <label for="email" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.email') }}</label>
            <input type="email" id="email" name="email" placeholder="{{ __('messages.email_placeholder') }}" value="{{ old('email') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @error('email')
            <div class="text-red-500 text-sm font-semibold">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="">
            <label for="password" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.password') }}</label>
            <input type="password" id="password" name="password" placeholder="{{ __('messages.password_placeholder') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @error('password')
            <div class="text-red-500 text-sm font-semibold">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="">
            <label for="password_confirmation" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.confirm_password') }}</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="{{ __('messages.confirm_password_placeholder') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @error('password_confirmation')
            <div class="text-red-500 text-sm font-semibold">{{ $message }}</div>
            @enderror
        </div>

        <!-- Groups -->
        <div class="relative w-full">
            <label for="groups" class="block text-sm font-semibold text-gray-700 mb-1">{{ __('messages.groups') }}</label>
            <div class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm cursor-pointer flex flex-wrap gap-2 items-center" onclick="toggleGroupsDropdown()">
                <div id="selected-groups" class="flex gap-2 flex-wrap">
                    <span class="text-gray-400" id="group-placeholder">{{ __('messages.select_groups') }}</span>
                </div>
                <svg class="inline-block h-5 w-5 ml-auto" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </div>
            
            <div id="group-checkbox-dropdown" class="hidden absolute mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg z-10">
                @foreach($cmsgroups as $cmsgroup)
                    <div class="flex items-center px-4 py-2 hover:bg-gray-100">
                        <input type="checkbox" id="group-{{ $cmsgroup->id }}" name="groups[]" value="{{ $cmsgroup->id }}" class="mr-2 rounded text-indigo-600" onchange="updateSelectedGroups()">
                        <label for="group-{{ $cmsgroup->id }}" class="text-sm font-medium text-gray-700">{{ $cmsgroup->name }}</label>
                    </div>
                @endforeach
            </div>
            
            @error('groups[]')
            <div class="text-sm font-semibold text-red-600">{{ $message }}</div>   
            @enderror
        </div>        
        

        <!-- Situation -->
        <div class="">
            <label for="situation" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.situation') }}</label>
            <select id="situation" name="situation" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="Inactive" {{ old('situation') == 'Inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                <option value="Temporary" {{ old('situation') == 'Temporary' ? 'selected' : '' }}>{{ __('messages.temporary') }}</option>
                <option value="Waiting for Verification" {{ old('situation') == 'Waiting for Verification' ? 'selected' : '' }}>{{ __('messages.waiting_for_verification') }}</option>
                <option value="Waiting for Activation" {{ old('situation') == 'Waiting for Activation' ? 'selected' : '' }}>{{ __('messages.waiting_for_activation') }}</option>
                <option value="Active" {{ old('situation') == 'Active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
            </select>
            @error('situation')
            <div class="text-red-500 text-sm font-semibold">{{ $message }}</div>
            @enderror
        </div>        

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out">
                {{ __('messages.add_user') }}
            </button>
        </div>
    </div>
</form>

<script>
function toggleGroupsDropdown() {
    const dropdown = document.getElementById('group-checkbox-dropdown');
    dropdown.classList.toggle('hidden');
}

function updateSelectedGroups() {
    const checkboxes = document.querySelectorAll('#group-checkbox-dropdown input[type="checkbox"]');
    const selectedItems = document.getElementById('selected-groups');
    selectedItems.innerHTML = ''; // Clear current selections

    let hasSelection = false;

    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            hasSelection = true;
            const label = checkbox.nextElementSibling.innerText;

            const tag = document.createElement('span');
            tag.className = 'bg-indigo-100 text-indigo-700 px-2 py-1 rounded flex items-center gap-1 cursor-pointer';

            tag.innerHTML = `${label} <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" onclick="removeGroupSelected('${checkbox.id}')"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>`;

            selectedItems.appendChild(tag);
        }
    });

    if (!hasSelection) {
        selectedItems.innerHTML = '<span class="text-gray-400">Select Groups...</span>';
    }
}

function removeGroupSelected(checkboxId) {
    const checkbox = document.getElementById(checkboxId);
    checkbox.checked = false;
    updateSelectedGroups(); // Update the displayed selected items
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('group-checkbox-dropdown');
    const trigger = dropdown.previousElementSibling;
    if (!dropdown.contains(event.target) && !trigger.contains(event.target)) {
        dropdown.classList.add('hidden');
    }
});

</script>

@endsection
