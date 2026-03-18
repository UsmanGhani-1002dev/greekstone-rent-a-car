@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.add_new_banner') }}" backLink="{{ route('banner_listing') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.save_return') }}" />

<form action="{{ route('banner_store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
        <!-- Title_el -->
        <div>
            <label for="bannertitleEl" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_el') }}</label>
            <input type="text" id="bannertitleEl" name="dataBannertitle_el" value="{{ old('dataBannertitle_el') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('dataBannertitle_el')
                    <div class="text-sm font-semibold text-red-600">{{ "The Title(el) field is required." }}</div>            
                @enderror
        </div>
        
         <!-- Subtitle_el -->
        <div>
            <label for="BannerSubtitleEl" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subtitle_el') }}</label>
            <input type="text" id="BannerSubtitleEl" name="dataBannersubtitle_el" value="{{ old('dataBannersubtitle_el') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('dataBannersubtitle_el')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>            
            @enderror
        </div>

        <!-- Summary_el -->
        <div>
            <label for="BannerSummaryEl" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.summary_greek') }}</label>
            <textarea id="BannerSummaryEl" name="dataBannersummary_el"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">{{ old('data[Banner][summary_el]') }}</textarea>
                @error('dataBannersummary_el')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>            
            @enderror
        </div>

        <!-- Title_en -->
        <div>
            <label for="BannerTitleEn" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_en') }}</label>
            <input type="text" id="BannerTitleEn" name="dataBannertitle_en" value="{{ old('dataBannertitle_en') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('dataBannertitle_en')
                    <div class="text-sm font-semibold text-red-600">{{ "The Title(en) field is required." }}</div>            
                @enderror
        </div>
        
        <!-- Subtitle_en -->
        <div>
            <label for="BannerSubtitleEn" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subtitle_en') }}</label>
            <input type="text" id="BannerSubtitleEn" name="dataBannersubtitle_en" value="{{ old('dataBannersubtitle_en') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('dataBannersubtitle_en')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>            
            @enderror
        </div>

        <!-- Summary_en -->
        <div>
            <label for="BannerSummaryEn" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.summary') }}</label>
            <textarea id="BannerSummaryEn" name="dataBannersummary_en"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">{{ old('data[Banner][summary_en]') }}</textarea>
                @error('dataBannersummary_el')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>            
            @enderror
        </div>  
        
        <!-- Title_it -->
        <div>
            <label for="BannerTitleIt" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_it') }}</label>
            <input type="text" id="BannerTitleIt" name="dataBannertitle_it" value="{{ old('dataBannertitle_it') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                @error('dataBannertitle_it')
                    <div class="text-sm font-semibold text-red-600">{{ "The Title(it) field is required." }}</div>            
                @enderror
        </div>

        <!-- Subtitle_it -->
        <div>
            <label for="BannerSubtitleIt" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subtitle_it') }}</label>
            <input type="text" id="BannerSubtitleIt" name="dataBannersubtitle_it" value="{{ old('dataBannersubtitle_it') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('dataBannersubtitle_it')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>            
            @enderror
        </div>

        <!-- Summary_it -->
        <div>
            <label for="BannerSummaryIt" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.summary_it') }}</label>
            <textarea id="BannerSummaryIt" name="dataBannersummary_it"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">{{ old('data[Banner][summary_it]') }}</textarea>
                @error('dataBannersummary_it')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>            
            @enderror
        </div>

        {{-- Picture --}}
        <div>
            <label for="BannerImage" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.picture') }}</label>
            <input type="file" id="BannerImage" name="dataBannerimage" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('dataBannerimage')
            <div class="text-sm font-semibold text-red-600">{{ "Banner picture is required." }}</div>   
            @enderror
        </div>

        <!-- Status -->
        <div>
            <label for="BannerStatus" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.situation') }}</label>
            <select id="BannerStatus" name="dataBannerstatus" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                <option value="active" {{ old('dataBannerstatus') == 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                <option value="not_visible" {{ old('dataBannerstatus') == 'not_visible' ? 'selected' : '' }}>{{ __('messages.not_visible') }}</option>
                <option value="inactive" {{ old('dataBannerstatus') == 'inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
            </select>            
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit"
                class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                <img src="{{ asset('/images/ok.png') }}" alt="Submit" class="h-4 w-4 mr-2">
                <span>{{ __('messages.save_banner') }}</span>
            </button>
        </div>
    </div>
</form>


<style>
        /* Hide the CKEditor security warning box */
        .cke_notification_warning {
            display: none !important;
        }
</style>
<script src="https://cdn.ckeditor.com/4.16.2/standard-all/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        try {
            console.log('Initializing CKEditor 4.16.2...');

            const textareaEl = document.getElementById('BannerSummaryEl');
            const textareaEn = document.getElementById('BannerSummaryEn');
             const textareaIt = document.getElementById('BannerSummaryIt');


            const config = {
                height: 200,
                extraPlugins: 'justify,tab,font,colorbutton,colordialog,link',
                toolbar: [
                    { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
                    { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote'] },
                    { name: 'alignment', items: ['JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'] },
                    { name: 'lineheight', items: ['LineHeight'] }, 
                    { name: 'styles', items: ['Format', 'Font', 'FontSize'] },
                    { name: 'colors', items: ['TextColor', 'BGColor'] },
                    { name: 'links', items: ['Link', 'Unlink'] },
                    { name: 'insert', items: ['Image', 'Table', 'HorizontalRule'] },
                    { name: 'editing', items: ['Scayt'] },
                    { name: 'tools', items: ['Maximize', 'ShowBlocks'] },
                    { name: 'document', items: ['Source'] }
                ],
                enterMode: CKEDITOR.ENTER_P, 
                shiftEnterMode: CKEDITOR.ENTER_BR, 
                fontSize_sizes: '10/10px;12/12px;14/14px;16/16px;18/18px;20/20px;24/24px;28/28px;32/32px;36/36px;40/40px;46/46px;',
                line_height: "1;1.2;1.5;2;2.5;3", 
                tabSpaces: 4, 
                removeButtons: '', 
                removePlugins: 'elementspath', 
                resize_enabled: true,
                notification: {
                    duration: 0
                }
            };

            if (textareaEl) CKEDITOR.replace('BannerSummaryEl', config);
            if (textareaEn) CKEDITOR.replace('BannerSummaryEn', config);
            if (textareaIt) CKEDITOR.replace('BannerSummaryIt', config);

            console.log('CKEditor initialization complete');
        } catch (err) {
            console.error('Error initializing CKEditor:', err);
        }
    });
</script>


@endsection