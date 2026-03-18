@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.settings') }} : {{ __('messages.functions') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="" button1Link="" button2Image="/images/sort_edit.png" button2Text="Classification" />

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
    <span class="block sm:inline">{{ session('success') }}</span>
</div>
@endif

<form action="{{ route('admin.settings.store') }}" method="POST">
    @csrf
<div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
    <!-- Receipt email -->
    <div class="flex items-center">
        <label for="receipt_email" class="w-1/4 text-sm font-semibold text-gray-700 mr-2">{{ __('messages.receipt_email') }}</label>
        <input type="email" id="receipt_email" name="email_to" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('email_to') }}">
    </div>

    <!-- Shipping email -->
    <div class="flex items-center">
        <label for="shipping_email" class="w-1/4 text-sm font-semibold text-gray-700 mr-2">{{ __('messages.shipping_email') }}</label>
        <input type="email" id="shipping_email" name="email_from" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('email_from') }}">
    </div>

    <!-- Return email -->
    <div class="flex items-center">
        <label for="return_email" class="w-1/4 text-sm font-semibold text-gray-700 mr-2">{{ __('messages.return_email') }}</label>
        <input type="email" id="return_email" name="email_return" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('email_return') }}">
    </div>

    <!-- Search: items per page -->
    <div class="flex items-center">
        <label for="search_items_per_page" class="w-1/4 text-sm font-semibold text-gray-700 mr-2">{{ __('messages.search_items_per_page') }}</label>
        <select id="search_items_per_page" name="search_items_per_page" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @foreach([5, 10, 20, 25, 50, 100] as $option)
                <option value="{{ $option }}" {{ get_setting('search_items_per_page') == $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        </select>
    </div>

    <!-- Lists: items per page -->
    <div class="flex items-center">
        <label for="lists_items_per_page" class="w-1/4 text-sm font-semibold text-gray-700 mr-2">{{ __('messages.lists_items_per_page') }}</label>
        <select id="lists_items_per_page" name="lists_items_per_page" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @foreach([5, 10, 20, 25, 50, 100] as $option)
                <option value="{{ $option }}" {{ get_setting('lists_items_per_page') == $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        </select>
    </div>

    <!-- Management: items per page -->
    <div class="flex items-center">
        <label for="management_items_per_page" class="w-1/4 text-sm font-semibold text-gray-700 mr-2">{{ __('messages.management_items_per_page') }}</label>
        <select id="management_items_per_page" name="management_items_per_page" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @foreach([5, 10, 20, 25, 50, 100, 200, 500] as $option)
                <option value="{{ $option }}" {{ get_setting('management_items_per_page') == $option ? 'selected' : '' }}>{{ $option }}</option>
            @endforeach
        </select>
    </div>

    <!-- HTML Head Code -->
    <div class="flex items-center">
        <label for="html_head_code" class="w-1/4 text-sm font-semibold text-gray-700 mb-2">{{ __('messages.html_head_code') }}</label>
        <textarea id="html_head_code" name="html_head_code" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" rows="5">{{ get_setting('html_head_code')}}</textarea>
    </div>

    <!-- HTML Body Code -->
    <div class="flex items-center">
        <label for="html_body_code" class="w-1/4 text-sm font-semibold text-gray-700 mb-2">{{ __('messages.html_body_code') }}</label>
        <textarea id="html_body_code" name="html_body_code" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" rows="5">{{ get_setting('html_body_code') }}</textarea>
    </div>

    <!-- Base URL -->
    <div class="flex items-center">
        <label for="base_url" class="w-1/4 text-sm font-semibold text-gray-700 mr-2">{{ __('messages.base_url') }}</label>
        <input type="url" id="base_url" name="base_url" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('base_url') }}">
    </div>

    <!-- Debug Level -->
    <div class="flex items-center">
        <label for="debug_level" class="w-1/4 text-sm font-semibold text-gray-700 mr-2">{{ __('messages.debug_level') }}</label>
        <select id="debug_level" name="debug_level" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="0" {{ get_setting('debug_level' ?? '') == 0 ? 'selected' : '' }}>0</option>
            <option value="1" {{ get_setting('debug_level' ?? '') == 1 ? 'selected' : '' }}>1</option>
            <option value="2" {{ get_setting('debug_level' ?? '') == 2 ? 'selected' : '' }}>2</option>
        </select>
    </div>

    <!-- Debug SQL Queries Checkbox -->
    <div class="flex items-center">
        <input type="checkbox" class="mr-2" id="debug_sql_queries" name="debug_sql_queries" {{ get_setting('debug_sql_queries' ?? '') ? 'checked' : '' }}>
        <label for="debug_sql_queries" class="text-sm font-semibold text-gray-700">{{ __('messages.debug_sql_queries') }}</label>
    </div>

    <!-- Debug Admin Only Checkbox -->
    <div class="flex items-center">
        <input type="checkbox" class="mr-2" id="debug_admin_only" name="debug_admin_only" {{ get_setting('debug_admin_only' ?? '') ? 'checked' : '' }}>
        <label for="debug_admin_only" class="text-sm font-semibold text-gray-700">{{ __('messages.debug_admin_only') }}</label>
    </div>

    <!-- Logging in to Database Checkbox -->
    <div class="flex items-center">
        <input type="checkbox" class="mr-2" id="logging_to_database" name="logging_to_database" {{ get_setting('logging_to_database' ?? '') ? 'checked' : '' }}>
        <label for="logging_to_database" class="text-sm font-semibold text-gray-700">{{ __('messages.logging_in_to_database') }}</label>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out">
            {{ __('messages.save_function_settings') }}
        </button>
    </div>
</div>
</form>
@endsection
