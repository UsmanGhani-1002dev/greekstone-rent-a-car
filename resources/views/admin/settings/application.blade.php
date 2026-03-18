@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.settings') }} : {{ __('messages.application') }}" titleimage="/images/refresh.png" backLink="javascript:location.reload()" button1Image="/images/add.png" button1Text="" button1Link="" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.classification') }}" />

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
    <span class="block sm:inline">{{ session('success') }}</span>
</div>
@endif

<form action="{{ route('admin.settings.store') }}" method="POST">
    @csrf

    <div class="grid grid-cols-1 gap-6 p-6 bg-white rounded-lg shadow-lg">
    <!-- Online Reservation System -->
    <div class="flex items-center" >
        <label for="online_reservation_system" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.online_reservation_system') }}</label>
        <select id="online_reservation_system" name="online_reservation_system" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <option value="0" {{ get_setting('online_reservation_system') == 'aneroid' ? 'selected' : '' }}>{{ __('messages.aneroid') }}</option>
            <option value="1" {{ get_setting('online_reservation_system') == 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
            <option value="2" {{ get_setting('online_reservation_system') == 'inactive' ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
        </select>
    </div>

    <!-- Percentage % for booking -->
    <div class="flex items-center">
        <label for="booking_percentage" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.percentage_booking') }}</label>
        <input type="number" id="booking_percentage" name="booking_percentage" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('booking_percentage') }}">
    </div>

    <!-- Minimum rental period (days) -->
    <div class="flex items-center">
        <label for="minimum_rental_period" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.minimum_rental_period_days') }}</label>
        <select id="minimum_rental_period" name="minimum_rental_period" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @for ($i = 1; $i <= 10; $i++)
                <option value="{{ $i }}" {{ get_setting('minimum_rental_period') == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
    </div>

    <!-- Availability starts after (days) -->
    <div class="flex items-center">
        <label for="availability_starts_after" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.availability_starts_after_days') }}</label>
        <select id="availability_starts_after" name="availability_starts_after" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @for ($i = 1; $i <= 15; $i++)
                <option value="{{ $i }}" {{ get_setting('availability_starts_after') == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
    </div>

    <!-- Additional day charge after (hours) -->
    <div class="flex items-center">
        <label for="additional_day_charge_after" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.additional_day_charge_after_hours') }}</label>
        <select id="additional_day_charge_after" name="additional_day_charge_after" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @for ($i = 0; $i <= 23; $i++)
                <option value="{{ $i }}" {{ get_setting('additional_day_charge_after') == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
    </div>

    <!-- Normal delivery/pickup hours -->
    <div class="flex items-center">
        <label for="normal_delivery_pickup_hours_start" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.normal_delivery_pickup_hours') }}</label>
        <div class="mt-1 flex items-center space-x-2">
            <select id="normal_delivery_pickup_hours_start" name="normal_delivery_pickup_hours_start" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @for ($i = 0; $i < 24; $i++)
                    @foreach (['00', '30'] as $minute)
                        <option value="{{ sprintf('%02d:%s', $i, $minute) }}" {{ get_setting('normal_delivery_pickup_hours_start') == sprintf('%02d:%s', $i, $minute) ? 'selected' : '' }}>
                            {{ sprintf('%02d:%s', $i, $minute) }}
                        </option>
                    @endforeach
                @endfor
            </select>
            <span class="text-sm text-gray-500 font-semibold">{{ __('messages.until') }}</span>
            <select id="normal_delivery_pickup_hours_end" name="normal_delivery_pickup_hours_end" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @for ($i = 0; $i < 24; $i++)
                    @foreach (['00', '30'] as $minute)
                        <option value="{{ sprintf('%02d:%s', $i, $minute) }}" {{ get_setting('normal_delivery_pickup_hours_end') == sprintf('%02d:%s', $i, $minute) ? 'selected' : '' }}>
                            {{ sprintf('%02d:%s', $i, $minute) }}
                        </option>
                    @endforeach
                @endfor
            </select>
        </div>
    </div>

    <!-- After-hours pickup charge -->
    <div class="flex items-center">
        <label for="after_hours_pickup_charge" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.after_hours_pickup_charge') }}</label>
        <input type="number" step="0.01" id="after_hours_pickup_charge" name="after_hours_pickup_charge" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" value="{{ get_setting('after_hours_pickup_charge') }}">
    </div>

    <!-- Default delivery/pickup area -->
    <div class="flex items-center">
        <label for="default_delivery_area" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.default_delivery_pickup_area') }}</label>
        <select id="default_delivery_area" name="default_delivery_area" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @if ($locations->count())
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" {{ get_setting('default_delivery_area') == $location->id ? 'selected' : '' }}>
                        {{ $location->title_en }} 
                    </option>
                @endforeach
            @else
                <option>No locations available</option>
            @endif
        </select>
    </div>

    <!-- Default delivery/pickup time -->
    <div class="flex items-center">
        <label for="default_delivery_time" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.default_delivery_pickup_time') }}</label>
        <select id="default_delivery_time" name="default_delivery_time" class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            @for ($i = 0; $i < 24; $i++)
                @foreach (['00', '30'] as $minute)
                    <option value="{{ sprintf('%02d:%s', $i, $minute) }}" {{ get_setting('default_delivery_time') == sprintf('%02d:%s', $i, $minute) ? 'selected' : '' }}>
                        {{ sprintf('%02d:%s', $i, $minute) }}
                    </option>
                @endforeach
            @endfor
        </select>
    </div>

     <!-- Payment methods -->
    <div class="flex items-center">
        <label class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.payment_methods') }}</label>
        <div class="space-y-2 mt-2">
            <div class="flex items-center">
                <input type="checkbox" id="CmsSettingPaymentCardlink" name="payment_methods[]" value="cardlink"
                    {{ in_array('cardlink', get_setting('payment_methods', [])) ? 'checked' : '' }}>
                <label for="CmsSettingPaymentCardlink" class="ml-2 block text-sm text-gray-900">{{ __('messages.cardlink_payment') }}</label>
            </div>
            <div class="flex items-center">
                <input type="checkbox" id="CmsSettingPaymentCardlinkDebug" name="payment_methods[]" value="cardlinktest"
                    {{ in_array('cardlinktest', get_setting('payment_methods', [])) ? 'checked' : '' }}>
                <label for="CmsSettingPaymentCardlinkDebug" class="ml-2 block text-sm text-gray-900">{{ __('messages.cardlink_payment_test') }}</label>
            </div>
            <div class="flex items-center">
                <input type="checkbox" id="CmsSettingPaymentCash" name="payment_methods[]" value="cod"
                    {{ in_array('cod', get_setting('payment_methods', [])) ? 'checked' : '' }}>
                <label for="CmsSettingPaymentCash" class="ml-2 block text-sm text-gray-900">{{ __('messages.cash_on_delivery') }}</label>

            </div>
            <div class="flex items-center">
                <input type="checkbox" id="CmsSettingPaymentCashtest" name="payment_methods[]" value="pos"
                    {{ in_array('pos', get_setting('payment_methods', [])) ? 'checked' : '' }}>
                <label for="CmsSettingPaymentCashtest" class="ml-2 block text-sm text-gray-900">{{ __('messages.virtual_payment_test') }}</label>
            </div>
        </div>
    </div>

      <!-- Price table durations -->
      <div class="flex items-center">
        <label for="price_table_durations" class="w-1/4 text-sm font-semibold text-gray-700 mr-4">{{ __('messages.price_table_durations_days') }}</label>
        <input type="text" id="price_table_durations" name="price_table_durations" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ get_setting('price_table_durations') }}">
    </div>

    <div class="flex items-center">
        <!-- Hidden fallback -->
        <input type="hidden" name="show_cars_no_prices" value="0">
    
        <!-- Actual checkbox -->
        <input type="checkbox" id="show_cars_no_prices" name="show_cars_no_prices" value="1"
            {{ get_setting('show_cars_no_prices') == 1 ? 'checked' : '' }}>
    
        <label for="show_cars_no_prices" class="text-sm font-semibold text-gray-700 ml-4">
            {{ __('messages.show_cars_without_prices') }}
        </label>
    </div>

    <!-- Submit Button -->
    <div class="flex justify-end">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 shadow-md transition duration-300 ease-in-out">
            {{ __('messages.save_application_settings') }}
        </button>
    </div>
    </div>
</form>


@endsection
