@extends('layouts.adminmenu')


@section('content')
<x-navigation title="{{ __('messages.add_cms_menu') }}" backLink="{{ route('cmsMenu.index') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.save_return') }}" />


<form action="{{ route('cmsMenu.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('message')
    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
        <div>
            <label for="parent_object" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.parent_object') }}</label>
            <select id="parent_object" name="parent_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                <option value="">-- Select parent --</option>
                @foreach($CmsMenues as $CmsMenu)
                    <option value="{{ $CmsMenu->id }}">{{ $CmsMenu->name_el }}</option>
                @endforeach
            </select>          
        </div>
        <!-- Title_el -->
        <div>
            <label for="bannertitleEl" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.name_el') }}</label>
            <input type="text" id="name_el" name="name_el" value="{{ old('name_el') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('name_el')
                    <div class="text-sm font-semibold text-red-600">{{ "The name (el) field is required." }}</div>            
                @enderror
        </div>
        
        <div>
            <label for="bannertitleEl" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.name_en') }}</label>
            <input type="text" id="name_en" name="name_en" value="{{ old('name_en') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('name_en')
                    <div class="text-sm font-semibold text-red-600">{{ "The name (en) field is required." }}</div>            
                @enderror
        </div>
        
        <div>
            <label for="name_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.name_it') }}</label>
            <input type="text" id="name_it" name="name_it" value="{{ old('name_it') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('name_it')
                    <div class="text-sm font-semibold text-red-600">{{ "The name (it) field is required." }}</div>
                @enderror
        </div>

        <div>
            <label for="situation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.situation') }}</label>
            <select id="situation" name="situation"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                <option value="in_active" {{ old('situation') == 'in_active' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                <option value="no_link" {{ old('situation') == 'no_link' ? 'selected' : '' }}>{{ __('messages.no_link') }}</option>
                <option value="unity_menu" {{ old('situation') == 'unity_menu' ? 'selected' : '' }}>{{ __('messages.unity_menu') }}</option>
                <option value="text" {{ old('situation') == 'text' ? 'selected' : '' }}>{{ __('messages.text') }}</option>
                <option value="link" {{ old('situation') == 'link' ? 'selected' : '' }}>{{ __('messages.link') }}</option>
            </select>
        </div>
        
        <!-- Unity Menu Dropdown + Checkbox -->
        <div id="unityMenuDiv" class="hidden flex flex-col gap-2">
            <div class="w-70">
                <label for="unity_options" class="block text-sm font-medium text-gray-700">Unity</label>
                <select id="unity_options" name="unity_options"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    <option value="">-</option>
                    @foreach($controllers as $controller)
                        <option value="{{ $controller }}">{{ $controller }}</option>
                    @endforeach
                </select>
            </div>
        
            <!-- Default Checkbox (Now inside unityMenuDiv) -->
            <div id="checkboxContainer" class="flex items-center hidden mt-4">
                <input type="hidden" name="default" value="0">
                <input type="checkbox" id="default" name="default" value="1" checked class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                <label for="default" class="ml-2 text-sm font-semibold text-gray-700" >{{ __('messages.main_unit_page') }}</label>
            </div>
        </div>

         <!-- Select Text Dropdown -->
         <div id="textDropdownDiv" class="hidden flex items-center gap-2">
            <div class="w-70">
                <label for="textDropdown" class="block text-sm font-medium text-gray-700">{{ __('messages.text') }}</label>
                <select id="textDropdown" name="info_key"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                    <option value="">-</option>
                    @foreach($CmsInfos as $CmsInfo)
                        <option value="{{ $CmsInfo->key }}">{{ $CmsInfo->key }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        
        <!-- Link Input -->
        <div id="linkInputDiv" class="mt-2 hidden">
            <label for="link" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.enter_link') }}</label>
            <input type="text" id="link" name="link" value="{{ old('link') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
        </div>
        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit"
                class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                <img src="{{ asset('/images/ok.png') }}" alt="Submit" class="h-4 w-4 mr-2">
                <span>{{ __('messages.save') }}</span>
            </button>
        </div>
    </div>
</form>


<script>
    document.getElementById('situation').addEventListener('change', function () {
        let unityMenuDiv = document.getElementById('unityMenuDiv');
        let linkInputDiv = document.getElementById('linkInputDiv');
        let textDropdownDiv = document.getElementById('textDropdownDiv');
        let checkboxContainer = document.getElementById('checkboxContainer');

        if (this.value === 'unity_menu') {
            unityMenuDiv.classList.remove('hidden'); // Show Unity Menu Dropdown
            checkboxContainer.classList.remove('hidden'); // Show checkbox
            linkInputDiv.classList.add('hidden'); // Hide link input
            textDropdownDiv.classList.add('hidden'); // Hide text dropdown
        } else if (this.value === 'link') {
            linkInputDiv.classList.remove('hidden'); // Show link input field
            unityMenuDiv.classList.add('hidden'); // Hide Unity Menu Dropdown
            checkboxContainer.classList.add('hidden'); // Hide checkbox
            textDropdownDiv.classList.add('hidden'); // Hide text dropdown
        } else if (this.value === 'text') {
            textDropdownDiv.classList.remove('hidden'); // Show Text Dropdown
            unityMenuDiv.classList.add('hidden'); // Hide Unity Menu Dropdown
            linkInputDiv.classList.add('hidden'); // Hide link input
            checkboxContainer.classList.add('hidden'); // Hide checkbox
        } else {
            unityMenuDiv.classList.add('hidden'); 
            linkInputDiv.classList.add('hidden');
            textDropdownDiv.classList.add('hidden');
            checkboxContainer.classList.add('hidden'); // Hide checkbox
        }
    });
</script>


@endsection
