@extends('layouts.adminmenu')

@section('content')
<x-navigation title="{{ __('messages.edit_reservation') }}: {{ $booking->created_at }}" backLink="{{ route('bookingindex') }}" titleimage="/images/return.png"
button1Image="/images/ok.png" button1Text="{{ __('messages.update') }}" button2Image="/images/sort_edit.png" button2Text="{{ __('messages.save_return') }}" />

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    <div class="container mx-auto" x-data="{ tab: 'edit' }">
        <ul class="flex border-b mb-4 pt-4">
            <li class="-mb-px mr-1">
                <a @click.prevent="tab = 'edit'" 
                   :class="tab === 'edit' ? 'border-blue-500 text-blue-500' : 'border-transparent text-gray-500'" 
                   class="text-md inline-block py-2 px-4 font-semibold border-b-2 cursor-pointer">{{ __('messages.edit') }}</a>
            </li>
            <li class="-mb-px mr-1">
                <a @click.prevent="tab = 'analysis'" 
                   :class="tab === 'analysis' ? 'border-blue-500 text-blue-500' : 'border-transparent text-gray-500'" 
                   class="text-md inline-block py-2 px-4 font-semibold border-b-2 cursor-pointer">{{ __('messages.cost_analysis') }}
                </a>
            </li>
            <li class="-mb-px mr-1">
                <a @click.prevent="tab = 'payment'" 
                   :class="tab === 'payment' ? 'border-blue-500 text-blue-500' : 'border-transparent text-gray-500'" 
                   class="text-md inline-block py-2 px-4 font-semibold border-b-2 cursor-pointer">{{ __('messages.payment') }}</a>
            </li>
        </ul>
    <div x-show="tab === 'edit'">
    <form action="{{ route('bookings.update', $booking->id) }}" method="POST"
        class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf
      

        <div class="grid grid-cols-2 gap-6">
            <!-- Code -->
            <div>
                <label class="block text-gray-700">{{ __('messages.code') }}</label>
                <input type="text" name="code" value="{{ $booking->token }}"
                    class="w-full border rounded p-2 bg-gray-100 text-gray-800" readonly>
            </div>

            <!-- Coupon -->
            <div>
                <label class="block text-gray-700">{{ __('messages.coupon') }}</label>
                <input type="text" name="discount_code" value="{{ $booking->coupon_discount }}"
                    class="w-full border rounded p-2 bg-gray-100 text-gray-800" readonly>
            </div>


            <!-- Receipt & Return -->
            <div>
                <label class="block text-gray-700">{{ __('messages.receipt') }}</label>
                <input type="datetime-local" name="date_start"
                    value="{{ \Carbon\Carbon::parse($booking->date_start)->format('Y-m-d\TH:i') }}"
                    class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-gray-700">{{ __('messages.return') }}</label>
                <input type="datetime-local" name="date_stop"
                    value="{{ \Carbon\Carbon::parse($booking->date_stop)->format('Y-m-d\TH:i') }}"
                    class="w-full border rounded p-2">
            </div>

            <!-- Pick-up Location -->
            <div>
                <label class="block text-gray-700">{{ __('messages.pickup_from') }}</label>
                <select name="pickup_location" class="w-full border rounded p-2">
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}"
                            {{ $booking->location_pickup == $location->id ? 'selected' : '' }}>
                            {{ $location->title_en }}
                        </option>
                    @endforeach

                </select>
            </div>
            <div>
                <label class="block text-gray-700">{{ __('messages.pickup_accommodation') }}</label>
                <input type="text" name="pickup_accommodation" value="{{ $booking->accommodation_start }}"
                    class="w-full border rounded p-2">
            </div>

            <!-- Flight Info -->
            <div>
                <label class="block text-gray-700">{{ __('messages.flight_no') }}</label>
                <input type="text" name="pickup_flight_number" value="{{ $booking->flight_number }}"
                    class="w-full border rounded p-2">
            </div>

            <!-- Return Location -->
            <div>
                <label class="block text-gray-700">{{ __('messages.back_to') }}</label>
                <select name="return_location" class="w-full border rounded p-2">
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}"
                            {{ $booking->location_pickup == $location->id ? 'selected' : '' }}>
                            {{ $location->title_en }}
                        </option>
                    @endforeach

                </select>
            </div>



            <div>
                <label class="block text-gray-700">{{ __('messages.return_accommodation') }}</label>
                <input type="text" name="return_accommodation" value="{{ $booking->accommodation_stop }}"
                    class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block text-gray-700">{{ __('messages.return_flight_no') }}</label>
                <input type="text" name="return_flight_number" value="{{ $booking->flight_number_return }}"
                    class="w-full border rounded p-2">
            </div>

            <!-- Discount Code -->
            <div>
                <label class="block text-gray-700">{{ __('messages.discount_code') }}</label>
                <input type="text" name="discount_code" value="{{ $booking->discount_code }}"
                    class="w-full border rounded p-2">
            </div>

            <!-- Amounts -->
            <div>
                <label class="block text-gray-700">{{ __('messages.total_amount') }}</label>
                <input type="number" name="amount_final" step="0.01" value="{{ $booking->amount }}"
                    class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-gray-700">{{ __('messages.advance') }}</label>
                <input type="number" name="amount_advance" step="0.01" value="{{ $booking->advance }}"
                    class="w-full border rounded p-2 bg-gray-100 text-gray-800" readonly>
            </div>

            <div>
                <label class="block text-gray-700">{{ __('messages.balance') }}</label>
                <input type="number" name="amount_balance" step="0.01" value="{{ $booking->amount_final }}"
                    class="w-full border rounded p-2 bg-gray-100 text-gray-800" readonly>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-gray-700">{{ __('messages.status') }}</label>
                <select name="status" class="w-full border rounded p-2">
                    <option value="0" {{ $booking->status == 0 ? 'selected' : '' }}>{{ __('messages.inactive') }}</option>
                    <option value="1" {{ $booking->status == 1 ? 'selected' : '' }}>{{ __('messages.waiting_for_payment') }}</option>
                    <option value="3" {{ $booking->status == 3 ? 'selected' : '' }}>{{ __('messages.for_approval') }}</option>
                    <option value="5" {{ $booking->status == 5 ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                </select>

            </div>

            <!-- Car -->
            <div>
                <label for="car_id" class="block text-gray-700">{{ __('messages.car') }}</label>
                <select name="car_id" id="car_id" class="w-full border rounded p-2">
                    @foreach ($cars as $car)
                        <option value="{{ $car->id }}" {{ $booking->car_id == $car->id ? 'selected' : '' }}>
                            {{ $car->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Extras -->
        <div class="mt-8">
            <!-- Header with title and Add button -->
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-semibold text-gray-900">{{ __('messages.extras') }}</h3>
                <button type="button" id="add-extra" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    {{ __('messages.add_extra') }}
                </button>
            </div>
            
            <!-- Table Container -->
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-700">{{ __('messages.name') }}</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-700">{{ __('messages.price') }}</th>
                            <th class="px-6 py-4 text-center text-sm font-medium text-gray-700">{{ __('messages.per_day') }}</th>
                            <th class="px-6 py-4 text-center text-sm font-medium text-gray-700">{{ __('messages.action') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @if ($booking->features && $booking->features->count())
                            @foreach ($booking->features as $index => $extra)
                                <tr class="extra-row hover:bg-gray-50 transition-colors duration-150">
                                    <!-- Extra Select Dropdown -->
                                    <td class="px-6 py-4">
                                        <select name="extras[{{ $index }}][id]" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            @foreach ($allExtras as $option)
                                                <option value="{{ $option->id }}"
                                                    {{ $option->id == $extra->feature_id ? 'selected' : '' }}>
                                                    {{ $option->title_en }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <!-- Price Input -->
                                    <td class="px-6 py-4">
                                        <div class="relative">
                                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-sm">$</span>
                                            <input type="number" name="extras[{{ $index }}][price]"
                                                class="w-full pl-7 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                                value="{{ $extra->price }}" step="0.01" min="0">
                                        </div>
                                    </td>

                                    <!-- Charge Per Day Checkbox -->
                                    <td class="px-6 py-4 text-center">
                                        <label class="inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="extras[{{ $index }}][charge_per_day]" value="1"
                                                {{ $extra->charge_daily == 1 ? 'checked' : '' }}
                                                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                        </label>
                                    </td>

                                    <!-- Remove Button -->
                                    <td class="px-6 py-4 text-center">
                                        <button type="button" class="inline-flex items-center justify-center w-8 h-8 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200 remove-extra">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 text-sm">{{ __('messages.no_extras_added_yet') }}</p>
                                        <p class="text-gray-400 text-xs mt-1">{{ __('messages.click_"add_extra"_to_get_started') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

            <div class="mt-8 grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700">{{ __('messages.first_name') }}</label>
                    <input type="text" name="first_name" value="{{ $booking->first_name }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-gray-700">{{ __('messages.last_name') }}</label>
                    <input type="text" name="last_name" value="{{ $booking->last_name }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-gray-700">{{ __('messages.address') }}</label>
                    <input type="text" name="address" value="{{ $booking->address_street }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-gray-700">{{ __('messages.city') }}</label>
                    <input type="text" name="city" value="{{ $booking->address_city }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-gray-700">{{ __('messages.postal_code') }}</label>
                    <input type="text" name="postal_code" value="{{ $booking->address_code }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-gray-700">{{ __('messages.country') }}</label>
                    <input type="text" name="country" value="{{ $booking->address_country }}"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-gray-700">{{ __('messages.phone') }}</label>
                    <input type="text" name="phone1" value="{{ $booking->phone1 }}"
                        class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block text-gray-700">{{ __('messages.mobile') }}</label>
                    <input type="text" name="phone2" value="{{ $booking->phone2 }}"
                        class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block text-gray-700">{{ __('messages.fax') }}</label>
                    <input type="text" name="fax" value="{{ $booking->fax }}" class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-gray-700">{{ __('messages.email') }}</label>
                    <input type="email" name="email" value="{{ $booking->email }}"
                        class="w-full border rounded p-2">
                </div>

                <div class="col-span-2">
                    <label class="block text-gray-700">{{ __('messages.notes') }}</label>
                    <textarea name="notes" id="remarks_notes" rows="3" class="w-full border rounded p-2">{{ $booking->notes }}</textarea>
                </div>

                <!-- Language and Terms -->
                <div>
                    <label class="block text-gray-700">{{ __('messages.language') }}</label>
                    <select name="language" class="w-full border rounded p-2">
                        <option value="en" {{ $booking->language == 'en' ? 'selected' : '' }}>{{ __('messages.english') }}</option>
                    </select>
                </div>

                <div class="flex items-center mt-6">
                    <input type="checkbox" name="terms_accepted" {{ $booking->language ? 'checked' : '' }}
                        class="mr-2">
                    <label class="text-gray-700">{{ __('messages.acceptance_of_terms') }}</label>
                </div>
        </div>

        <!-- Submit Button -->
        <div class="my-8 text-right">
            <button type="submit" class="bg-[#1F2937] text-white px-6 py-2 rounded hover:bg-[#243752]">{{ __('messages.update_reservation') }}</button>
        </div>
    </form>
    
</div>
<div x-show="tab === 'analysis'" class="mt-6">
    <div class="grid grid-cols-2 gap-4 p-6 rounded shadow">
        <div>
            <label class="block text-sm font-medium">{{ __('messages.type') }}</label>
            <input type="text" name="type" 
                value="{{ old('type', $booking->payment->type ?? ($booking->payment_method === 'cash' ? 'Cash' : ($booking->payment_method === 'stripe' ? 'Credit Card' : 'N/A'))) }}" 
                readonly 
                class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.reference') }}</label>
            <input type="text" name="reference_id" value="{{ $booking->payment->reference ?? 'N/A'}}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

       <div>
            <label class="block text-sm font-medium">{{ __('messages.method') }}</label>
            <input type="text" name="method" 
                value="{{ old('method', $booking->payment->method ?? $booking->payment_method ?? 'N/A') }}" 
                readonly 
                class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2 capitalize">
        </div>


        <div>
            <label class="block text-sm font-medium">{{ __('messages.transaction') }}</label>
            <input type="text" name="transaction_number" value="{{ $booking->payment->transaction ?? '-' }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.amount') }}</label>
           <input type="text" name="amount" value="{{ old('amount', 
                number_format(
                    $booking->payment->amount ?? 
                    ($booking->payment_method === 'cash' ? $booking->amount_final : $booking->advance),
                    2
                )
            ) }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">

        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.currency_number') }}</label>
            <input type="text" name="currency_number" value="{{ $booking->payment->currency_code ?? '978' }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.currency') }}</label>
            <input type="text" name="currency" value="{{ $booking->payment->currency_symbol ?? '€' }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.ip_address') }}</label>
            <input type="text" name="ip_address" value="{{ $booking->payment->created_ip ?? 'N/A' }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.creation_time') }}</label>
            <input type="text" name="created_at" value="{{ $booking->payment->created_at ?? 'N/A' }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.renewal_time') }}</label>
            <input type="text" name="updated_at" value="{{ $booking->payment->updated_at ?? 'N/A' }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.control_time') }}</label>
            <input type="text" name="control_time" value="{{ old('control_time', '-') }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.confirmation_time') }}</label>
            <input type="text" name="confirmation_time" value="{{ old('confirmation_time', '-') }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.result') }}</label>
            <input type="text" name="result" value="{{ $booking->payment->result ?? '-' }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.situation') }}</label>
            <input type="text" name="situation" value="{{ $booking->payment->status ?? 'N/A' }}" readonly class="w-full mt-1 border border-gray-300 rounded-md bg-gray-200 text-gray-700 shadow-sm p-2">
        </div>
    </div>

</div>
<div x-show="tab === 'payment'" class="mt-6">
    <div class="grid grid-cols-2 gap-4  p-6 rounded shadow">

        <div>
            <label class="block text-sm font-medium">{{ __('messages.billable_day') }}</label>
            <input type="text" name="billable_days" value="{{ $booking->days}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.analysis') }}</label>
            <input type="text" name="analysis" value="{{$booking->range_prices}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.total_for_vehicle') }}</label>
            <input type="text" name="total_vehicle" value="{{ $booking->car_price}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.credit_card_discount') }}</label>
            <input type="text" name="cc_discount" value="{{$booking->car_discount_cc}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.total_for_vehicle_credit_card') }}</label>
            <input type="text" name="total_vehicle_cc" value="{{$booking->car_price_cc}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.cash_discount') }}</label>
            <input type="text" name="cash_discount" value="{{ $booking->car_discount_cash}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.total_for_vehicle_cash') }}</label>
            <input type="text" name="total_vehicle_cash" value="{{$booking->car_price_cash}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.payment_method') }}</label>
            <input type="text" name="payment_method" value="{{$booking->payment_method}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.total_for_extras') }}</label>
            <input type="text" name="total_extras" value="{{$booking->extras_price}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.pickup_time') }}</label>
            <input type="text" name="pickup_time" value="{{$booking->date_start}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.delivery_time') }}</label>
            <input type="text" name="delivery_time" value="{{$booking->date_stop}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.pickup_location') }}</label>
            <input type="text" name="pickup_location" value="{{$booking->location_start_price}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.delivery_location') }}</label>
            <input type="text" name="delivery_location" value="{{$booking->location_stop_price}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        @php
            $total = $booking->amount + $booking->extras_price + $booking->location_start_price + $booking->location_stop_price;
        @endphp

        <div>
            <label class="block text-sm font-medium">{{ __('messages.total') }}</label>
            <input type="text" name="total" value="{{$total}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.discount_code') }}</label>
            <input type="text" name="discount_code" value="{{$booking->discount_code}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.discount %') }}</label>
            <input type="text" name="discount_percent" value="{{$booking->discount_percent}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">{{ __('messages.final_total') }}</label>
            <input type="text" name="final_total" value="{{$booking->amount_final}}" readonly class="w-full mt-1 bg-gray-200 text-gray-700 border border-gray-300 rounded p-2">
        </div>

    </div>
</div>


    </div>
  

    <!-- Extras -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let extraIndex = {{ $booking->features ? $booking->features->count() : 0 }};
            
            // Add extra functionality
            document.getElementById('add-extra').addEventListener('click', function() {
                const tbody = document.querySelector('table tbody');
                const noExtrasRow = tbody.querySelector('td[colspan="4"]');
                
                // Remove "no extras" message if it exists
                if (noExtrasRow) {
                    noExtrasRow.parentElement.remove();
                }
                
                const newRow = document.createElement('tr');
                newRow.className = 'extra-row hover:bg-gray-50 transition-colors duration-150';
                newRow.innerHTML = `
                    <td class="px-6 py-4">
                        <select name="extras[${extraIndex}][id]" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach ($allExtras as $option)
                                <option value="{{ $option->id }}">{{ $option->title_en }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td class="px-6 py-4">
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-sm">$</span>
                            <input type="number" name="extras[${extraIndex}][price]" 
                                class="w-full pl-7 pr-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                                value="0.00" step="0.01" min="0">
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="extras[${extraIndex}][charge_per_day]" value="1" 
                                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                        </label>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button type="button" class="inline-flex items-center justify-center w-8 h-8 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all duration-200 remove-extra">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </td>
                `;
                
                tbody.appendChild(newRow);
                extraIndex++;
            });
            
            // Remove extra functionality
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-extra')) {
                    const row = e.target.closest('tr');
                    row.remove();
                    
                    // If no rows left, show "no extras" message
                    const tbody = document.querySelector('table tbody');
                    if (tbody.children.length === 0) {
                        const noExtrasRow = document.createElement('tr');
                        noExtrasRow.innerHTML = `
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </div>
                                    <p class="text-gray-500 text-sm">No extras added yet</p>
                                    <p class="text-gray-400 text-xs mt-1">Click "Add Extra" to get started</p>
                                </div>
                            </td>
                        `;
                        tbody.appendChild(noExtrasRow);
                    }
                }
            });
        });
    </script>
    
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

                const remarks = document.getElementById('remarks_notes');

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

                if (remarks) CKEDITOR.replace('remarks_notes', config);

                console.log('CKEditor initialization complete');
            } catch (err) {
                console.error('Error initializing CKEditor:', err);
            }
        });
    </script>

@endsection