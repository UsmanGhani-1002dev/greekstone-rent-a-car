@extends('layouts.adminmenu')


@section('content')
<x-navigation title="{{ __('messages.edit_cms_menu') }}" backLink="{{ route('cmsMenu.index') }}" titleimage="/images/return.png" button1Image="


images/ok.png" button1Text="Update" />


<form action="{{ route('cmsMenu.update', $CmsMenu->id)}}" method="POST">
    @csrf
    @include('message')


    <div class="grid grid-cols-1 gap-3 p-6 bg-white rounded-lg shadow-lg">
        <!-- Parent Menu -->
        <div>
            <label for="parent_object" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.parent_object') }}</label>
            <select id="parent_object" name="parent_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <option value="">-- Select Parent --</option>
                @foreach($CmsMenues as $menu)
                    <option value="{{ $menu->id }}"
                        {{ old('parent_id', $CmsMenu->parent_id) == $menu->id ? 'selected' : '' }}>
                        {{ $menu->name_el }}
                    </option>
                @endforeach
            </select>
        </div>
       
        <!-- Name (el) -->
        <div>
            <label for="name_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.name_el') }}</label>
            <input type="text" id="name_el" name="name_el" value="{{ old('name_el', $CmsMenu->name_el) }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            @error('name_el')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Name (en) -->
        <div>
            <label for="name_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.name_en') }}</label>
            <input type="text" id="name_en" name="name_en" value="{{ old('name_en', $CmsMenu->name_en) }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            @error('name_en')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>
        
        <!-- Name (it) -->
        <div>
            <label for="name_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.name_it') }}</label>
            <input type="text" id="name_it" name="name_it" value="{{ old('name_it', $CmsMenu->name_it) }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            @error('name_it')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>


        <!-- Situation -->
        <div>
            <label for="situation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.situation') }}</label>
            <select id="situation" name="situation" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <option value="in_active" {{ $CmsMenu->status == 'in_active' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                <option value="no_link" {{ $CmsMenu->status == 'no_link' ? 'selected' : '' }}>{{ __('messages.no_link') }}</option>
                <option value="unity_menu" {{ $CmsMenu->status == 'unity_menu' ? 'selected' : '' }}>{{ __('messages.unity_menu') }}</option>
                <option value="text" {{ $CmsMenu->status == 'text' ? 'selected' : '' }}>{{ __('messages.text') }}</option>
                <option value="link" {{ $CmsMenu->status == 'link' ? 'selected' : '' }}>{{ __('messages.link') }}</option>
            </select>
        </div>
        <div id="linkInputDiv" class="mt-2 {{ $CmsMenu->status == 'link' ? '' : 'hidden' }}">
            <label for="link" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.enter_link') }}</label>
            <input type="text" id="link" name="link" value="{{ old('link', $CmsMenu->link) }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
        </div>
        <div id="textDropdownDiv" class="{{ $CmsMenu->status == 'text' ? '' : 'hidden' }}">
            <label for="textDropdown" class="block text-sm font-medium text-gray-700">Select Option</label>
            <select id="textDropdown" name="info_key"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @foreach($CmsInfos as $CmsInfo)
                    <option value="{{ $CmsInfo->key }}" {{ $CmsMenu->info_key == $CmsInfo->key ? 'selected' : '' }}>
                        {{ $CmsInfo->key }}
                    </option>
                @endforeach
            </select>
        </div>
       
        <div id="unityMenuDiv" class="{{ $CmsMenu->status == 'unity_menu' ? '' : 'hidden' }}">
            <label for="unity_options" class="block text-sm font-medium text-gray-700">Select Controller</label>
            <select id="unity_options" name="unity_options"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @foreach($controllers as $controller)
                    <option value="{{ $controller }}" {{ $CmsMenu->controller == $controller ? 'selected' : '' }}>
                        {{ $controller }}
                    </option>
                @endforeach
            </select>
        </div>
       




        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md">
                <span>{{ __('messages.update') }}</span>
            </button>
        </div>
    </div>
</form>
<script>
    document.getElementById('situation').addEventListener('change', function () {
        let linkInputDiv = document.getElementById('linkInputDiv');
        if (this.value === 'link') {
            linkInputDiv.classList.remove('hidden');
        } else {
            linkInputDiv.classList.add('hidden');
        }
    });
</script>


<script>
    document.getElementById('situation').addEventListener('change', function () {
        let linkInputDiv = document.getElementById('linkInputDiv');
        let textDropdownDiv = document.getElementById('textDropdownDiv');
        let unityMenuDiv = document.getElementById('unityMenuDiv');


        if (this.value === 'link') {
            linkInputDiv.classList.remove('hidden');
            textDropdownDiv.classList.add('hidden');
            unityMenuDiv.classList.add('hidden');
        } else if (this.value === 'text') {
            textDropdownDiv.classList.remove('hidden');
            linkInputDiv.classList.add('hidden');
            unityMenuDiv.classList.add('hidden');
        } else if (this.value === 'unity_menu') {
            unityMenuDiv.classList.remove('hidden');
            linkInputDiv.classList.add('hidden');
            textDropdownDiv.classList.add('hidden');
        } else {
            linkInputDiv.classList.add('hidden');
            textDropdownDiv.classList.add('hidden');
            unityMenuDiv.classList.add('hidden');
        }
    });
</script>


@endsection


