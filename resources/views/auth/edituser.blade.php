@extends('layouts.adminmenu')


@section('content')
    <x-navigation title="{{ __('messages.edit_user') }}" backLink="{{ route('cmsuser_index') }}" titleimage="/images/return.png"
        button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="Save + Return" />

    <form action="{{ route('update_cmsuser', $user->id) }}" method="POST">
        @csrf
        @method("PATCH")

         <!-- Username -->
        <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
        <div>
            <label class="block text-sm font-medium text-gray-700">{{ __('messages.username') }}</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="mt-1 p-2 w-full border rounded-lg focus:ring focus:ring-blue-300">
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-medium text-gray-700">{{ __('messages.email') }}</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 p-2 w-full border rounded-lg focus:ring focus:ring-blue-300">
        </div>

        <!-- Password -->
        <div>
            <label class="block text-sm font-medium text-gray-700">{{ __('messages.new_password') }}</label>
            <input type="password" name="password" class="mt-1 p-2 w-full border rounded-lg focus:ring focus:ring-blue-300">
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block text-sm font-medium text-gray-700">{{ __('messages.confirm_password') }}</label>
            <input type="password" name="c_password" class="mt-1 p-2 w-full border rounded-lg focus:ring focus:ring-blue-300">
        </div>

        <!-- Groups -->
        <div class="mb-6 relative">
            <label for="groups" class="block text-sm font-semibold text-gray-800 mb-2">{{ __('messages.select_groups') }}</label>
            <div class="relative w-full">
                <div class="w-full px-4 py-3 border border-gray-300 bg-white rounded-lg shadow-sm text-left focus:ring-indigo-500 focus:border-indigo-500 hover:bg-gray-50 flex justify-between items-center cursor-pointer" onclick="toggleGroupDropdown()">
                    <div id="selected-groups" class="flex gap-2 flex-wrap">
                        @if($user->groups->isEmpty())
                            <span id="placeholder" class="text-gray-400">{{ __('messages.select_groups') }}</span>
                        @else
                            @foreach ($user->groups as $group)
                                <span class="selected-group bg-indigo-100 text-indigo-600 rounded-full px-2 py-1">{{ $group->name }}</span>
                            @endforeach
                        @endif
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06 0L10 10.92l3.71-3.71a.75.75 0 111.06 1.06l-4 4a.75.75 0 01-1.06 0l-4-4a.75.75 0 010-1.06z" clip-rule="evenodd" />
                    </svg>
                </div>
            
                <div id="group-dropdown" class="hidden absolute z-10 w-full bg-white border border-gray-300 rounded-lg shadow-md mt-1 max-h-56 overflow-auto">
                    @foreach ($groups as $group)
                        <div class="flex items-center px-4 py-2 hover:bg-indigo-100">
                            <input type="checkbox" 
                                id="group-{{ $group->id }}" 
                                name="groups[]" 
                                value="{{ $group->id }}" 
                                class="mr-2 group-checkbox rounded text-indigo-600" 
                                onchange="updateSelectedGroups()"
                                @if(in_array($group->id, old('groups', $user->groups->pluck('id')->toArray()))) checked @endif>
                            <label for="group-{{ $group->id }}" class="text-sm font-medium text-gray-700">{{ $group->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        
            @error('groups')
                <div class="mt-2 text-sm text-red-600 font-medium">{{ $message }}</div>
            @enderror
        </div>
              
        <!-- Situation -->
        <div>
            <label class="block text-sm font-medium text-gray-700">{{ __('messages.situation') }}</label>
            <select name="situation" required
                    class="mt-1 p-2 w-full border rounded-lg focus:ring focus:ring-blue-300">
                <option value="Active" {{ $user->status == 'Active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                <option value="Inactive" {{ $user->status == 'Inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                <option value="Temporary" {{ $user->status == 'Temporary' ? 'selected' : '' }}>{{ __('messages.temporary') }}</option>
                <option value="Waiting for Verification" {{ $user->status == 'Waiting for Verification' ? 'selected' : '' }}>{{ __('messages.waiting_for_verification') }}</option>
                <option value="Waiting for Activation" {{ $user->status == 'Waiting for Activation' ? 'selected' : '' }}>{{ __('messages.waiting_for_activation') }}</option>
            </select>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out">
               {{ __('messages.update_user') }}
            </button>
        </div>

    </div>
</form>


<script>
    function toggleGroupDropdown() {
        const dropdown = document.getElementById('group-dropdown');
        dropdown.classList.toggle('hidden');
    }

    function updateSelectedGroups() {
        const checkboxes = document.querySelectorAll('#group-dropdown input[type="checkbox"]');
        const selectedGroups = document.getElementById('selected-groups');
        selectedGroups.innerHTML = '';

        let hasSelection = false;

        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                hasSelection = true;
                const label = checkbox.nextElementSibling.innerText;

                const tag = document.createElement('span');
                tag.className = 'selected-group bg-indigo-100 text-indigo-700 px-2 py-1 rounded flex items-center gap-1 cursor-pointer';

                tag.innerHTML = `${label} <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" onclick="removeGroup('${checkbox.id}')"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>`;
                
                selectedGroups.appendChild(tag);
            }
        });

        if (!hasSelection) {
            selectedGroups.innerHTML = '<span id="placeholder" class="text-gray-400">Select Groups...</span>';
        }
    }

    function removeGroup(checkboxId) {
        const checkbox = document.getElementById(checkboxId);
        checkbox.checked = false; 
        updateSelectedGroups();
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('group-dropdown');
        const trigger = dropdown.previousElementSibling;
        if (!dropdown.contains(event.target) && !trigger.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });

    updateSelectedGroups();
</script>

@endsection


