@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.add_new_page') }}" backLink="{{ route('cmsinfo_lisitng') }}" titleimage="/images/return.png" button1Image="/images/return.png" button1Text="Storage" button2Image="/images/return.png" button2Text="Save+Return" />
<!--<script src="https://cdn.tiny.cloud/1/a0zkz4nv53zi47ftmyc6zq1ux84q6s4pb5vs45nwg2fy5djd/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>-->

@include('message')

<form action="{{ route('cmsinfo_store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">

        <!-- Key Field -->
        <div>
            <label for="key" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.key') }}</label>
            <input type="text" name="key" id="key" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('key')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Title (el) -->
        <div>
            <label for="title_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_el') }}</label>
            <input type="text" name="title_el" id="title_el" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('title_el')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Subtitle (Greek) -->
        <div>
            <label for="subtitle_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subtitle_el') }}</label>
            <input type="text" name="subtitle_el" id="subtitle_el" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('subtitle_el')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Text (el) -->
        <div>
            <label for="text_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.text_el') }}</label>
            <textarea name="text_el" id="text_el" rows="20" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"></textarea>
            @error('text_el')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>  

        <!-- Title (en) -->
        <div>
            <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_en') }}</label>
            <input type="text" name="title_en" id="title_en" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('title_en')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>  

        <!-- Subtitle (en) -->
        <div>
            <label for="subtitle_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subtitle_en') }}</label>
            <input type="text" name="subtitle_en" id="subtitle_en" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('subtitle_en')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Text (en) -->
        <div>
            <label for="text_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.text_en') }}</label>
            <textarea name="text_en" id="text_en" rows="20" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"></textarea>
            @error('text_en')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>
        
        <!-- Title (it) -->
        <div>
            <label for="title_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_it') }}</label>
            <input type="text" name="title_it" id="title_it" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('title_it')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Subtitle (it) -->
        <div>
            <label for="subtitle_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subtitle_it') }}</label>
            <input type="text" name="subtitle_it" id="subtitle_it" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('subtitle_it')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Text (it) -->
        <div>
            <label for="text_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.text_it') }}</label>
            <textarea name="text_it" id="text_it" rows="20" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"></textarea>
            @error('text_it')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Icon -->
        <div>
            <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.icon') }}</label>
            <input type="file" name="icon" id="icon" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('icon')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Background -->
        <div>
            <label for="background" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.background') }}</label>
            <input type="file" name="background" id="background" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('background')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Picture -->
        <div>
            <label for="picture" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.pictures') }}</label>
            <input type="file" name="picture[]" id="picture" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" multiple>
            @error('picture')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <table id="imagePreviewTable" class="min-w-full table-auto border-collapse border border-gray-300 mt-4 hidden">
            <thead>
                <tr class="bg-gray-50">
                    <th class="px-4 py-2 border border-gray-300"></th>
                    <th class="px-4 py-2 border border-gray-300">{{ __('messages.filename') }}</th>
                    <th class="px-4 py-2 border border-gray-300">{{ __('messages.caption_greek') }}</th>
                    <th class="px-4 py-2 border border-gray-300">{{ __('messages.caption_english') }}</th>
                </tr>
            </thead>
            <tbody id="imagePreviewContainer">
                <!-- Dynamic Content Here -->
            </tbody>
        </table>
        
        <script>
            document.getElementById('picture').addEventListener('change', function(event) {
                const table = document.getElementById('imagePreviewTable');
                const container = document.getElementById('imagePreviewContainer');
                container.innerHTML = '';
        
                if (event.target.files.length > 0) {
                    table.classList.remove('hidden'); 
                } else {
                    table.classList.add('hidden');
                }
        
                Array.from(event.target.files).forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const row = document.createElement('tr');
                        row.className = 'bg-white hover:bg-[#E0FFFF]';

                        const imageCell = document.createElement('td');
                        imageCell.className = 'px-4 py-2 border border-gray-300';
                        const image = document.createElement('img');
                        image.src = e.target.result;
                        image.alt = file.name;
                        image.className = 'w-24 h-24 object-contain';
                        imageCell.appendChild(image);
        
                        const filenameCell = document.createElement('td');
                        filenameCell.className = 'px-4 py-2 border border-gray-300';

                        const fileNameDiv = document.createElement('div');
                        fileNameDiv.className = 'text-md text-gray-900';
                        fileNameDiv.innerText = `${file.name}`;

                        const fileSizeDiv = document.createElement('div');
                        fileSizeDiv.className = 'text-sm text-gray-500';
                        fileSizeDiv.innerText = `${(file.size / 1024).toFixed(2)} KB`;

                        const fileTypeDiv = document.createElement('div');
                        fileTypeDiv.className = 'text-sm text-gray-500';
                        fileTypeDiv.innerText = `${file.type}`;

                        filenameCell.appendChild(fileNameDiv);
                        filenameCell.appendChild(fileSizeDiv);
                        filenameCell.appendChild(fileTypeDiv);

                        if (file.type.startsWith('image/')) {
                            const img = new Image();
                            const url = URL.createObjectURL(file);
                            
                            img.onload = function() {
                                const dimensionsDiv = document.createElement('div');
                                dimensionsDiv.className = 'text-sm text-gray-500';
                                dimensionsDiv.innerText = `${img.width} x ${img.height} px`;
                                filenameCell.appendChild(dimensionsDiv);

                                URL.revokeObjectURL(img.src);
                            };

                            img.src = url;
                        }
        
                        const captionElCell = document.createElement('td');
                        captionElCell.className = 'px-4 py-2 border border-gray-300';
                        const captionElInput = document.createElement('input');
                        captionElInput.type = 'text';
                        captionElInput.name = `caption_el[${index}]`;
                        captionElInput.placeholder = `Enter Greek caption for ${file.name}`;
                        captionElInput.className = 'w-full px-4 py-2 border border-gray-300 rounded-lg';
                        captionElCell.appendChild(captionElInput);

                        const captionEnCell = document.createElement('td');
                        captionEnCell.className = 'px-4 py-2 border border-gray-300';
                        const captionEnInput = document.createElement('input');
                        captionEnInput.type = 'text';
                        captionEnInput.name = `caption_en[${index}]`;
                        captionEnInput.placeholder = `Enter English caption for ${file.name}`;
                        captionEnInput.className = 'w-full px-4 py-2 border border-gray-300 rounded-lg';
                        captionEnCell.appendChild(captionEnInput);
        
                        row.appendChild(imageCell);
                        row.appendChild(filenameCell);
                        row.appendChild(captionElCell);
                        row.appendChild(captionEnCell);
        
                        container.appendChild(row);
                    };
                    reader.readAsDataURL(file);
                });
            });
        </script>        
           

        <!-- Meta Keywords -->
        <div>
            <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.meta_keywords') }}</label>
            <input type="text" name="meta_keywords" id="meta_keywords" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('meta_keywords')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Situation -->
        <div>
            <label for="status" class="text-sm font-medium text-gray-700 mb-1">{{ __('messages.status') }}</label>
            <select name="status" id="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                <option value="inactive">{{ __('messages.inactive') }}</option>           
                <option value="not_visible">{{ __('messages.not_visible') }}</option>      
                <option value="active">{{ __('messages.active') }}</option>           
                <option value="active_menu">{{ __('messages.active_menu') }}</option>    
            </select>
            @error('status')
            <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>
        
          
        <!-- Submit Button -->
         <div class="flex justify-end mt-6">
            <button type="submit"
                class="w-full bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                <img src="{{ asset('/images/ok.png') }}" alt="Submit" class="h-4 w-4 mr-2">
                <span>{{ __('messages.submit') }}</span>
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

            const textareaEl = document.getElementById('text_el');
            const textareaEn = document.getElementById('text_en');
            const textareaIt = document.getElementById('text_it');


            const config = {
                height: 400,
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

            if (textareaEl) CKEDITOR.replace('text_el', config);
            if (textareaEn) CKEDITOR.replace('text_en', config);
            if (textareaIt) CKEDITOR.replace('text_it', config);

            console.log('CKEditor initialization complete');
        } catch (err) {
            console.error('Error initializing CKEditor:', err);
        }
    });
</script>

@endsection