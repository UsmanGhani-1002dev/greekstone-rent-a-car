@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.settings') }} : {{ __('messages.card_link') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="" button1Link="" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.classification') }}" />

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
    <span class="block sm:inline">{{ session('success') }}</span>
</div>
@endif

<form action="{{ route('admin.settings.store') }}" method="POST">
    @csrf

    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
        <!-- CardLink TEST Post URL -->
        <div class="flex items-center">
            <label for="CmsSettingCardlinkTestUrl" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.test_post_url') }}</label>
            <input type="url" id="CmsSettingCardlinkTestUrl" name="dataCmsSettingcardlink_test_url" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('cardlink_test_post_url') }}">
        </div>

        <!-- CardLink TEST Merchant ID -->
        <div class="flex items-center">
            <label for="CmsSettingCardlinkTestMid" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.test_merchant_id') }}</label>
            <input type="text" id="CmsSettingCardlinkTestMid" name="dataCmsSettingcardlink_test_mid" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('cardlink_test_merchant_id') }}">
        </div>

        <!-- CardLink TEST Secret -->
        <div class="flex items-center">
            <label for="CmsSettingCardlinkTestSecret" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.test_secret') }}</label>
            <input type="password" id="CmsSettingCardlinkTestSecret" name="dataCmsSettingcardlink_test_secret" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('cardlink_test_secret') }}">
        </div>

        <!-- CardLink Post URL -->
        <div class="flex items-center">
            <label for="CmsSettingCardlinkUrl" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.post_url') }}</label>
            <input type="url" id="CmsSettingCardlinkUrl" name="dataCmsSettingcardlink_url" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('cardlink_post_url') }}">
        </div>

        <!-- CardLink Merchant ID -->
        <div class="flex items-center">
            <label for="CmsSettingCardlinkMid" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.merchant_id') }}</label>
            <input type="text" id="CmsSettingCardlinkMid" name="dataCmsSettingcardlink_mid" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('cardlink_merchant_id') }}">
        </div>

        <!-- CardLink Secret -->
        <div class="flex items-center">
            <label for="CmsSettingCardlinkSecret" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.secret') }}</label>
            <input type="password" id="CmsSettingCardlinkSecret" name="dataCmsSettingcardlink_secret" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('cardlink_secret') }}">
        </div>

        <!-- CardLink Currency Code -->
        <div class="flex items-center">
            <label for="CmsSettingCardlinkCurrency" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.currency_code') }}</label>
            <input type="text" id="CmsSettingCardlinkCurrency" name="dataCmsSettingcardlink_currency" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('cardlink_currency_code') }}">
        </div>

        <div class="flex items-center">
            <label for="CmsSettingStripePublishableKey" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.stripe_publishable_key') }}</label>
            <input type="text" id="CmsSettingStripePublishableKey" name="stripe_key" value="{{ old('stripe_key', get_setting('stripe_key')) }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>
    
        <!-- Stripe Secret Key -->
        <div class="flex items-center">
            <label for="CmsSettingStripeSecretKey" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.stripe_secret_key') }}</label>
            <input type="password" id="CmsSettingStripeSecretKey" name="stripe_secret_key" value="{{ old('stripe_secret_key', get_setting('stripe_secret_key')) }}" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out">
                {{ __('messages.save_settings') }}
            </button>
        </div>
    </div>
</form>
@endsection