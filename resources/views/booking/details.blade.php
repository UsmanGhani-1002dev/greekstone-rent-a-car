@extends('layouts.app')

@section('content')

    <div class="max-w-4xl mx-auto p-8 bg-white shadow-lg border-2 border-primary-100 rounded-lg my-10" id="printable-area">
        @if(isset($booking) && $booking->status == 5)
            <h1 class="text-4xl font-bold text-center mb-6 text-primary-500">
                <p>{{ $cmsSections->title ?? '' }}</p>
            </h1>
        @else
            <h1 class="text-4xl font-bold text-center mb-6 text-primary-500">
                <p>{{ __('messages.booking_details') }}</p>
            </h1>
        @endif

        @if(isset($booking) && $booking->status == 5)
            <div class="text-center text-lg mb-6">
                <p>{!! $cmsSections->text ?? '' !!}</p>
            </div>
        @endif

        <!-- Booking Information -->
        <div class="bg-white rounded-lg p-6 max-w-4xl mx-auto">
            @if($booking)
                    <!-- Booking Code -->
                    <div class="bg-[#e5f1ff] text-center py-4 mb-6 rounded-lg">
                        <span class="text-lg font-semibold">{{ __('messages.your_booking_code_is') }}:</span>
                        <span class="text-2xl font-bold text-primary-600">{{ $booking->token }}</span>
                    </div>

                    <!-- Date & Location Section -->

                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-3 text-gray-700">{{ __('messages.date_location') }}</h2>
                        <ul class="space-y-2">
                            <li><strong>{{ __('messages.pickup') }}:</strong>
                                {{ \Carbon\Carbon::parse($booking->date_start)->format('l, d F Y H:i') }}
                                {{ $bookingData['pickup_time'] ?? '' }}</li>
                            <li><strong>{{ __('messages.pickup_location') }}:</strong> {{ $pickupLocation->title_en ?? 'N/A' }}</li>

                            @if(!empty($booking->flight_number))
                                <li><strong>{{ __('messages.flight_number') }}:</strong> {{ $booking->flight_number }}</li>
                            @elseif(!empty($booking->accommodation_start))
                                <li><strong>{{ __('messages.pickup_accommodation') }}:</strong> {{ $booking->accommodation_start }}</li>
                            @else
                                <li><strong>{{ __('messages.flight/accommodation') }}:</strong> —</li>
                            @endif

                            <li><strong>{{ __('messages.return') }}:</strong>
                                {{ \Carbon\Carbon::parse($booking->date_stop)->format('l, d F Y H:i') }}
                                {{ $bookingData['return_time'] ?? '' }}</li>
                            <li><strong>{{ __('messages.return_location') }}:</strong> {{ $returnLocation->title_en ?? 'N/A' }}</li>

                            @if(!empty($booking->flight_number_return))
                                <li><strong>{{ __('messages.return_flight_number') }}:</strong> {{ $booking->flight_number_return }}
                                </li>
                            @elseif(!empty($booking->accommodation_stop))
                                <li><strong>{{ __('messages.return_accommodation') }}:</strong> {{ $booking->accommodation_stop }}</li>
                            @else
                                <li><strong>{{ __('messages.flight/accommodation') }}:</strong> —</li>
                            @endif

                            <li><strong>{{ __('messages.rental_duration') }}:</strong> {{ $booking->days }}
                                {{ __('messages.days') }}</li>
                        </ul>
                    </div>

                    <!-- Selected Vehicle Section -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-3 text-gray-700">{{ __('messages.selected_vehicle') }}</h2>
                        <p><strong>{{ __('messages.vehicle') }}:</strong> {{ $booking->car->title ?? 'N/A' }}</p>
                        <p><strong>{{ __('messages.rental_period') }}:</strong> {{ $booking->range_prices }}</p>
                        <p><strong>{{ __('messages.for_the_vehicle_official_price') }}:</strong> €
                            {{ number_format($booking->car_price, 2) }}</p>
                        <p>
                            <strong>
                                {{ $booking->payment_method === 'stripe' ? 'Card Discount' : 'Pay On Arrival Discount' }}:
                            </strong>
                            - (€
                            {{ number_format(
                    $booking->payment_method === 'stripe'
                    ? $booking->car_discount_cc
                    : $booking->car_discount_cash,
                    2
                ) }}
                            )
                        </p>
                        <p class="font-semibold text-lg text-primary-600">
                            Subtotal: €
                            {{ number_format(
                    $booking->payment_method === 'stripe'
                    ? $booking->car_price_cc
                    : $booking->car_price_cash,
                    2
                ) }}
                        </p>
                    </div>

                    <!-- Extras Section -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-3 text-gray-700">{{ __('messages.extras') }}</h2>

                        @if ($booking->extras_price > 0 && isset($booking->features) && count($booking->features))
                            <p>{{ __('messages.includes') }}:</p>
                            <ul class="list-disc ml-6 space-y-1">
                                {{-- <li><strong>Duration of rental:</strong> {{ $booking->days }} days</li> --}}
                                @foreach($booking->features as $feature)
                                    @php
                                        $title = $feature->feature->title_en ?? 'Extra';
                                        $price = $feature->price;
                                        $isPerDay = $feature->feature->charge_per_day ?? false;
                                    @endphp
                                    <li>
                                        {{ $title }} -
                                        @if($isPerDay)
                                            {{ $booking->days }} × {{ number_format($price, 2) }}/day =
                                            €{{ number_format($price * $booking->days, 2) }}
                                        @else
                                            €{{ number_format($price, 2) }}
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                            <p class="font-semibold text-lg text-primary-600 mt-2">
                                {{ __('messages.extras_subtotal') }}: € {{ number_format($booking->extras_price, 2) }}
                            </p>
                        @else
                            <p>{{ __('messages.no_extras_selected') }}</p>
                        @endif
                    </div>

                    @php
                        $startCost = $booking->location_start_price ?? 0;
                        $stopCost = $booking->location_stop_price ?? 0;
                        $totalLocationCost = $startCost + $stopCost;
                    @endphp

                    @if ($totalLocationCost > 0)
                        <!-- Location Cost Section -->
                        <div class="mb-6">
                            <h2 class="text-xl font-semibold mb-3 text-gray-700">{{ __('messages.location_cost') }}</h2>
                            <p><strong>{{ __('messages.location_cost') }}:</strong> € {{ number_format($totalLocationCost, 2) }}</p>
                        </div>
                    @endif


                    <!-- Total Charge Section -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-3 text-gray-700">{{ __('messages.total_charge') }}</h2>
                        <p class="capitalize"><strong>{{ __('messages.payment_method') }}:</strong> {{ $booking->payment_method }}
                        </p>
                @php
                    $car_price_total = $booking->payment_method === 'stripe'
                        ? $booking->car_price_cc
                        : $booking->car_price_cash;

                    $totalCost = $car_price_total + $booking->extras_price + $totalLocationCost;
                @endphp
                        <p><strong>{{ __('messages.total_cost_of_rental') }}:</strong> € {{ number_format($totalCost, 2) }}</p>
                        @if(!empty($booking->discount_percent))
                            <p><strong>{{ __('messages.greekstones_club_member_discount') }}:</strong> -€
                                {{ $booking->discount_percent }}</p>
                        @endif
                        <p><strong>{{ __('messages.deposit') }}:</strong> €
                            {{ $booking->advance ? number_format($booking->advance, 2) : 'N/A' }}</p>
                        <p class="font-semibold text-lg text-primary-600">{{ __('messages.balance_to_pay_on_delivery') }}: €
                            {{ $booking->amount_final }}</p>
                    </div>

                    <!-- Customer Information Section -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold mb-3 text-gray-700">{{ __('messages.customer_information') }}</h2>
                        <ul class="space-y-2">
                            <li><strong>{{ __('messages.full_name') }}:</strong> {{ $booking->first_name }}
                                {{ $booking->last_name }}</li>
                            <li><strong>{{ __('messages.address') }}:</strong> {{ $booking->address_street }}</li>
                            <li><strong>{{ __('messages.city') }}:</strong> {{ $booking->address_city }}</li>
                            <li><strong>{{ __('messages.zip_code') }}:</strong> {{ $booking->address_code }}</li>
                            <li><strong>{{ __('messages.state_country') }}:</strong> {{ $booking->address_country }}</li>
                            <li><strong>{{ __('messages.phone') }}:</strong> {{ $booking->phone1 }}</li>
                            <li><strong>{{ __('messages.mobile') }}:</strong> {{ $booking->phone2 }}</li>
                            <li><strong>{{ __('messages.fax') }}:</strong> {{ $booking->fax }}</li>
                            <li><strong>{{ __('messages.email') }}:</strong> {{ $booking->email }}</li>
                            <li><strong>{{ __('messages.remarks') }}:</strong>
                                <div class="space-y-4"> {!! $booking->notes !!} </div>
                            </li>
                        </ul>
                    </div>


                    <!-- Footer -->
                    <div class="bg-[#e5f1ff] text-center py-4 mt-8 rounded-lg">
                        <p class="text-center text-sm">{{ __('messages.contact_us') }} <a
                                href="mailto:info@greekstones-rentacar.com"
                                class="text-primary-600 underline">info@greekstones-rentacar.com</a></p>
                        <p class="text-center text-sm mt-1">{{ __('messages.reservation_code') }}:
                            <strong>{{ $booking->token }}</strong></p>
                    </div>

                    <!-- Action Buttons -->

                    <div class="flex justify-end space-x-4 mt-6">
                        <button
                            class="px-6 py-3 bg-[#28C2BA] text-white font-semibold rounded-lg shadow-md hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50"
                            onclick="sendEmail(event)">Send Email</button>
                        <button
                            class="px-6 py-3 bg-primary-600 text-white font-semibold rounded-lg shadow-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50"
                            onclick="printOnlyContent()">Print</button>
                    </div>
                </div>


            @else
            <p class="text-red-600">No booking details found.</p>
        @endif
    </div>
    </div>

    <script>
        function printOnlyContent() {
            const printContents = document.getElementById('printable-area').innerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }

        function sendEmail(event) {
            // Prevent the default form submission or button click behavior
            event.preventDefault();

            // Send an AJAX request to trigger email sending
            fetch('/send-booking-confirmation', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    booking_token: '{{ $booking->token }}' // Pass the booking token to identify the booking
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.message) {
                        alert(data.message);
                    } else {
                        alert('There was an error sending the email.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('There was an error sending the email.');
                });
        }
    </script>

@endsection