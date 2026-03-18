@extends('layouts.adminmenu')


@section('content')
<x-navigation title="{{ __('messages.edit_page') }} : {{ $cmsInfo->key }}" backLink="{{ route('cmsinfo_lisitng') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="{{ __('messages.storage') }}" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.save_return') }}" />

@include('message')

<form action="{{ route('cmsinfo_update', $cmsInfo->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="grid grid-cols-1 gap-4 p-6 bg-white rounded-lg shadow-lg">
        <!-- Key Field -->
        <div>
            <label for="key" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.key') }}</label>
            <input type="text" name="key" id="key" value="{{$cmsInfo->key}}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
            @error('key')
                <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Title (el) & Title (en) -->
        <div class="grid gap-4">
            <div>
                <label for="title_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_el') }}</label>
                <input type="text" name="title_el" id="title_el" value="{{$cmsInfo->title_el}}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                @error('title_el')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="subtitle_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subtitle_greek') }}</label>
                <input type="text" name="subtitle_el" value="{{$cmsInfo->subtitle_el}}" id="subtitle_el" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                @error('subtitle_el')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
            
        </div>

        <!-- Subtitle (el) & Subtitle (en) -->
        <div class="grid gap-4">  
            <div>
                <label for="text_el" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.text_el') }}</label>
                <textarea name="text_el" id="text_el" rows="20" class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{$cmsInfo->text_el}}</textarea>
                @error('text_el')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
           
            <div>
                <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_en') }}</label>
                <input type="text" name="title_en" id="title_en" value="{{$cmsInfo->title_en}}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                @error('title_en')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <!-- Text (el) & Text (en) -->
        <div class="grid gap-4">
            <div>
                <label for="subtitle_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subtitle_en') }}</label>
                <input type="text" name="subtitle_en" value="{{$cmsInfo->subtitle_en}}" id="subtitle_en" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                @error('subtitle_en')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label for="text_en" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.text_en') }}</label>
                <textarea name="text_en" id="text_en" rows="20" class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{$cmsInfo->text_en}}</textarea>
                @error('text_en')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <!-- Title (it) -->
        <div class="grid gap-4">
            <div>
                <label for="title_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.title_it') }}</label>
                <input type="text" name="title_it" id="title_it" value="{{$cmsInfo->title_it}}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                @error('title_it')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Subtitle (it) -->
        <div class="grid gap-4">
            <div>
                <label for="subtitle_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.subtitle_it') }}</label>
                <input type="text" name="subtitle_it" value="{{$cmsInfo->subtitle_it}}" id="subtitle_it" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                @error('subtitle_it')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div> 
        </div>

        <!-- Text (it) -->
        <div class="grid gap-4">
            <div>
                <label for="text_it" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.text_it') }}</label>
                <textarea name="text_it" id="text_it" rows="20" class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{$cmsInfo->text_it}}</textarea>
                @error('text_it')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Icon & Background -->
        @php
            $imagePath = storage_path('app/' . $cmsInfo->icon);

            $fileSize = file_exists($imagePath) ? filesize($imagePath) : 0;
            $formattedFileSize = $fileSize >= 1048576 ? round($fileSize / 1048576, 2) . ' MB' : round($fileSize / 1024, 2) . ' KB';

            $dateAdded = file_exists($imagePath) ? date("Y-m-d h:i:s", filemtime($imagePath)) : 'N/A';
        @endphp
        <div class="grid gap-4">
            <div>
                <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.icon') }}</label>
                <input type="file" name="icon" id="icon" class="w-full px-4 py-2 border">
                @if($cmsInfo->icon)
                <div id="iconPreview" class="relative mb-3 inline-block">

                    <img src="{{ asset('storage/' . $cmsInfo->icon) }}" alt="Car Image" class="w-25 h-16 mt-1 border rounded-md">

                    <div class="text-sm text-gray-500 mt-1">
                        <span class="text-xs font-medium text-zinc-500">{{ basename($cmsInfo->icon) }}</span>
                        <br>
                        <span class="text-xs text-gray-500">File Size: {{ $formattedFileSize }}</span>
                        <br>
                        <span class="text-xs text-gray-500">{{ $dateAdded }}</span>
                    </div>

                    <button type="button" id="removeiconBtn" class="absolute top-6 right-[-36px] w-6 h-6 flex items-center justify-center text-xs">
                        <img src="{{ asset('public/images/delete.png') }}" alt="Delete" class="h-4 w-4">
                    </button>
                </div>
                @endif
            </div>

            <input type="hidden" name="remove_icon" id="remove_icon" value="0">
                            
            <script>
                document.getElementById('removeiconBtn').addEventListener('click', function() {
                    document.getElementById('iconPreview').style.display = 'none';

                    document.getElementById('remove_icon').value = '1';
                });
            </script>

            @php
                $imagePath = storage_path('app/' . $cmsInfo->background);

                $fileSize = file_exists($imagePath) ? filesize($imagePath) : 0;
                $formattedFileSize = $fileSize >= 1048576 ? round($fileSize / 1048576, 2) . ' MB' : round($fileSize / 1024, 2) . ' KB';

                $dateAdded = file_exists($imagePath) ? date("Y-m-d h:i:s", filemtime($imagePath)) : 'N/A';
            @endphp
            <div>
                <label for="background" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.background') }}</label>
                <input type="file" name="background" id="background" class="w-full px-4 py-2 border">
                @if($cmsInfo->background)
                <div id="backgroundPreview" class="relative mb-3 inline-block">

                    <img src="{{ asset('storage/app/public/' . $cmsInfo->background) }}" alt="Car Image" class="w-25 h-16 mt-1 border rounded-md">

                    <div class="text-sm text-gray-500 mt-1">
                        <span class="text-xs font-medium text-zinc-500">{{ basename($cmsInfo->background) }}</span>
                        <br>
                        <span class="text-xs text-gray-500">{{ __('messages.file_size') }}: {{ $formattedFileSize }}</span>
                        <br>
                        <span class="text-xs text-gray-500">{{ $dateAdded }}</span>
                    </div>

                    <button type="button" id="removebackgroundBtn" class="absolute top-6 right-[-36px] w-6 h-6 flex items-center justify-center text-xs">
                        <img src="{{ asset('public/images/delete.png') }}" alt="Delete" class="h-4 w-4">
                    </button>
                </div>
                @endif
            </div>
        </div>

        <input type="hidden" name="remove_background" id="remove_background" value="0">
                
        <script>
            document.getElementById('removebackgroundBtn').addEventListener('click', function() {
                document.getElementById('backgroundPreview').style.display = 'none';

                document.getElementById('remove_background').value = '1';
            });
        </script>


        <!-- Picture & Meta Keywords -->
        @php
            $imagePath = storage_path('app/public/' . $cmsInfo->picture);

            $fileSize = file_exists($imagePath) ? filesize($imagePath) : 0;
            $formattedFileSize = $fileSize >= 1048576 ? round($fileSize / 1048576, 2) . ' MB' : round($fileSize / 1024, 2) . ' KB';

            $dateAdded = file_exists($imagePath) ? date("Y-m-d h:i:s", filemtime($imagePath)) : 'N/A';
        @endphp
        <div class="grid gap-4">
            <div>
                <label for="pictures" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.pictures') }}</label>
                <input type="file" name="pictures[]" id="pictures" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm" multiple>
            
                <!-- Combined Image Table -->
                <table id="imagePreviewTableCombined" class="min-w-full table-auto border-collapse border border-gray-300 my-4">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-2 border border-gray-300">{{ __('messages.image') }}</th>
                            <th class="px-4 py-2 border border-gray-300">{{ __('messages.file_name') }}</th>
                            <th class="px-4 py-2 border border-gray-300">{{ __('messages.caption_greek') }}</th>
                            <th class="px-4 py-2 border border-gray-300">{{ __('messages.caption_en') }}</th>
                            <th class="px-4 py-2 border border-gray-300">{{ __('messages.action') }}</th>
                        </tr>
                    </thead>
                    <tbody id="imagePreviewContainerCombined">
                        <!-- Existing Images -->
                        @if(!empty($cmsInfo->picture))
                            @php
                                $pictures = explode(',', $cmsInfo->picture);
                            @endphp
            
                            @foreach($pictures as $index => $picture)
                                @php
                                    $imagePath = storage_path('app/' . $picture);
                                    $fileSize = file_exists($imagePath) ? filesize($imagePath) : 0;
                                    $formattedFileSize = $fileSize >= 1048576 ? round($fileSize / 1048576, 2) . ' MB' : round($fileSize / 1024, 2) . ' KB';
                                    $dateAdded = file_exists($imagePath) ? date("Y-m-d h:i:s", filemtime($imagePath)) : 'N/A';
                                    $caption_el = $captions[$index]['el'] ?? '';
                                    $caption_en = $captions[$index]['en'] ?? '';
                                @endphp
                                <tr class="bg-white hover:bg-[#E0FFFF]">
                                    <td class="px-4 py-2 border border-gray-300">
                                        <img src="{{ asset('storage/app/public/' . $picture) }}" alt="Picture" class="w-24 h-24 object-contain">
                                    </td>
                                    <td class="px-4 py-2 border border-gray-300">
                                        <div class="text-md text-gray-900">{{ basename($picture) }}</div>
                                        <div class="text-sm text-gray-500">{{ $formattedFileSize }}</div>
                                        <div class="text-sm text-gray-500">{{ $dateAdded }}</div>
                                    </td>
                                    <td class="px-4 py-2 border border-gray-300">
                                        <input type="text" name="caption_el_existing[{{ $index }}]" value="{{ old('caption_el_existing.' . $index, $captions[$index]['el'] ?? '') }}" placeholder="Enter Greek caption" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    </td>
                                    <td class="px-4 py-2 border border-gray-300">
                                        <input type="text" name="caption_en_existing[{{ $index }}]" value="{{ old('caption_en_existing.' . $index, $captions[$index]['en'] ?? '') }}" placeholder="Enter English caption" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    </td>
                                    <td class="px-4 py-2 border border-gray-300">
                                        <button type="button" class="removeImageBtn" data-image="{{ $picture }}">
                                            <img src="{{ asset('public/images/delete.png') }}" alt="Delete" class="h-4 w-4">
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            
            <input type="hidden" name="remove_picture" id="remove_picture" value="">
            
            <script>
                function handleFileInput(inputId, tableId, containerId) {
                    document.getElementById(inputId).addEventListener('change', function(event) {
                        const table = document.getElementById(tableId);
                        const container = document.getElementById(containerId);

                        if (event.target.files.length > 0) {
                            table.classList.remove('hidden');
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

                                filenameCell.appendChild(fileNameDiv);
                                filenameCell.appendChild(fileSizeDiv);

                                const captionElCell = document.createElement('td');
                                captionElCell.className = 'px-4 py-2 border border-gray-300';
                                const captionElInput = document.createElement('input');
                                captionElInput.type = 'text';
                                captionElInput.name = `caption_el_existing[${index}]`;
                                captionElInput.placeholder = `Enter Greek caption for ${file.name}`;
                                captionElInput.className = 'w-full px-4 py-2 border border-gray-300 rounded-lg';
                                captionElCell.appendChild(captionElInput);

                                const captionEnCell = document.createElement('td');
                                captionEnCell.className = 'px-4 py-2 border border-gray-300';
                                const captionEnInput = document.createElement('input');
                                captionEnInput.type = 'text';
                                captionEnInput.name = `caption_en_existing[${index}]`;
                                captionEnInput.placeholder = `Enter English caption for ${file.name}`;
                                captionEnInput.className = 'w-full px-4 py-2 border border-gray-300 rounded-lg';
                                captionEnCell.appendChild(captionEnInput);

                                const actionCell = document.createElement('td');
                                actionCell.className = 'px-4 py-2 border border-gray-300';
                                const removeButton = document.createElement('button');
                                removeButton.type = 'button';
                                removeButton.className = 'removeNewImageBtn';
                                removeButton.innerHTML = '<img src="{{ asset("public/images/delete.png") }}" alt="Delete" class="h-4 w-4">';

                                // Attach event listener for newly created button
                                removeButton.addEventListener('click', function() {
                                    this.closest('tr').remove();
                                });

                                actionCell.appendChild(removeButton);

                                row.appendChild(imageCell);
                                row.appendChild(filenameCell);
                                row.appendChild(captionElCell);
                                row.appendChild(captionEnCell);
                                row.appendChild(actionCell);

                                container.appendChild(row);
                            };
                            reader.readAsDataURL(file);
                        });
                    });
                }

            
                // Initialize file input handler for combined table
                handleFileInput('pictures', 'imagePreviewTableCombined', 'imagePreviewContainerCombined');
            
                // Handle stored image removal
                document.querySelectorAll('.removeImageBtn').forEach(button => {
                    button.addEventListener('click', function() {
                        let imageName = this.dataset.image;
                        this.closest('tr').style.display = 'none';
            
                        let removePicturesInput = document.getElementById('remove_picture');
                        removePicturesInput.value += imageName + ',';
                    });
                });
            
                // Handle newly uploaded image removal
                document.querySelectorAll('.removeNewImageBtn').forEach(button => {
                    button.addEventListener('click', function() {
                        this.closest('tr').remove();
                    });
                });
            </script>
                   
    
            <div>
                <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.meta_keywords') }}</label>
                <input type="text" name="meta_keywords" value="{{$cmsInfo->meta}}" id="meta_keywords" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                @error('meta_keywords')
                    <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                @enderror
            </div>
        </div>


        <!-- Status -->
        <div>
            <label for="status" class="text-sm font-medium text-gray-700 mb-1">{{ __('messages.status') }}</label>
            <select name="status" id="status" class="px-4 py-2 border-gray-300 border rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">
                <option value="inactive" {{ $cmsInfo->status == 'inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                <option value="not_visible" {{ $cmsInfo->status == 'not_visible' ? 'selected' : '' }}>{{ __('messages.not_visible') }}</option>
                <option value="active" {{ $cmsInfo->status == 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                <option value="active_menu" {{ $cmsInfo->status == 'active_menu' ? 'selected' : '' }}>{{ __('messages.active_menu') }}</option>
            </select>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end mt-6 space-x-4">
            <button type="submit" class=" bg-indigo-600 text-white px-6 py-3 rounded-md h-12 hover:bg-indigo-700 shadow-md flex items-center justify-center">
                <img src="{{ asset('public/images/ok.png') }}" alt="Submit" class="h-4 w-4 mr-2">
                <span>{{ __('messages.update') }}</span>
            </button>

            <div class="bg-red-600 text-white shadow-sm rounded-md border w-30 h-12 py-2 px-6 flex items-center justify-center">
                <a href="{{ route('cmsinfo_delete', $cmsInfo->id) }}"
                    onclick="return confirm('Are you sure you want to delete this item?');" class="flex items-center justify-center">
                    <img src="{{ asset('public/images/delete.png') }}" alt="Delete" class="h-4 w-4 mr-1" style="filter: invert(1)">
                    <span>{{ __('messages.delete') }}</span>
                </a>
            </div>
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
                     { name: 'links', items: ['Link', 'Unlink'] },
                    { name: 'colors', items: ['TextColor', 'BGColor'] },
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

