@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.settings') }} : {{ __('messages.general_en') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="" button1Link="" button2Image="/images/sort_edit.png" button2Text="Classification" />

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

<form action="{{ route('admin.settings.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
    <div class="flex items-center">
        <label for="site_name_en" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.site_name_en') }}</label>
        <input type="text" name="site_name_en" id="site_name_en" value="{{ get_setting('site_name_en') }}" class=" block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div class="flex items-center">
        <label for="company_en" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.company_en') }}</label>
        <input type="text" name="company_en" id="company_en" value="{{ get_setting('company_en') }}" class=" block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div class="flex items-center">
        <label for="address_en" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.address_en') }}</label>
        <input type="text" name="address_en" id="address_en" value="{{ get_setting('address_en') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div class="flex items-center">
        <label for="city_en" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.city_en') }}</label>
        <input type="text" name="city_en" id="city_en" value="{{ get_setting('city_en') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div class="flex items-center">
        <label for="meta_description_en" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.meta_description_en') }}</label>
        <textarea name="meta_description_en" id="meta_description_en" rows="4" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ get_setting('meta_description_en') }}</textarea>
    </div>

    <div class="flex items-center">
        <label for="meta_keywords_en" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.meta_keywords_en') }}</label>
        <textarea name="meta_keywords_en" id="meta_keywords_en" rows="4" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">{{ get_setting('meta_keywords_en') }}</textarea>
    </div>

    <div class="flex items-center">
        <label for="telephone_orders_en" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.telephone_en') }}</label>
        <input type="text" name="telephone_orders_en" id="telephone_orders_en" value="{{ get_setting('telephone_orders_en') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div class="flex items-center">
        <label for="footer_about_us_en" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.footer_title_about_en') }}</label>
        <input type="text" name="footer_about_us_en" id="footer_about_us_en" value="{{ get_setting('footer_about_us_en') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 ">
    </div>

    <div class="flex items-center">
        <label for="footer_sitemap_en" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.footer_title_sitemap_en') }}</label>
        <input type="text" name="footer_sitemap_en" id="footer_sitemap_en" value="{{ get_setting('footer_sitemap_en') }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div class="flex justify-end">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out">
            {{ __('messages.save_changes') }}
        </button>
    </div>
    </div>
</form>

@endsection
