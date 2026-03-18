@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.file_$_uploads') }} : {{ explode('_', $uploads->filename, 2)[1] }}"  backLink="{{ route('cmsuploads_listing') }}" titleimage="/images/return.png" button1Image="/images/ok.png" button1Text="Storage" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.save_return') }}" />

<form action="{{ route('cmsupload_update', $uploads->id) }}" method="POST" enctype="multipart/form-data" id="edit_features_form">
    @csrf
    @method("PATCH")

    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
        <div>
            <label for="UploadTextEl" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.text_el') }}
                
            </label>
            <textarea id="UploadTextEl" name="dataUploadtext_el" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">{{ old('dataUploadtext_el', $uploads->text_el ?? '') }}</textarea>
        </div>
        <div>
            <label for="UploadTextEn" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.text_en') }}</label>
            <textarea id="UploadTextEn" name="dataUploadtext_en" rows="6"  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 shadow-sm">{{ old('dataUploadtext_en', $uploads->text_en ?? '') }}</textarea>
        </div>   
        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out flex items-center justify-center">
                <img src="{{ asset('/images/ok.png') }}" alt="Button 2" class="h-4 w-4 mr-1" />
                <span>
                    {{ !empty($uploads->text_el) || !empty($uploads->text_en) ? 'Update' : 'Store' }}
                </span>
            </button>
        </div>        
    </div>    
</form>

@endsection