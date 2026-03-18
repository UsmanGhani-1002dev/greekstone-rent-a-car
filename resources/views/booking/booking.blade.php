@extends('layouts.app')

@section('title', 'Reservations')

@section('content')
    <div class="container mx-auto my-10 md:p-5 p-0">
        <div class="bg-white p-6 rounded shadow-md">
            <h2 class="text-2xl font-bold mb-6">{{ __('messages.online_car_reservation') }}</h2>

            <div class="border-b mb-4">
                <ul class="md:flex justify-between md:space-y-0 space-y-2 space-x-0 md:space-x-2">
                    <li class="w-full">
                        <button id="step-1-btn" class="step-btn bg-primary-500 text-white py-2 w-full relative group">
                            1. {{ __('messages.booking_tabs.booking_details') }}
                            <span class="not-allowed-icon hidden absolute top-1 right-2 text-red-500 text-xl"></span>
                        </button>
                    </li>
                    <li class="w-full">
                        <button id="step-2-btn" class="step-btn bg-gray-200 py-2 w-full relative group">
                            2. {{ __('messages.booking_tabs.car_details') }}
                            <span class="not-allowed-icon hidden absolute top-1 right-2 text-red-500 text-xl"></span>
                        </button>
                    </li>
                    <li class="w-full">
                        <button id="step-3-btn" class="step-btn bg-gray-200 py-2 w-full relative group">
                            3. {{ __('messages.booking_tabs.your_details') }}
                            <span class="not-allowed-icon hidden absolute top-1 right-2 text-red-500 text-xl"></span>
                        </button>
                    </li>
                    <li class="w-full">
                        <button id="step-4-btn" class="step-btn bg-gray-200 py-2 w-full relative group">
                            4. {{ __('messages.booking_tabs.payment_method') }}
                            <span class="not-allowed-icon hidden absolute top-1 right-2 text-red-500 text-xl"></span>
                        </button>
                    </li>
                </ul>
            </div>

            <form action="{{ route('booking.store') }}" method="POST" id="bookingForm" class="font-maven">
                @csrf
                <div class="flex flex-col space-y-4 space-x-0 sm:flex-row sm:space-x-8 sm:space-y-0">
                    <div class="w-full mx-auto mt-10">
                        <!-- Step 1: Booking Details -->
                        <div id="step-1">
                            <h3 class="text-xl font-semibold mb-4">{{ __('messages.booking_deatils.date') }}</h3>

                            @php
                                $times = [];
                                for ($hour = 0; $hour < 24; $hour++) {
                                    for ($minute = 0; $minute < 60; $minute += 15) {
                                        $times[] = sprintf('%02d:%02d', $hour, $minute);
                                    }
                                }
                                $defaultTime = '09:00';
                            @endphp
                            
                            <!-- Date Fields -->
                            <div class="grid grid-cols-2 gap-6 mb-4">
                                <div>
                                    <label for="pickup" class="block text-sm">{{ __('messages.booking_deatils.pickup_date') }}</label>
                                    <input type="date" id="pickup" name="pickup_date"
                                        class="border rounded px-4 py-2 w-full" min="{{ now()->format('Y-m-d') }}">
                                </div>
                                <div>
                                    <label for="return" class="block text-sm">{{ __('messages.booking_deatils.return_date') }}</label>
                                    <input type="date" id="return" name="return_date"
                                        class="border rounded px-4 py-2 w-full">
                                </div>
                            </div>
                            
                            <h3 class="text-xl font-semibold mb-4">{{ __('messages.booking_deatils.location_time') }}</h3>
                            
                            <!-- Pickup Row -->
                            <div class="grid grid-cols-2 gap-6 mb-4">
                                <div>
                                    <label for="pickup_location" class="block text-sm">{{ __('messages.booking_deatils.pickup_location') }}</label>
                                    <select id="pickup_location" name="pickup_location"
                                        class="border rounded px-4 py-2 w-full"
                                        onchange="updateReturnLocation(); toggleFlightInputs();">
                                        @foreach ($locations as $location)
                                            <option value="{{ $location->id }}"
                                                    data-type="{{ $location->title_en }}"
                                                    data-price="{{ $location->price }}"
                                                    {{ str_contains($location->title_en, 'Airport') ? 'selected' : '' }}>
                                                {{ $location->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="pickup_time" class="block text-sm">{{ __('messages.booking_deatils.pickup_time') }}</label>
                                    <select id="pickup_time" name="pickup_time" class="border rounded px-4 py-2 w-full">
                                        @foreach($times as $time)
                                            <option value="{{ $time }}" {{ $time == $defaultTime ? 'selected' : '' }}>
                                                {{ $time }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Optional Flight Field -->
                            <div id="pickup-flight-container" class="mb-4 hidden">
                                <label for="pickup_flight_number" class="block text-sm">{{ __('messages.booking_deatils.flight_number') }}</label>
                                <input type="text" id="pickup_flight_number" name="pickup_flight_number"
                                       class="border rounded px-4 py-2 w-full" placeholder="{{ __('messages.booking_deatils.flight_number_placeholder') }}">
                            </div>
                            
                            <!-- Return Row -->
                            <div class="grid grid-cols-2 gap-6 mb-4">
                                <div>
                                    <label for="return_location" class="block text-sm">{{ __('messages.booking_deatils.return_location') }}</label>
                                    <select id="return_location" name="return_location"
                                        class="border rounded px-4 py-2 w-full" onchange="toggleFlightInputs();">
                                        @foreach ($locations as $location)
                                            <option value="{{ $location->id }}"
                                                    data-type="{{ $location->title_en }}"
                                                    data-price="{{ $location->price }}"
                                                    {{ str_contains($location->title_en, 'Airport') ? 'selected' : '' }}>
                                                {{ $location->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="return_time" class="block text-sm">{{ __('messages.booking_deatils.return_time') }}</label>
                                    <select id="return_time" name="return_time" class="border rounded px-4 py-2 w-full">
                                        @foreach($times as $time)
                                            <option value="{{ $time }}" {{ $time == $defaultTime ? 'selected' : '' }}>
                                                {{ $time }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Optional Return Flight Field -->
                            <div id="return-flight-container" class="mb-4 hidden">
                                <label for="return_flight_number" class="block text-sm">{{ __('messages.booking_deatils.return_flight_number') }}</label>
                                <input type="text" id="return_flight_number" name="return_flight_number"
                                       class="border rounded px-4 py-2 w-full" placeholder="{{ __('messages.booking_deatils.return_flight_number_placeholder') }}">
                            </div>


                            <!-- Checkbox for Same Return Location -->
                            <div class="mb-4">
                                <input type="checkbox" id="same_location" name="same_location" class="mr-2"
                                    onclick="syncLocations()">
                                <label for="same_location" class="text-sm">{{ __('messages.booking_deatils.same_as_pickup') }}</label>
                            </div>

                        
                            <!-- Discount Code -->
                            <div class="mt-4">
                                <label for="BookingDiscountCode" class="block text-sm font-bold text-gray-600 mb-2">{{ __('messages.booking_deatils.greekstones_member') }}</label>
                                <input 
                                    type="text" 
                                    id="BookingDiscountCode" 
                                    name="dataBookingdiscount_code"
                                    class="bg-white border border-gray-300 rounded-xl p-3 shadow-sm w-full outline-none text-gray-700 placeholder-gray-400"
                                    placeholder="{{ __('messages.booking_deatils.greekstones_member_placeholder') }}"
                                    maxlength="15"
                                    autocomplete="off"
                                />
                                <div id="errorMessage" class="text-sm text-red-500 hidden">{{ __('messages.booking_deatils.invalid_code') }}</div>
                            </div>
                            
                           <script>
                                const input = document.getElementById('BookingDiscountCode');
                                const errorMessage = document.getElementById('errorMessage');
    
                                input.addEventListener('input', () => {
                                    let val = input.value.toUpperCase();
                                    val = val.replace(/[^GRIE09\d-]/g, '');
                                    val = val.replace(/-/g, '');
                                    if (val.length > 12) val = val.slice(0, 12);
    
                                    const prefix = val.slice(0, 4);
    
                                    if (prefix !== 'GRI9' && prefix !== 'GRE9') {
                                        showError('{{ __('messages.booking_deatils.code_format') }}');
                                        input.value = val;
                                        return;
                                    }
    
                                    let rest = val.slice(4).replace(/\D/g, '');
                                    if (rest.length >= 6 && rest.charAt(5) !== '1') {
                                        rest = rest.substring(0, 5) + '1' + rest.substring(6);
                                    }
                                    if (rest.length > 8) rest = rest.slice(0, 8);
    
                                    let formatted = prefix;
                                    if (rest.length > 0) formatted += rest.substring(0, 5);
                                    if (rest.length > 5) formatted += '-' + rest.charAt(5);
                                    if (rest.length > 6) formatted += '-' + rest.substring(6, 8);
    
                                    input.value = formatted;
    
                                    const pattern = /^(GRI9|GRE9)\d{5}-1-\d{2}$/;
                                    if (!pattern.test(formatted)) {
                                        showError('{{ __('messages.booking_deatils.code_format') }}');
                                        return;
                                    }
    
                                    // ✅ Server-side validation via AJAX
                                    fetch('{{ route('booking.validate.discount') }}', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                        },
                                        body: JSON.stringify({ code: formatted })
                                    })
                                    .then(res => res.json())
                                    .then(data => {
                                        if (data.valid) {
                                            errorMessage.style.display = 'none';
                                            input.classList.remove('border-red-500');
                                            input.classList.add('border-green-500');
                                        } else {
                                            showError('{{ __('messages.booking_deatils.invalid_code') }}');
                                        }
                                    });
                                });
    
                                function showError(message) {
                                    errorMessage.style.display = 'block';
                                    errorMessage.innerText = message;
                                    input.classList.remove('border-green-500');
                                    input.classList.add('border-red-500');
                                }
                            </script>




                            <!-- Error Message -->
                            <div id="error-message" class="text-red-500 mb-4 hidden"></div>

                            <div class="flex justify-end">
                                <button type="button" id="next-step"
                                    class="bg-primary-500 text-white py-3 px-8 rounded mt-4 continue_button">
                                    {{ __('messages.booking_deatils.continue') }}
                                </button>
                            </div>
                        </div>

                        <script>
                            const cmsSetting = {
                                minimum_rental_period: {{ $minimumRentalPeriod ?? 3 }}
                            };
                        </script>

                        <script>

                            window.carWithPrices = [];

                            document.addEventListener('DOMContentLoaded', function () {
                                const pickupInput = document.getElementById('pickup');
                                const returnInput = document.getElementById('return');

                                const today = new Date();

                                // Set pickup date to tomorrow
                                const pickupDate = new Date(today);
                                pickupDate.setDate(today.getDate() + 1);
                                const pickupFormatted = pickupDate.toISOString().split('T')[0];
                                pickupInput.value = pickupFormatted;

                                // Set return date to 3 days after pickup
                                const returnDate = new Date(pickupDate);
                                returnDate.setDate(returnDate.getDate() + 3);
                                const returnFormatted = returnDate.toISOString().split('T')[0];
                                returnInput.value = returnFormatted;
                                returnInput.setAttribute('min', pickupFormatted);
                            });
                            
                            document.getElementById('next-step').addEventListener('click', function () {
                                const pickupDate = document.getElementById('pickup').value;
                                const returnDate = document.getElementById('return').value;
                        
                                if (!pickupDate || !returnDate) {
                                    alert("Please fill in both pickup and return dates.");
                                    return;
                                }
                        
                                const pickup = new Date(pickupDate);
                                const returnDateObj = new Date(returnDate);
                        
                                if (isNaN(pickup.getTime()) || isNaN(returnDateObj.getTime())) {
                                    alert("Please provide valid dates.");
                                    return;
                                }
                        
                                const totalRentalDays = Math.floor((returnDateObj - pickup) / (1000 * 60 * 60 * 24));
                        
                                const pickupSelect = document.getElementById('pickup_location');
                                const returnSelect = document.getElementById('return_location');
                        
                                const pickupOption = pickupSelect.options[pickupSelect.selectedIndex];
                                const returnOption = returnSelect.options[returnSelect.selectedIndex];
                        
                                const pickupLocationPrice = pickupOption.getAttribute('data-price');
                                const returnLocationPrice = returnOption.getAttribute('data-price');
                        
                                const data = {
                                    _token: document.querySelector('input[name="_token"]').value,
                                    pickup_date: pickupDate,
                                    return_date: returnDate,
                                    pickup_time: document.getElementById('pickup_time').value,
                                    return_time: document.getElementById('return_time').value,
                                    pickup_location: pickupSelect.value,
                                    pickup_location_price: pickupLocationPrice,
                                    pickup_flight_number: document.getElementById('pickup_flight_number').value,
                                    return_location: returnSelect.value,
                                    return_location_price: returnLocationPrice,
                                    return_flight_number: document.getElementById('return_flight_number').value,
                                    same_location: document.getElementById('same_location').checked,
                                    dataBookingdiscount_code: document.getElementById('BookingDiscountCode').value,
                                    total_rental_days: totalRentalDays,
                                };
                        
                                fetch("{{ route('booking.step1.store') }}", {
                                    method: "POST",
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': data._token
                                    },
                                    body: JSON.stringify(data)
                                })
                                .then(response => response.json())
                                .then(res => {
                                    if (res.success) {
                                        console.log('Step 1 saved successfully.');
                                        // Proceed to next step
                                    } else {
                                        console.error('Error saving step 1:', res.message);
                                        document.getElementById('error-message').classList.remove('hidden');
                                        document.getElementById('error-message').textContent = res.message || 'Error saving data.';
                                    }
                                })
                                .catch(error => {
                                    document.getElementById('error-message').classList.remove('hidden');
                                    document.getElementById('error-message').textContent = 'Unexpected error occurred.';
                                });
                            });
                        </script>
                        
                        
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const pickupInput = document.getElementById('pickup');
                                const returnInput = document.getElementById('return');
                                const discountInput = document.getElementById('BookingDiscountCode');
                                const discountStatusMessage = document.getElementById('discount_status_message');
                                const discountMsgContainer = document.getElementById('discount-message');
                                
                                function updateStopSalesButtons(carsWithPrices) {
                                    carsWithPrices.forEach(car => {
                                        const carLabel = document.querySelector(`label[data-car-id="${car.id}"]`);
                                        if (!carLabel) return;

                                        // Find the button within this car's label
                                        const bookButton = carLabel.querySelector('button');
                                        if (!bookButton) return;

                                        if (car.category && car.category.stop_sales_for_period) {
                                            // Show as not available
                                            bookButton.disabled = true;
                                            bookButton.className = 'w-[100%] h-12 md:w-32 md:h-32 bg-gray-400 text-white px-3 py-1.5 rounded font-semibold cursor-not-allowed text-sm flex items-center justify-center text-center';
                                            bookButton.textContent = '{{ __('messages.car_details.not_available') }}';
                                            bookButton.title = 'Not available for the requested period';
                                            bookButton.type = 'button';
                                            // Remove data attributes and class
                                            bookButton.removeAttribute('data-car-id');
                                            bookButton.removeAttribute('data-car-name');
                                            bookButton.classList.remove('book-now-btn');
                                        } else {
                                            // Show as available
                                            bookButton.disabled = false;
                                            bookButton.className = 'bg-primary-500 text-white px-4 py-2 rounded font-semibold hover:bg-orange-600 book-now-btn mt-0 sm:mt-0 sm:absolute sm:right-4 sm:top-1/2 sm:transform sm:-translate-y-1/2';
                                            bookButton.textContent = '{{ __('messages.car_details.book_now') }}';
                                            bookButton.title = '';
                                            bookButton.type = 'button';
                                            // Add data attributes back
                                            bookButton.setAttribute('data-car-id', car.id);
                                            bookButton.setAttribute('data-car-name', car.title);
                                            if (!bookButton.classList.contains('book-now-btn')) {
                                                bookButton.classList.add('book-now-btn');
                                            }
                                        }
                                    });
                                }

                                function handleDateChange() {
                                        // Read from localStorage first
                                        let pickupDate = localStorage.getItem('pickup');
                                        let returnDate = localStorage.getItem('return');

                                        // If localStorage doesn't have values, read from inputs
                                        if (!pickupDate || !returnDate) {
                                            pickupDate = pickupInput.value;
                                            returnDate = returnInput.value;
                                        }

                                        // If still no valid dates, set default ones
                                        if (!pickupDate || !returnDate) {
                                            const today = moment();
                                            const threeDaysLater = moment().add(3, 'days');

                                            pickupDate = today.format('YYYY-MM-DD');
                                            returnDate = threeDaysLater.format('YYYY-MM-DD');

                                            // Set default to localStorage so it stays consistent
                                            localStorage.setItem('pickup', pickupDate);
                                            localStorage.setItem('return', returnDate);
                                        }

                                        // Update input fields visually (so user sees correct values)
                                        pickupInput.value = pickupDate;
                                        returnInput.value = returnDate;

                                        const discountCode = discountInput ? (localStorage.getItem('BookingDiscountCode') || discountInput.value.trim()) : null;

                                        console.log('Pickup Date:', pickupDate);
                                        console.log('Return Date:', returnDate);

                                        if (pickupDate && returnDate) {
                                            fetch('{{ route('booking.updateDates') }}', {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                },
                                                body: JSON.stringify({
                                                    pickup_date: pickupDate,
                                                    return_date: returnDate,
                                                    discount_code: discountCode,
                                                }),
                                            })
                                            .then(response => response.json())
                                            .then(data => {
                                                // console.log('Response from server:', data);

                                                // Set global discount percentage
                                                window.discountPercentage = data.discountPercentage || 0;

                                                // Show discount message
                                                if (discountMsgContainer) {
                                                    if (discountCode !== '' && data.discountApplied) {
                                                        discountMsgContainer.innerHTML = `
                                                        <div class="my-3 bg-green-50 border-l-4 border-green-400 p-4 rounded">
                                                            <h4 class="font-bold text-lg mb-1 text-green-700">{{ __('messages.booking_deatils.greekstones_member') }}</h4>
                                                            <p class="text-sm text-green-600">Additional discount ${data.discountPercentage}% will be applied.</p>
                                                        </div>
                                                    `;
                                                    } else {
                                                        discountMsgContainer.innerHTML = '';
                                                    }
                                                }

                                                // Discount status
                                                if (discountStatusMessage) {
                                                    if (discountCode) {
                                                        if (data.discountApplied) {
                                                            discountStatusMessage.textContent = 'Valid discount code!';
                                                            discountStatusMessage.classList.remove('text-red-500', 'hidden');
                                                            discountStatusMessage.classList.add('text-green-500');
                                                        } else {
                                                            discountStatusMessage.textContent = 'Invalid discount code!';
                                                            discountStatusMessage.classList.remove('text-green-500', 'hidden');
                                                            discountStatusMessage.classList.add('text-red-500');
                                                        }
                                                    } else {
                                                        discountStatusMessage.textContent = '';
                                                        discountStatusMessage.classList.add('hidden');
                                                    }
                                                }

                                                if (data.success) {
                                                    const carsWithPrices = data.carsWithPrices;
                                                    window.carWithPrices = carsWithPrices;
                                                    
                                                    // Update stop sales button
                                                    updateStopSalesButtons(carsWithPrices);

                                                    carsWithPrices.forEach(car => {
                                                        const carElements = document.querySelectorAll(`[data-car-id="${car.id}"]`);

                                                        if (carElements.length > 0) {
                                                            carElements.forEach(carElement => {
                                                                const calculatedPriceElement = carElement.querySelector('.calculated-price');
                                                                const payOnlinePriceElement = carElement.querySelector('.pay-online-price');
                                                                const payOnArrivalPriceElement = carElement.querySelector('.pay-on-arrival-price');

                                                                if (calculatedPriceElement) {
                                                                    const totalPrice = parseFloat(car.totalPrice);
                                                                    const pricePerDay = parseFloat(car.season_price);

                                                                    if (!isNaN(totalPrice)) {
                                                                        calculatedPriceElement.textContent = `€${totalPrice.toFixed(2)}`;
                                                                        calculatedPriceElement.setAttribute('data-price-per-day', pricePerDay);
                                                                    }
                                                                }

                                                                if (payOnlinePriceElement) {
                                                                    const payOnlinePrice = parseFloat(car.pay_online_price);
                                                                    if (!isNaN(payOnlinePrice)) {
                                                                        payOnlinePriceElement.textContent = `€${payOnlinePrice.toFixed(2)}`;
                                                                    }
                                                                }

                                                                if (payOnArrivalPriceElement) {
                                                                    const payOnArrivalPrice = parseFloat(car.pay_on_arrival_price);
                                                                    if (!isNaN(payOnArrivalPrice)) {
                                                                        payOnArrivalPriceElement.textContent = `€${payOnArrivalPrice.toFixed(2)}`;
                                                                    }
                                                                }

                                                                const tooltipElements = carElement.querySelectorAll('.calculated-price');
                                                                tooltipElements.forEach(el => attachTooltipListeners(el, car));
                                                            });
                                                        } else {
                                                            // console.error(`Car element not found for car ID: ${car.id}`);
                                                        }
                                                    });

                                                } else if (data.error) {
                                                    const errorMessage = document.getElementById('error-message');
                                                    errorMessage.textContent = data.error;
                                                    errorMessage.classList.remove('hidden');
                                                }
                                            })
                                            .catch(error => console.error('Error:', error));
                                    }
                                }

                                pickupInput.addEventListener('change', handleDateChange);
                                returnInput.addEventListener('change', handleDateChange);
                                if (discountInput) {
                                    discountInput.addEventListener('input', handleDateChange);
                                }

                                handleDateChange(); 
                                
                            });
                        </script>
                        
                        <!-- Step 2: Car Selection -->
                        <div id="step-2" class="hidden">
                            <div class="grid grid-cols-1 gap-4">
                                @foreach ($carsWithPrices as $car)
                                    @php
                                        // Get the discounts from the car's category
                                        $creditCardDiscount = $car->category->credit_card_discount ?? 0;
                                        $cashDiscount = $car->category->cash_discount ?? 0;

                                        $pricePerDay = $car->season_price ?? 0;
                                        $pickup = request()->get('pickup');
                                        $return = request()->get('return');
                                        $totalDays = 0;
                                        $totalPrice = 0;

                                        if ($pickup && $return) {
                                            $totalDays =
                                                \Carbon\Carbon::parse($return)->diffInDays(
                                                    \Carbon\Carbon::parse($pickup),
                                                ) + 1;
                                            $totalPrice = $totalDays * $pricePerDay;
                                        }

                                        $payOnlinePrice = $totalPrice - $totalPrice * ($creditCardDiscount / 100);
                                        $payOnArrivalPrice = $totalPrice - $totalPrice * ($cashDiscount / 100);
                                        
                                        $locale = app()->getLocale();
                                        $carFeatures = $car->features->map(function($f) use ($locale) {
                                            return [
                                                'id' => $f->id,
                                                'title' => $f["title_{$locale}"] ?? $f->title_en ?? $f->title ?? '',
                                                'price' => $f->price,
                                                'charge_per_day' => $f->charge_per_day,
                                            ];
                                        });
                                    @endphp
                                    <label class="border p-4 rounded shadow flex flex-col sm:flex-row sm:items-center gap-6 relative"
                                        data-car-id="{{ $car->id }}" data-car-features='@json($carFeatures)'>
                                        <input type="radio" name="car_id" value="{{ $car->id }}" class="hidden"
                                            onclick="selectCar('{{ $car->title }}', '{{ $car->id }}')">

                                        <img src="{{ asset('storage/' . $car->pictures) }}" alt="{{ $car->title }}"
                                            class="w-60 h-36 sm:w-48 sm:h-32 object-contain rounded mx-auto sm:mx-0">

                                        <div class="flex-1">
                                            <h4 class="text-lg font-semibold">
                                                {{ $car->title_lan  }}
                                                <span class="text-gray-500 text-sm">({{ $car->category->name }})</span>
                                                @if($car->similarCars->isNotEmpty())
                                                    <span class="relative group cursor-pointer text-blue-600 font-medium ml-1 hover:underline">
                                                        {{ __('messages.car_details.or_similar') }}
                                            
                                                        <!-- Tooltip -->
                                                        <div class="absolute z-10 hidden group-hover:block w-max max-w-xs text-sm text-white bg-gray-800 rounded-lg shadow-lg p-2 mt-1 left-1/2 -translate-x-1/2">
                                                            {{ $car->similarCars->pluck('title')->implode("\n") }}
                                                        </div>
                                                    </span>
                                                @endif
                                            
                                            </h4>                                           

                                            <p class="text-sm text-gray-600 flex items-center gap-2">
                                                {{ $car->type }}, {{ $car->doors }} {{ __('messages.car_details.doors') }}, {{ $car->positions }}
                                                {{ __('messages.car_details.seats') }}
                                                @if ($car->air_conditioning == 'Yes')
                                                    , Aircon
                                                @endif
                                            </p>

                                            <p class="text-blue-600 font-bold text-sm mt-1 relative">
                                                {{ __('messages.car_details.brochure_rate') }}:
                                                <span
                                                    class="text-blue-800 brochure-price calculated-price cursor-pointer relative"
                                                    data-car-id="{{ $car->id }}"
                                                    data-price-per-day="{{ number_format($pricePerDay, 2, '.', '') }}">
                                                    €{{ number_format($totalPrice, 2) }}
                                                </span>
                                            </p>
                                            
                                            <!-- Tooltip Element -->
                                            <div id="car-tooltip-{{ $car->id }}" class="tooltip-content hidden absolute z-50 bg-gray-800 text-white p-2 rounded shadow-md text-sm whitespace-nowrap"
                                                style="bottom: 53%; left: 50%; transform: translateX(-50%);">
                                                Some tooltip content for {{ $car->title }}
                                            </div>

                                            <div class="text-red-600 font-semibold text-sm">
                                                {{ __('messages.car_details.pay_online') }}: <span
                                                    class="text-red-700 pay-online-price">€{{ number_format($payOnlinePrice, 2) }}</span>
                                            </div>
                                            <div class="text-red-600 font-semibold text-sm">
                                                {{ __('messages.car_details.pay_on_arrival') }}: <span
                                                    class="text-red-700 pay-on-arrival-price">€{{ number_format($payOnArrivalPrice, 2) }}</span>
                                            </div>

                                        </div>

                                         @if ($car->category->stop_sales_for_period)
                                            <button type="button" disabled
                                                class="w-32 h-32 bg-gray-400 text-white px-3 py-1.5 rounded font-semibold cursor-not-allowed text-sm flex items-center justify-center text-center"
                                                title="Not available for the requested period">
                                                {{ __('messages.car_details.not_available') }}
                                            </button>
                                        @else
                                            <button type="button" data-car-id="{{ $car->id }}" data-car-name="{{ $car->title }}"
                                                class="bg-primary-500 text-white px-4 py-2 rounded font-semibold hover:bg-orange-600 book-now-btn mt-0 sm:mt-0 sm:absolute sm:right-4 sm:top-1/2 sm:transform sm:-translate-y-1/2">
                                                {{ __('messages.car_details.book_now') }}
                                            </button>
                                        @endif

                                    </label>
                                @endforeach

                                <input type="hidden" id="selected-car-name" name="selected_car_name">
                                <input type="hidden" id="selected-car-id" name="selected_car_id">
                                <input type="hidden" id="cc_discount" name="cc_discount">
                                <input type="hidden" id="cash_discount" name="cash_discount">

                            </div>
                        </div>

                        <script>
                            function selectCar(carName, carId) {
                                document.getElementById("selected-car-name").value = carName;
                                document.getElementById("selected-car-id").value = carId;
                            }
                        </script>

                    <script>
                        function attachTooltipListeners(priceElement, car) {
                            const tooltip = document.createElement('div');
                            tooltip.className = 'tooltip-content hidden absolute bg-white border border-gray-300 shadow-md p-2 text-xs rounded z-50';
                            tooltip.style.display = 'none';
                            document.body.appendChild(tooltip);

                            priceElement.addEventListener("mouseover", function(e) {
                                const pickupDate = document.getElementById("pickup").value;
                                const returnDate = document.getElementById("return").value;
                                const pricePerDayAttr = priceElement.getAttribute('data-price-per-day');
                                const pricePerDay = pricePerDayAttr ? parseFloat(pricePerDayAttr) : 0;
                            
                                if (pickupDate && returnDate) {
                                    const totalDays = moment(returnDate).diff(moment(pickupDate), 'days');
                                    const totalPrice = (totalDays * pricePerDay).toFixed(2);
                                    tooltip.innerHTML = car.tooltip;
                                    
                                    // Save the tooltip content in sessionStorage
                                    sessionStorage.setItem('carTooltip', car.tooltip);
                                } else {
                                    tooltip.innerHTML = `<strong>Please select pickup and return dates.</strong>`;
                                }
                            
                                tooltip.style.left = e.pageX + 10 + 'px';
                                tooltip.style.top = e.pageY + 10 + 'px';
                                tooltip.style.display = 'block';
                            });
                            
                            priceElement.addEventListener("mousemove", (e) => {
                                tooltip.style.left = e.pageX + 10 + 'px';
                                tooltip.style.top = e.pageY + 10 + 'px';
                            });
                            
                            priceElement.addEventListener("mouseout", () => {
                                tooltip.style.display = 'none';
                            });
                        }

                        document.querySelectorAll('.book-now-btn').forEach(button => {
                            button.addEventListener('click', function () {
                                let label = this.closest('label');
                                let radioInput = label.querySelector('input[type="radio"]');
                                let carName = this.dataset.carName;
                                let carId = this.dataset.carId;

                                let brochureRate = parseFloat(label.querySelector('.brochure-price').textContent.replace('€', '').trim());
                                let payOnline = parseFloat(label.querySelector('.pay-online-price').textContent.replace('€', '').trim());
                                let payOnArrival = parseFloat(label.querySelector('.pay-on-arrival-price').textContent.replace('€', '').trim());

                                let ccDiscount = brochureRate - payOnline; 
                                let cashDiscount = brochureRate - payOnArrival;

                                document.getElementById('selected-car-name').value = carName;
                                document.getElementById('selected-car-id').value = carId;

                                document.getElementById('cc_discount').value = ccDiscount.toFixed(2);
                                document.getElementById('cash_discount').value = cashDiscount.toFixed(2);

                                radioInput.checked = true;

                                updateBookingSummary();

                                // Get tooltip HTML content
                                const tooltipElement = document.querySelector(`#car-tooltip-${carId}`);
                                let carTooltip = '';
                                if (tooltipElement) {
                                    carTooltip = tooltipElement.innerHTML.trim();
                                    console.log(`Found tooltip content for car ID: ${carId}`);
                                    // console.log(carTooltip);
                                } else {
                                    console.warn(`Tooltip for car ID ${carId} not found.`);
                                }

                                // Get car object from windows.carWithPrices
                                const carObject = window.carWithPrices.find(car => car.id == carId);

                                // Send to backend
                                fetch("{{ route('booking.step2.store') }}", {
                                    method: "POST",
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                                    },
                                    body: JSON.stringify({
                                        selected_car_id: carId,
                                        selected_car_name: carName,
                                        brochure_rate: brochureRate,
                                        pay_online: payOnline,
                                        pay_on_arrival: payOnArrival,
                                        cc_discount: ccDiscount.toFixed(2),
                                        cash_discount: cashDiscount.toFixed(2),
                                        car_tooltip: carTooltip,
                                        carObject:carObject
                                    })
                                })
                                .then(response => response.json())
                                .then(res => {
                                    // console.log("Response from backend:", res);
                                    if (res.success) {
                                        document.getElementById('payment-amount-delivery').textContent = `€${brochureRate}`;
                                        document.getElementById('payment-amount-card').textContent = `€${brochureRate}`;

                                        document.getElementById('step-2').classList.add('hidden');
                                        document.getElementById('step-3').classList.remove('hidden');
                                        updateStepButton(3);
                                    } else {
                                        alert(res.message || 'Error saving car data.');
                                    }
                                })
                                .catch(error => console.error('Error during fetch:', error));
                            });
                        });
                        </script>
                                            

                        <!-- Styles -->
                        <style>
                            .book-now-btn,
                            .continue_button {
                                background: #0038AE;
                                border: 2px solid transparent;
                                background-clip: padding-box, border-box;
                                background-origin: border-box;
                                transition: all .3s ease-in-out;
                                border-radius: 100px;
                            }

                            .book-now-btn:hover,
                            .continue_button:hover {
                                background-image: linear-gradient(90deg, #36D2B6, #0038AE);
                            }
                        </style>

                        <!-- Step 3 Information -->
                        <div id="step-3" class="hidden">
                            <h2 id="step3-title" class="text-2xl font-semibold mb-4">{{ __('messages.booking_tabs.your_details') }}</h2>
                            <p id="step3-desc1" class="text-gray-600 mb-2">{{ __('messages.your_details.complete_details') }}</p>
                            <p id="step3-desc2" class="text-gray-600 mb-4">
                                {{ __('messages.your_details.field_required_prefix') }} <span class="text-red-500">(*)</span> {{ __('messages.your_details.field_required_suffix') }}
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="step3-form-fields">
                                <!-- Name -->
                             <div class="flex flex-col" id="field-name">
                                <label class="font-medium">*{{ __('messages.your_details.first_name') }}</label>
                                <input type="text" name="name" required oninvalid="this.setCustomValidity('{{ __('messages.this_field_required') }}')"
                                    oninput="this.setCustomValidity('')" class="border rounded-md p-2 w-full" id="input-name" />
                            </div>

                                <!-- Last Name -->
                                <div class="flex flex-col" id="field-lastname">
                                    <label class="font-medium">* {{ __('messages.your_details.last_name') }}</label>
                                    <input type="text" name="last_name" required class="border rounded-md p-2 w-full"
                                        id="input-lastname" />
                                </div>

                                <!-- Address -->
                                <div class="flex flex-col col-span-2" id="field-address">
                                    <label class="font-medium">* {{ __('messages.your_details.address') }}</label>
                                    <input type="text" name="address" required class="border rounded-md p-2 w-full"
                                        id="input-address" />
                                </div>

                                <!-- Zip -->
                                <div class="flex flex-col" id="field-zip">
                                    <label class="font-medium">* {{ __('messages.your_details.zip') }}</label>
                                    <input type="text" name="zip" required class="border rounded-md p-2 w-full"
                                        id="input-zip" />
                                </div>

                                <!-- City -->
                                <div class="flex flex-col" id="field-city">
                                    <label class="font-medium">* {{ __('messages.your_details.city') }}</label>
                                    <input type="text" name="city" required class="border rounded-md p-2 w-full"
                                        id="input-city" />
                                </div>

                                <!-- State/Country -->
                                <div class="flex flex-col" id="field-state-country">
                                    <label class="font-medium">* {{ __('messages.your_details.state_country') }}</label>
                                    <input type="text" name="state_country" required
                                        class="border rounded-md p-2 w-full" id="input-state-country" />
                                </div>

                                <!-- Phone Number -->
                                <div class="flex flex-col" id="field-phone">
                                    <label class="font-medium">* {{ __('messages.your_details.phone') }}</label>
                                    <input type="text" name="phone_number" required
                                        class="border rounded-md p-2 w-full" id="input-phone" />
                                </div>

                                <!-- Mobile -->
                                <div class="flex flex-col" id="field-mobile">
                                    <label class="font-medium">{{ __('messages.your_details.mobile') }}</label>
                                    <input type="text" name="mobile" class="border rounded-md p-2 w-full"
                                        id="input-mobile" />
                                </div>

                                <!-- Email -->
                                <div class="flex flex-col" id="field-email">
                                    <label class="font-medium">* {{ __('messages.your_details.email') }}</label>
                                    <input type="email" name="email" required class="border rounded-md p-2 w-full"
                                        id="input-email" />
                                </div>

                                <!-- Fax -->
                                <div class="flex flex-col" id="field-fax">
                                    <label class="font-medium">{{ __('messages.your_details.fax') }}</label>
                                    <input type="text" name="fax" class="border rounded-md p-2 w-full"
                                        id="input-fax" />
                                </div>
                            </div>

                            <!-- ✈️ Flight fields -->
                            <div id="flight-fields" class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <!-- Flight Number -->
                                <div class="flex flex-col hidden" id="flight-number">
                                    <label class="font-medium">* {{ __('messages.your_details.flight_number') }}</label>
                                    <input type="text" name="flight_number" class="border rounded-md p-2 w-full" />
                                </div>

                                <!-- Accommodation Start -->
                                <div class="flex flex-col hidden" id="accommodation-start">
                                    <label class="font-medium">{{ __('messages.your_details.accommodation_start') }}</label>
                                    <input type="text" name="accommodation_start"
                                        class="border rounded-md p-2 w-full" />
                                </div>

                                <!-- Return Flight Number -->
                                <div class="flex flex-col hidden" id="return-flight">
                                    <label class="font-medium">* {{ __('messages.your_details.return_flight_number') }}</label>
                                    <input type="text" name="return_flight_number_info"
                                        class="border rounded-md p-2 w-full" />
                                </div>

                                <!-- Accommodation Stop -->
                                <div class="flex flex-col hidden" id="accommodation-stop">
                                    <label class="font-medium">{{ __('messages.your_details.accommodation_stop') }}</label>
                                    <input type="text" name="accommodation_stop"
                                        class="border rounded-md p-2 w-full" />
                                </div>

                            </div>

                            <!-- Remarks -->
                            <div class="flex flex-col col-span-2 mt-4" id="field-remarks">
                                <label class="font-medium">{{ __('messages.your_details.remarks') }}</label>
                                <textarea name="remarks" class="border rounded-md p-2 w-full h-24" id="textarea-remarks"></textarea>
                            </div>

                            <!-- Terms & Conditions -->
                            <div class="col-span-2 flex items-center gap-2 mt-4" id="field-terms">
                                <input type="checkbox" name="terms" required class="w-4 h-4" id="checkbox-terms">
                                <label class="text-sm">{{ __('messages.your_details.consent') }} <a href="{{ route('termandconditions') }}"
                                        class="text-blue-500 underline">{{ __('messages.Terms & Conditions') }}</a></label>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="mt-6 flex justify-end" id="step3-buttons">
                                
                                <button type="button" id="next-step-3"
                                    class="bg-primary-500 text-white py-2 px-4 rounded-md continue_button">{{ __('messages.booking_deatils.continue') }}</button>
                            </div>
                        </div>

                        <script>
                            function toggleStep3Fields() {
                                const pickupSelect = document.getElementById('pickup_location');
                                const returnSelect = document.getElementById('return_location');
                        
                                const pickup = pickupSelect?.selectedOptions[0]?.dataset.type.toLowerCase() || '';
                                const drop = returnSelect?.selectedOptions[0]?.dataset.type.toLowerCase() || '';
                        
                                const flightNumber = document.getElementById('flight-number');
                                const returnFlight = document.getElementById('return-flight');
                                const accommodationStart = document.getElementById('accommodation-start');
                                const accommodationStop = document.getElementById('accommodation-stop');
                        
                                // Pickup logic
                                if (pickup.includes('airport')) {
                                    flightNumber.classList.remove('hidden');
                                    accommodationStart.classList.add('hidden');
                                } else {
                                    flightNumber.classList.add('hidden');
                                    accommodationStart.classList.remove('hidden');
                                }
                        
                                // Return logic
                                if (drop.includes('airport')) {
                                    returnFlight.classList.remove('hidden');
                                    accommodationStop.classList.add('hidden');
                                } else {
                                    returnFlight.classList.add('hidden');
                                    accommodationStop.classList.remove('hidden');
                                }
                            }
                        
                            document.getElementById('pickup_location')?.addEventListener('change', toggleStep3Fields);
                            document.getElementById('return_location')?.addEventListener('change', toggleStep3Fields);
                        
                            document.getElementById('next-step-3')?.addEventListener('click', toggleStep3Fields);
                            window.addEventListener('load', toggleStep3Fields);
                        </script>
                        
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                let currentStep = 2;
                                const step2 = document.getElementById('step-2');
                                const step3 = document.getElementById('step-3');
                                const step4 = document.getElementById('step-4');
                                const extrasSection = document.getElementById('additional-charges');
                                const summaryElement = document.getElementById('booking-summary-extras');
                                let rentalDays = 0;
                        
                                // Function to calculate rental days
                                function calculateRentalDays() {
                                    const pickupDate = document.querySelector('input[name="pickup_date"]')?.value;
                                    const returnDate = document.querySelector('input[name="return_date"]')?.value;
                        
                                    if (pickupDate && returnDate) {
                                        const start = new Date(pickupDate);
                                        const end = new Date(returnDate);
                                        const diffTime = end - start;
                                        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                                        rentalDays = diffDays > 0 ? diffDays : 0;
                                    } else {
                                        rentalDays = 0;
                                    }
                                }
                        
                                // Function to update extras and calculate costs
                                function updateExtras() {
                                    const checkedExtras = document.querySelectorAll('input[name="extras"]:checked');
                                    let extrasList = '';
                                    let extrasTotal = 0;
                                    let extrasData = [];

                                    checkedExtras.forEach(extra => {
                                        const label = document.querySelector(`label[for="${extra.id}"]`);
                                        if (!label) return;

                                        const text = label.textContent.trim();
                                        const match = text.match(/€ ([\d\.]+)/);
                                        const extraCost = match ? parseFloat(match[1]) : 0;
                                        const isPerDay = text.includes('/day');

                                        if (isPerDay) {
                                            const total = extraCost * rentalDays;
                                            extrasList += `<p>${text.split(':')[0]} (€ ${extraCost.toFixed(2)} x ${rentalDays} = € ${total.toFixed(2)})</p>`;
                                            extrasTotal += total;
                                            extrasData.push({ 
                                                id: extra.value, 
                                                total: total, 
                                                price: extraCost, 
                                                charge_daily: true 
                                            });
                                        } else {
                                            extrasList += `<p>${text.split(':')[0]} (€ ${extraCost.toFixed(2)})</p>`;
                                            extrasTotal += extraCost;
                                            extrasData.push({ 
                                                id: extra.value, 
                                                total: extraCost, 
                                                price: extraCost, 
                                                charge_daily: false 
                                            });
                                        }
                                    });

                                    summaryElement.innerHTML = checkedExtras.length
                                        ? `<h3 class="font-bold text-lg mb-2 mt-4">{{ __('messages.extras') }}</h3>${extrasList}<p><strong>{{ __('messages.extra_sub_total') }}:</strong> € ${extrasTotal.toFixed(2)}</p>`
                                        : '';

                                    return extrasData;
                                }
                        
                                // Step navigation functions
                                function goToStep3(carName) {
                                    if (currentStep === 2) {
                                        calculateRentalDays();
                                        step2.classList.add('hidden');
                                        step3.classList.remove('hidden');
                                        extrasSection.classList.remove('hidden');
                                        currentStep = 3;
                        
                                        updateExtras(); // Run with new days
                                    }
                                }
                        
                                function goToStep4() {
                                    if (currentStep === 3) {
                                        step3.classList.add('hidden');
                                        step4.classList.remove('hidden');
                                        extrasSection.classList.add('hidden');
                                        currentStep = 4;
                                    }
                                }
                        
                                function goToPrevStep() {
                                    if (currentStep === 3) {
                                        step3.classList.add('hidden');
                                        step2.classList.remove('hidden');
                                        extrasSection.classList.add('hidden');
                                        summaryElement.innerHTML = '';
                                        currentStep = 2;
                                    } else if (currentStep === 4) {
                                        step4.classList.add('hidden');
                                        step3.classList.remove('hidden');
                                        extrasSection.classList.remove('hidden');
                                        currentStep = 3;
                        
                                        calculateRentalDays();
                                        updateExtras();
                                    }
                                }
                        
                                document.querySelectorAll('.book-now-btn').forEach(button => {
                                    button.addEventListener('click', function () {
                                        const carName = button.getAttribute('data-car-name');
                                        goToStep3(carName);
                                    });
                                });
                        
                                // Handling Next Step 3 Button (form submission and sending data)
                                document.getElementById('next-step-3')?.addEventListener('click', function (event) {
                                    event.preventDefault(); // Prevent the default behavior (form submission)

                                    if (!validateStep3()) {
                                        // showValidationModal(); 
                                        return;
                                    }

                                    const formData = new FormData();

                                    // Collect Step 3 fields (all form inputs)
                                    document.querySelectorAll('#step-3 input, #step-3 textarea').forEach(input => {
                                        if ((input.type === 'checkbox' || input.type === 'radio') && !input.checked) return; // Skip unchecked checkboxes/radios
                                        formData.append(input.name, input.value);
                                    });

                                    // Collect Extras data (from checked extras checkboxes)
                                    const extrasData = updateExtras(); // Get extras with total cost
                                    formData.append('extras_data', JSON.stringify(extrasData)); // Add extras data (ID + Subtotal)

                                    // Send to server
                                    fetch('{{ route('booking.storeStep3') }}', {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                        },
                                        body: formData
                                    })
                                    .then(async res => {
                                        if (!res.ok) {
                                            throw new Error(`Network response was not ok, status: ${res.status}`);
                                        }

                                        const contentType = res.headers.get('content-type');
                                        if (contentType && contentType.includes('application/json')) {
                                            const data = await res.json();
                                            if (data.success) {
                                                console.log('✅ Saved step 3');
                                                goToStep4(); // Proceed only on success
                                            } else {
                                                console.error('Server responded but success = false:', data);
                                                alert('Failed to save data. Please try again.');
                                            }
                                        } else {
                                            console.error('Invalid content-type:', contentType);
                                            alert('Unexpected response format.');
                                        }
                                    })
                                    .catch(error => {
                                        console.error('Error occurred:', error);
                                        alert('An error occurred while saving your data.');
                                    });
                                });

                                // Handle navigating to the previous step (Step 4 -> Step 3)
                                document.getElementById('prev-step-4').addEventListener('click', function () {
                                    document.getElementById('step-4').classList.add('hidden');
                                    document.getElementById('step-3').classList.remove('hidden');
                                    updateStepButton(3); // Update step button to Step 3

                                    resetStep3Fields();
                                });

                                // Reset fields or error styling when going back to Step 3
                                function resetStep3Fields() {
                                    const requiredFields = document.querySelectorAll('#step-3 input[required], #step-3 textarea[required]');

                                    requiredFields.forEach(field => {
                                        field.classList.remove('border-red-500'); // Remove error styling
                                        const errorMessage = field.parentNode.querySelector('span.text-red-500');
                                        if (errorMessage) {
                                            errorMessage.remove(); // Remove any previous error messages
                                        }
                                    });
                                }

                                // Validation function for Step 3
                                function validateStep3() {
                                    let isValid = true;

                                    const requiredFields = document.querySelectorAll('#step-3 input[required], #step-3 textarea[required]');

                                    requiredFields.forEach(field => {
                                        // Check if the field is empty or if a checkbox/radio is not checked
                                        if (!field.value.trim() && (field.type !== 'checkbox' || !field.checked)) {
                                            isValid = false;
                                            field.classList.add('border-red-500'); // Highlight invalid fields
                                            let errorMessage = field.parentNode.querySelector('span.text-red-500');
                                            if (!errorMessage) {
                                                // Add error message if it doesn't already exist
                                                errorMessage = document.createElement('span');
                                                errorMessage.textContent = '{{ __('messages.your_details.field_required') }}';
                                                errorMessage.classList.add('text-red-500', 'text-sm');
                                                field.parentNode.appendChild(errorMessage);
                                            }
                                        } else {
                                            field.classList.remove('border-red-500'); // Remove error styling
                                            const errorMessage = field.parentNode.querySelector('span.text-red-500');
                                            if (errorMessage) {
                                                errorMessage.remove(); // Remove any previous error messages
                                            }
                                        }
                                    });

                                    return isValid; // Return the validation status
                                }

                                // Ensure goToStep4 properly handles the transition
                                function goToStep4() {
                                    const extrasSection = document.getElementById('additional-charges');
                                    const step3 = document.getElementById('step-3');
                                    const step4 = document.getElementById('step-4');

                                    step3.classList.add('hidden');
                                    step4.classList.remove('hidden');

                                    if (extrasSection) {
                                        extrasSection.classList.add('hidden');
                                    }

                                    currentStep = 4;
                                    updateStepButton(4);
                                }

                                // Update the step button based on the current step
                                // function updateStepButton(stepNumber) {
                                //     const stepButtons = document.querySelectorAll('.step-button'); // Assuming these are your step buttons
                                //     stepButtons.forEach(button => {
                                //         if (parseInt(button.dataset.step) === stepNumber) {
                                //             button.classList.add('active'); // Activate the current step button
                                //         } else {
                                //             button.classList.remove('active'); // Deactivate other step buttons
                                //         }
                                //     });
                                // }
                        
                                // Listening for any changes in extras checkboxes
                                document.addEventListener('change', function (e) {
                                    if (e.target && e.target.matches('input[name="extras"]')) {
                                        updateExtras();
                                    }
                                });
                        
                                // Optional: Initial load if returning to Step 3 (e.g., from previous step)
                                if (!extrasSection.classList.contains('hidden')) {
                                    calculateRentalDays();
                                    updateExtras();
                                }
                            });
                        </script>
                        

                        <div id="step-4" class="hidden">
                            <p class="text-lg font-semibold mb-3 -mt-10">{{ __('messages.payment_heading') }}</p>

                            <!-- Pay on Delivery Section -->
                             <div class="flex flex-col gap-6">
                                <!-- Pay On Delivery -->
                                <script src="//unpkg.com/alpinejs" defer></script>

                                @php
                                    $brochureRate = session('booking.brochure_rate') ?? 0.00;
                                @endphp

                                <div x-data="{ selectedPayment: '' }">

                                    <!-- Pay On Delivery Section -->
                                    <div class="flex flex-col sm:flex-row sm:items-center border rounded-lg p-4 bg-gray-100 gap-4 sm:gap-2" @click="selectedPayment = 'cod'" :class="selectedPayment === 'cod' ? 'bg-primary-200' : ''">
                                        <img src="{{asset('/images/cod.jpg') }}" alt="Pay On Delivery" class="w-32 sm:w-auto h-20 mx-auto sm:mx-0">
                                        <div class="flex-1">
                                            <p class="font-semibold text-lg">{{ __('messages.pay_on_delivery') }}</p>
                                            <p class="text-sm text-gray-600">{{ __('messages.pay_on_delivery_description') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <button type="button" id="pay-on-delivery"
                                                class="bg-primary-500 hover:bg-primary-600 text-white font-bold py-2 px-4 rounded">
                                                {{ __('messages.pay_on_delivery') }}
                                            </button>
                                            <p class="mt-2 text-sm text-gray-800">
                                                {{ __('messages.payment_amount') }}:<br>
                                                <strong id="payment-amount-delivery">
                                                    €{{ number_format($brochureRate, 2) }}
                                                </strong>
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Pay With Card Section -->
                                    <div class="flex flex-col sm:flex-row sm:items-center border rounded-lg p-4 bg-gray-100 gap-4 sm:gap-2 mt-4" @click="selectedPayment = 'card'" :class="selectedPayment === 'card' ? 'bg-primary-200' : ''">
                                        <img src="{{asset('/images/Credit-cards.jpg') }}" alt="Pay With Card" class="w-32 sm:w-auto h-20 mx-auto sm:mx-0">
                                        <div class="flex-1">
                                            <p class="font-semibold text-lg">{{ __('messages.pay_with_card') }}</p>
                                            <p class="text-sm text-gray-600">{{ __('messages.pay_with_card_description') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <button type="button" id="pay-with-card"
                                                class="bg-primary-500 hover:bg-primary-600 text-white font-bold py-2 px-4 rounded">
                                               {{ __('messages.pay_with_card') }}
                                            </button>
                                            <p class="mt-2 text-sm text-gray-800">
                                                {{ __('messages.payment_amount') }}:<br>
                                                <strong id="payment-amount-card">
                                                    €{{ number_format($brochureRate, 2) }}
                                                </strong>
                                            </p>
                                        </div>
                                    </div>

                                </div>
                                
                              <!-- Enhanced Stripe Section -->
                                <div id="stripe-section" class="hidden mt-6 w-full mx-auto px-6 py-8 bg-gradient-to-br from-white via-gray-50 to-gray-100 shadow-2xl rounded-3xl border border-gray-200 transition-all duration-300 ease-in-out">

                                    <!-- Header with Badge & Branding -->
                                    <div class="flex items-center justify-between mb-6">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center text-xs font-semibold px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 shadow-sm">
                                        <svg class="w-6 h-6 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Secured by Stripe
                                        </span>
                                        <img src="https://img.icons8.com/color/48/stripe.png" alt="Stripe" class="h-12 ml-1 drop-shadow-sm" />
                                    </div>
                                    <div class="text-xs text-gray-500 font-medium tracking-wide">
                                        🔒 SSL Encrypted
                                    </div>
                                    </div>
                                
                                    <!-- Card Element -->
                                    <div class="bg-white border border-indigo-100 rounded-xl px-5 py-5 focus-within:ring-2 focus-within:ring-indigo-400 shadow-inner transition-all duration-300">
                                    <label for="card-element" class="text-sm font-semibold text-gray-700 block mb-3 tracking-wide">
                                        Enter Card Details
                                    </label>
                                
                                    <!-- Animated Card Logos -->
                                    <div class="flex items-center gap-4 mb-4 animate-fade-in">
                                        <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" class="h-8 card-logo" />
                                        <img src="https://img.icons8.com/color/48/mastercard.png" alt="Mastercard" class="h-8 card-logo" />
                                        <img src="https://img.icons8.com/color/48/amex.png" alt="Amex" class="h-8 card-logo" />
                                        <img src="https://img.icons8.com/color/48/discover.png" alt="Discover" class="h-8 card-logo" />
                                    </div>
                                
                                    <div id="card-element" class="StripeElement transition duration-300 ease-in-out"></div>
                                    <div id="card-errors" class="text-xs text-red-600 mt-2"></div>
                                    </div>
                                
                                    <!-- Divider -->
                                    <div class="my-6 border-t border-dashed border-gray-300"></div>
                                
                                    <!-- Trust Info -->
                                    <div class="flex items-start gap-3 text-sm text-gray-600 leading-relaxed">
                                    <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 11c0 1.105-.895 2-2 2s-2-.895-2-2 .895-2 2-2 2 .895 2 2zm0 0v1a2 2 0 002 2h3a2 2 0 002-2v-1m-7 0H5a2 2 0 00-2 2v1m4 0v1a2 2 0 002 2h1a2 2 0 002-2v-1" />
                                    </svg>
                                    <p>
                                        Your payment is protected with bank-grade encryption. We do not store any credit card information on our servers.
                                    </p>
                                    </div>
                                </div>
                                
                                <!-- Styles -->
                                <style>
                                    #card-element.StripeElement {
                                    background-color: #ffffff;
                                    padding: 14px 16px;
                                    border-radius: 10px;
                                    border: 1px solid #d1d5db;
                                    transition: box-shadow 0.3s ease;
                                    }
                                
                                    #card-element.StripeElement--focus {
                                    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.4);
                                    }
                                
                                    .card-logo {
                                    transition: transform 0.3s ease, opacity 0.3s ease;
                                    opacity: 0.85;
                                    }
                                
                                    .card-logo:hover {
                                    transform: scale(1.1);
                                    opacity: 1;
                                    }
                                
                                    @keyframes fadeInUp {
                                    from {
                                        opacity: 0;
                                        transform: translateY(10px);
                                    }
                                
                                    to {
                                        opacity: 1;
                                        transform: translateY(0);
                                    }
                                    }
                                    .animate-fade-in {
                                    animation: fadeInUp 0.5s ease-out forwards;
                                    }
                                </style>
                            </div>

                            <!-- Cost Analysis Section (Hidden by default, shown when user selects Pay On Delivery) -->
                            <div id="cost-analysis" class="mt-8 hidden border-t pt-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">{{ __('messages.cost_analysis') }}</h3>

                                <div class="space-y-3 text-gray-700">
                                    <div class="flex justify-between">
                                        <span class="font-medium">{{ __('messages.booking_tabs.payment_method') }}:</span>
                                        <span>{{ __('messages.pay_on_delivery') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-medium">{{ __('messages.vehicle_price') }}:</span>
                                        <span id="vehicle-price">€ 72</span>
                                    </div>
                                    <div class="flex justify-between text-green-600">
                                        <span class="font-medium" id="arrival-discount-label">{{ __('messages.arival_discount') }}:</span>
                                        <span id="arrival-discount">-€ 7</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-medium">{{ __('messages.subtotal_vehicle') }}:</span>
                                        <span id="subtotal">€ 65</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-medium">{{ __('messages.extras') }}:</span>
                                        <span id="extras-cost">€ 6</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-medium">{{ __('messages.location_cost') }}:</span>
                                        <span id="location-cost">€ 0</span>
                                    </div>
                                    <div class="flex justify-between font-semibold text-gray-900 border-t pt-3">
                                        <span>{{ __('messages.total_cost') }}:</span>
                                        <span id="total-cost">€ 71</span>
                                    </div>
                                    <div class="flex justify-between text-green-600">
                                        <span class="font-medium">{{ __('messages.member_discount') }}:</span>
                                        <span id="member-discount">-€ 4</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="font-medium">{{ __('messages.deposit') }}:</span>
                                        <span id="deposit-cost">€ 0</span>
                                    </div>
                                    <div class="flex justify-between font-semibold text-gray-900">
                                        <span>{{ __('messages.balance') }}:</span>
                                        <span id="balance-pay">€ 67</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="flex justify-between mt-10">
                                <button type="button" id="prev-step-4" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded shadow-sm transition">
                                    {{ __('messages.back') }}
                                </button>
                            </div>
                            
                            <div id="customModal"
                                class="fixed inset-0 bg-gray-300 bg-opacity-50 flex items-center justify-center z-50 hidden">
                                <div
                                    class="bg-white rounded-3xl shadow-lg max-w-sm w-full p-8 transform transition-all scale-95 animate-bounceIn">
                                    <!-- Icon -->
                                    <div class="flex justify-center mb-4">
                                        <div id="modalIcon" class="alert_bg p-4 rounded-full">
                                            <svg class="w-12 h-12 text-red-500 animate-ping" fill="none"
                                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.054 0 1.635-1.14 1.065-2L13.065 4c-.527-.857-1.603-.857-2.13 0L3.017 17c-.57.86.011 2 1.065 2z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <!-- Title & Message -->
                                    <div class="mb-6 text-center">
                                        <h2 id="customModalTitle" class="text-2xl font-semibold text-red-600">Required
                                            Fields Missing</h2>
                                        <p id="customModalMessage" class="text-gray-700 mt-2 text-lg">
                                            Please fill in all required fields before continuing.
                                        </p>
                                    </div>
                                    <!-- Close Button -->
                                    <button type="button" onclick="closeCustomModal()"
                                        class="w-full mt-4 bg-red-500 hover:bg-red-600 text-white py-3 px-6 rounded-full transition-transform transform hover:scale-105 shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        OK, Got it
                                    </button>

                                </div>
                            </div>

                            <!-- Styles -->
                            <style>
                                @keyframes bounceIn {
                                    0% {
                                        opacity: 0;
                                        transform: scale(0.8);
                                    }

                                    40% {
                                        opacity: 1;
                                        transform: scale(1.2);
                                    }

                                    60% {
                                        transform: scale(0.95);
                                    }

                                    80% {
                                        transform: scale(1.05);
                                    }

                                    100% {
                                        transform: scale(1);
                                    }
                                }

                                .animate-bounceIn {
                                    animation: bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.27, 1.55);
                                }

                                .alert_bg {
                                    background-color: rgba(255, 0, 0, 0.1);
                                    display: inline-flex;
                                    align-items: center;
                                    justify-content: center;
                                    border-radius: 9999px;
                                }

                                .success_bg{
                                    background-color: rgba(0, 255, 0, 0.1);
                                    display: inline-flex;
                                    align-items: center;
                                    justify-content: center;
                                    border-radius: 9999px;
                                }

                                .animate-ping {
                                    animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite;
                                }

                                @keyframes ping {
                                    75% {
                                        transform: scale(1.2);
                                        opacity: 0;
                                    }
                                }
                            </style>

                            <!-- JavaScript -->
                            <script>
                              function showCustomModal(message, type = 'error') {
                                const titleEl = document.getElementById('customModalTitle');
                                const messageEl = document.getElementById('customModalMessage');
                                const iconEl = document.getElementById('modalIcon');
                                const modalBox = document.querySelector('#customModal > div');
                                const closeButton = document.querySelector('#customModal button');

                                messageEl.innerText = message;

                                if (type === 'success') {
                                    titleEl.innerText = 'Success';
                                    titleEl.className = 'text-xl font-bold text-green-600';
                                    iconEl.className = 'success_bg bg-green-200 p-4 rounded-full'; // ✅ success bg
                                    iconEl.innerHTML = `
                                        <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>`;

                                    closeButton.classList.remove('bg-red-500', 'hover:bg-red-600');
                                    closeButton.classList.add('bg-green-500', 'hover:bg-green-600');
                                } else {
                                    titleEl.innerText = 'Alert';
                                    titleEl.className = 'text-xl font-bold text-red-600';
                                    iconEl.className = 'alert_bg bg-red-100 p-4 rounded-full'; // ✅ error bg
                                    iconEl.innerHTML = `
                                        <svg class="w-12 h-12 text-red-500 animate-ping" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.054 0 1.635-1.14 1.065-2L13.065 4c-.527-.857-1.603-.857-2.13 0L3.017 17c-.57.86.011 2 1.065 2z" />
                                        </svg>`;

                                    closeButton.classList.remove('bg-green-500', 'hover:bg-green-600');
                                    closeButton.classList.add('bg-red-500', 'hover:bg-red-600');
                                }

                                document.getElementById('customModal').classList.remove('hidden');

                                modalBox.classList.remove('animate-bounceIn');
                                void modalBox.offsetWidth;
                                modalBox.classList.add('animate-bounceIn');
                            }


                                function closeCustomModal() {
                                    document.getElementById('customModal').classList.add('hidden');
                                }
                            </script>

                            <script src="https://js.stripe.com/v3/"></script>
                            <script>
                                document.addEventListener('DOMContentLoaded', async function () {
                                    const stripe = Stripe("{{ config('services.stripe.key') }}");
                                    const elements = stripe.elements();
                                    const card = elements.create('card');
                                    card.mount('#card-element');
                            
                                    const payOnDeliveryBtn = document.getElementById('pay-on-delivery');
                                    const payWithCardBtn = document.getElementById('pay-with-card');
                                    const confirmBookingBtn = document.getElementById('confirm-booking');
                                    const costAnalysisSection = document.getElementById('cost-analysis');
                                    const stripeSection = document.getElementById('stripe-section');
                                    const backButton = document.getElementById('prev-step-4');
                            
                                    let clientSecret = null;
                                    let paymentMethod = null;
                            
                                    function updateCostUI({ brochureRate, discountAmount, discountLabel, subtotal, extrasCost, locationCost, pickupLocationCost, returnLocationCost, totalBeforeDiscount, memberDiscount, finalTotal, depositCost, balancePay }) {
                                        costAnalysisSection.classList.remove('hidden');
                                        document.getElementById('vehicle-price').innerText = `€ ${brochureRate.toFixed(2)}`;
                                        document.getElementById('arrival-discount-label').innerText = discountLabel;
                                        document.getElementById('arrival-discount').innerText = `-€ ${discountAmount.toFixed(2)}`;
                                        document.getElementById('subtotal').innerText = `€ ${subtotal.toFixed(2)}`;
                                        document.getElementById('extras-cost').innerText = `€ ${extrasCost.toFixed(2)}`;
                                        document.getElementById('location-cost').innerText = `€ ${locationCost.toFixed(2)}`;
                                        document.getElementById('total-cost').innerText = `€ ${totalBeforeDiscount.toFixed(2)}`;
                                        document.getElementById('member-discount').innerText = `-€ ${memberDiscount.toFixed(2)}`;
                                        document.getElementById('deposit-cost').innerText = `€ ${depositCost.toFixed(2)}`;
                                        document.getElementById('balance-pay').innerText = `€ ${balancePay.toFixed(2)}`;

                                        return fetch('/greekstone/booking/store-cost-analysis', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                            },
                                            body: JSON.stringify({
                                                brochure_rate: brochureRate,
                                                discount_amount: discountAmount,
                                                discount_label: discountLabel,
                                                subtotal,
                                                member_discount: memberDiscount,
                                                extras_cost: extrasCost,
                                                location_cost: locationCost,
                                                location_start_price: pickupLocationCost,
                                                location_stop_price: returnLocationCost,
                                                total_before_discount: totalBeforeDiscount,
                                                final_total: finalTotal,
                                                deposit_cost: depositCost,
                                                balance_pay: balancePay,
                                                payment_method: paymentMethod,
                                            })
                                        });
                                    }
                            
                                    async function handleCostAnalysis(method) {
                                        const response = await fetch('{{ route('booking.session.data') }}');
                                        const data = await response.json();

                                        const brochureRate = parseFloat(data.brochure_rate || 0);
                                        const discountCode = data.discount_code;
                                        const extrasCost = parseFloat(data.extras_total || 0);
                                        const pickupLocationCost = parseFloat(data.pickup_location_price || 0);
                                        const returnLocationCost = parseFloat(data.return_location_price || 0);
                                        const locationCost = pickupLocationCost + returnLocationCost;

                                        let discountLabel = '';
                                        let discountAmount = 0;

                                        if (method === 'pay_on_delivery') {
                                            discountLabel = '{{ __('messages.arival_discount') }}:';
                                            discountAmount = parseFloat(data.cash_discount || 0);
                                        } else if (method === 'stripe') {
                                            const payOnlinePrice = parseFloat(data.pay_online || 0);
                                            discountLabel = '{{ __('messages.pay_online_discount') }}:';
                                            discountAmount = brochureRate - payOnlinePrice;
                                        }

                                        const subtotal = brochureRate - discountAmount;
                                        const memberDiscountRate = window.discountPercentage ? parseFloat(window.discountPercentage) / 100 : 0;
                                        const totalBeforeDiscount = subtotal + extrasCost + locationCost;
                                        const memberDiscount = discountCode ? totalBeforeDiscount * memberDiscountRate : 0;
                                        
                                         // 👉 Apply rounding rule to final total:
                                        const finalTotalRaw = totalBeforeDiscount - memberDiscount;
                                        const finalTotal = (finalTotalRaw % 1) < 0.5
                                            ? Math.floor(finalTotalRaw)
                                            : Math.ceil(finalTotalRaw);

                                        // 👇 Adjust deposit for Stripe
                                        let depositCost = 0;
                                        if (method === 'stripe') {
                                            depositCost = finalTotal;
                                        }

                                        const balancePay = finalTotal - depositCost;

                                        await updateCostUI({
                                            brochureRate,
                                            discountAmount,
                                            discountLabel,
                                            subtotal,
                                            extrasCost,
                                            locationCost,
                                            pickupLocationCost,
                                            returnLocationCost,
                                            totalBeforeDiscount,
                                            memberDiscount,
                                            finalTotal,
                                            depositCost,
                                            balancePay,
                                        });
                                    }
                            
                                    payOnDeliveryBtn.addEventListener('click', async function () {
                                        paymentMethod = 'pay_on_delivery';
                                        stripeSection.classList.add('hidden');
                                        confirmBookingBtn.classList.remove('hidden');
                                        await handleCostAnalysis(paymentMethod);
                                    });
                            
                                    payWithCardBtn.addEventListener('click', async function () {
                                        paymentMethod = 'stripe';
                                        stripeSection.classList.remove('hidden');
                                        await handleCostAnalysis(paymentMethod);
                            
                                        confirmBookingBtn.disabled = true; // Spinner Start
                                        confirmBookingBtn.innerText = '{{ __('messages.initialize_payment') }}...';
                            
                                        const response = await fetch('/greekstone/create-payment-intent', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json',
                                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                            },
                                            body: JSON.stringify({})
                                        });
                            
                                        const result = await response.json();
                                        confirmBookingBtn.disabled = false; // Spinner End
                                        confirmBookingBtn.innerText = '{{ __('messages.confirm_booking') }}';
                            
                                        if (result.clientSecret) {
                                            clientSecret = result.clientSecret;
                                            confirmBookingBtn.classList.remove('hidden');
                                        } else {
                                            alert('Failed to initialize payment.');
                                        }
                                    });
                            
                                    confirmBookingBtn.addEventListener('click', async function (e) {
                                        e.preventDefault();
                                        if (!paymentMethod) {
                                            showCustomModal("Please choose a payment method.", "error");
                                            return;
                                        }
                            
                                        if (paymentMethod === 'pay_on_delivery') {
                                            document.getElementById('bookingForm').submit();
                                            return;
                                        }
                            
                                        if (paymentMethod === 'stripe' && clientSecret) {
                                            // ✅ Validate card completion
                                            if (!card._complete) {
                                               showCustomModal("Please fill in your card details correctly.", "error");
                                                return;
                                            }
                            
                                            confirmBookingBtn.disabled = true;
                                            confirmBookingBtn.innerHTML = `
                                                <i class="fas fa-spinner fa-spin"></i> {{ __('messages.processing_payment') }}...
                                            `; // Spinner start
                            
                                            const { paymentIntent, error } = await stripe.confirmCardPayment(clientSecret, {
                                                payment_method: {
                                                    card: card,
                                                }
                                            });
                            
                                            confirmBookingBtn.disabled = false;
                                            confirmBookingBtn.innerHTML = `
                                                <i class="fas fa-check-circle"></i> {{ __('messages.confirm_booking') }}
                                            `; // Spinner end
                            
                                            if (error) {
                                                showCustomModal(error.message || "Payment failed. Please try again.","error");
                                                return;
                                            }
                                            if (paymentIntent && paymentIntent.status === 'succeeded') {
                                                const res = await fetch('/greekstone/finalize-booking', {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type': 'application/json',
                                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                                    },
                                                    body: JSON.stringify({
                                                        paymentIntentId: paymentIntent.id,
                                                    })
                                                });
                            
                                                const result = await res.json();
                                                if (result.success) {
                                                    showCustomModal("Payment successful! Booking confirmed.", "success");
                                                    setTimeout(() => {
                                                        closeCustomModal();
                                                        window.location.href = '{{ route('booking.thankyou') }}';
                                                    }, 3000);
                                                } else {
                                                    showCustomModal("Booking confirmation failed!", "error");
                                                }
                                            } else {
                                                showCustomModal("Payment could not be completed.", "error");
                                            }
                                        }
                                    });
                            
                                    backButton.addEventListener('click', function () {
                                        costAnalysisSection.classList.add('hidden');
                                        stripeSection.classList.add('hidden');
                                    });
                                });
                            </script>

                            {{--Form Submit Button --}}
                            <div class="flex justify-end">
                                <button id="confirm-booking"
                                    class="bg-primary-500 px-4 py-2 rounded text-white mt-6 continue_button hidden">{{ __('messages.confirm_booking') }}</button>
                            </div>

                        </div>
                    </div>

                    <!-- Booking Selected Content -->
                    <div class="w-full sm:w-1/2 mx-auto mt-10">
                        <div class="bg-primary-500 text-white text-xl font-semibold p-4 rounded-t-lg">
                            {{ __('messages.your_booking') }}
                        </div>
                        <div class="bg-[#e5f1ff] p-6 rounded-b-lg text-gray-700">
                            <p class="font-medium" id="booking-message">{{ __('messages.select_your_booking') }}</p>
                           
                           <!-- Additional Charges (Extras Section) - initially hidden -->
                            <div id="additional-charges" class="hidden mb-4">
                                
                                <div id="selected-car-features-list"></div>
                                
                                <!--<h3 class="font-bold text-lg mb-2">Extras</h3>-->
                                <!--<ul class="list-none">-->
                                <!--    @foreach ($features as $feature)-->
                                <!--        <li class="flex items-center mb-2">-->
                                <!--            <input type="checkbox"-->
                                <!--                id="feature-{{ $feature->id }}"-->
                                <!--                name="extras"-->
                                <!--                value="{{ $feature->id }}"-->
                                <!--                class="mr-2">-->
                                <!--            <label for="feature-{{ $feature->id }}" class="text-sm">-->
                                <!--                {{ $feature->title_en }}:-->
                                <!--                € {{ number_format($feature->price, 2) }}{{ $feature->charge_per_day ? '/day' : '' }}-->
                                <!--            </label>-->
                                <!--        </li>-->
                                <!--    @endforeach-->
                                <!--</ul>-->
                            </div>

                            <div id="selected-booking-details" class="text-sm"></div>
                             <div id="booking-summary-extras" class="text-sm"></div>
                            <div id="discount-message"></div>

                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
    
    <script>
         function renderSidebarFeatures(features) {
            const container = document.getElementById('selected-car-features-list');
            if (!container) return;
            if (!features || features.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-sm">{{ __('messages.no_features')  }}</p>';
                return;
            }
            let html = '<h3 class="font-bold text-lg mb-2">{{ __('messages.extras') }}</h3><ul class="list-none">';
            features.forEach(f => {
                html += `<li class="flex items-center mb-2">
                    <input type="checkbox" id="feature-${f.id}" name="extras" value="${f.id}" class="mr-2">
                    <label for="feature-${f.id}" class="text-sm">
                        ${f.title}: € ${parseFloat(f.price).toFixed(2)}${f.charge_per_day ? '/day' : ''}
                    </label>
                </li>`;
            });
            html += '</ul>';
            container.innerHTML = html;
        }

        // On car select (book-now-btn or radio)
        document.addEventListener('DOMContentLoaded', function() {
            function handleCarSelect(label) {
                if (!label) return;
                const features = JSON.parse(label.getAttribute('data-car-features') || '[]');
                renderSidebarFeatures(features);
            }
            // Book now button
            document.querySelectorAll('.book-now-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const label = this.closest('label[data-car-features]');
                    handleCarSelect(label);
                });
            });
            // Radio input
            document.querySelectorAll('input[type="radio"][name="car_id"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const label = this.closest('label[data-car-features]');
                    handleCarSelect(label);
                });
            });
            // On initial load, show features for preselected car (if any)
            const checkedRadio = document.querySelector('input[type="radio"][name="car_id"]:checked');
            if (checkedRadio) {
                const label = checkedRadio.closest('label[data-car-features]');
                handleCarSelect(label);
            }
        });
    </script>


    <script>
        window.onload = function () {
            // Retrieve the values from localStorage
            const pickup = localStorage.getItem('pickup');
            const pickup_time = localStorage.getItem('pickup_time');
            const return_date = localStorage.getItem('return');
            const return_time = localStorage.getItem('return_time');
            const pickup_location = localStorage.getItem('pickup_location');
            const return_location = localStorage.getItem('return_location');
            const pickup_flight_number = localStorage.getItem('pickup_flight_number');
            const return_flight_number = localStorage.getItem('return_flight_number');
            const booking_discount_code = localStorage.getItem('BookingDiscountCode');
            const pickup_address = localStorage.getItem('pickup_address');
            const return_address = localStorage.getItem('return_address');

            const cameFromHomepage =
                pickup || pickup_time || return_date || return_time || pickup_location || return_location;

            // Set the values for the fields
            if (pickup) document.getElementById('pickup').value = pickup;
            if (pickup_time) document.getElementById('pickup_time').value = pickup_time;
            if (return_date) document.getElementById('return').value = return_date;
            if (return_time) document.getElementById('return_time').value = return_time;
            if (pickup_location) document.getElementById('pickup_location').value = pickup_location;
            if (return_location) document.getElementById('return_location').value = return_location;
            if (pickup_flight_number) document.getElementById('pickup_flight_number').value = pickup_flight_number;
            if (return_flight_number) document.getElementById('return_flight_number').value = return_flight_number;
            if (booking_discount_code) document.getElementById('BookingDiscountCode').value = booking_discount_code;

            setTimeout(() => {
            const flightInput = document.querySelector('[name="flight_number"]');
            const returnFlightInput = document.querySelector('[name="return_flight_number_info"]');
            const accommodationStart = document.querySelector('[name="accommodation_start"]');
            const accommodationStop = document.querySelector('[name="accommodation_stop"]');

            if (flightInput && pickup_flight_number) {
                flightInput.value = pickup_flight_number;
            }

            if (returnFlightInput && return_flight_number) {
                returnFlightInput.value = return_flight_number;
            }

            if (accommodationStart && pickup_address) {
                accommodationStart.value = pickup_address;
            }

            if (accommodationStop && return_address) {
                accommodationStop.value = return_address;
            }
        }, 100); // adjust delay if needed

            syncLocations();
            toggleFlightInputs();

            if (cameFromHomepage) {
                // Delay the automatic continue button click
                setTimeout(() => {
                    const continueBtn = document.getElementById('next-step');
                    if (continueBtn) {
                        continueBtn.click();
                    }
                }, 100); 
            }
            localStorage.clear();    
        };

        // Change active button color based on current step
        function updateStepButton(step) {

            const stepButtons = document.querySelectorAll('.step-btn');

            stepButtons.forEach(button => {
                button.classList.remove('bg-primary-500', 'text-white');
                button.classList.add('bg-gray-200');
            });

            const activeButton = document.getElementById(`step-${step}-btn`);
            activeButton.classList.remove('bg-gray-200');
            activeButton.classList.add('bg-primary-500', 'text-white');
        }

        // Step navigation logic
        document.getElementById('next-step').addEventListener('click', function () {
            const pickupDate = document.getElementById('pickup').value;
            const returnDate = document.getElementById('return').value;
            const pickupLoc = document.getElementById('pickup_location').value;

            let isDiscountValid = false;

            function checkDiscount(code) {
                fetch('/validate-discount?code=' + code)
                    .then(res => res.json())
                    .then(data => {
                        isDiscountValid = data.valid;
                        // Optionally show a checkmark or error
                    });
            }

            if (!pickupDate || !returnDate || !pickupLoc) {
                document.getElementById('error-message').textContent = 'Please fill out all required fields.';
                document.getElementById('error-message').classList.remove('hidden');
                return;
            }

            document.getElementById('error-message').classList.add('hidden');
            document.getElementById('step-1').classList.add('hidden');
            document.getElementById('step-2').classList.remove('hidden');
            updateStepButton(2);
        });


        document.getElementById('prev-step-4').addEventListener('click', function (event) {
            event.preventDefault(); // ✅ Prevent form submission
            document.getElementById('step-4').classList.add('hidden');
            document.getElementById('step-3').classList.remove('hidden');
            document.getElementById('additional-charges')?.classList.remove('hidden'); // ✅ Show it again

            updateStepButton(3);
            resetStep3Fields();
        });

        // Auto-fill pickup date with today's date when the page loads
        document.addEventListener('DOMContentLoaded', function () {
            const pickupInput = document.getElementById('pickup');
            const returnInput = document.getElementById('return');

            const today = new Date();
            
            const pickupDate = new Date();
            pickupDate.setDate(today.getDate() + 1);
            const pickupDateStr = pickupDate.toISOString().split('T')[0];

            pickupInput.value = pickupDateStr;
            pickupInput.setAttribute('min', pickupDateStr); 

            // Return date based on pickup + minimum rental period
            const minReturnDate = new Date(pickupDate);
            minReturnDate.setDate(minReturnDate.getDate() + cmsSetting.minimum_rental_period);
            const returnDateStr = minReturnDate.toISOString().split('T')[0];

            returnInput.value = returnDateStr;
            returnInput.setAttribute('min', returnDateStr);
        });

        // Update return date based on pickup change
        document.getElementById('pickup').addEventListener('change', function () {
            const pickupInput = document.getElementById('pickup');
            const returnInput = document.getElementById('return');
            const errorMessage = document.getElementById('error-message');

            const pickupDate = new Date(pickupInput.value);
            const minReturnDate = new Date(pickupDate);
            minReturnDate.setDate(pickupDate.getDate() + cmsSetting.minimum_rental_period);

            returnInput.disabled = false;
            returnInput.valueAsDate = minReturnDate;
            returnInput.min = minReturnDate.toISOString().split('T')[0];
            pickupInput.min = new Date().toISOString().split('T')[0];

            errorMessage.classList.add('hidden');
        });

        // Sync pickup and return locations if "same location" checkbox is checked
        function syncLocations() {
            const sameLocationCheckbox = document.getElementById('same_location');
            const pickupLocation = document.getElementById('pickup_location');
            const returnLocation = document.getElementById('return_location');

            if (sameLocationCheckbox.checked) {
                returnLocation.value = pickupLocation.value;
                returnLocation.disabled = true;
            } else {
                returnLocation.disabled = false;
            }

            toggleFlightInputs(); 
            toggleStep3Fields();
        }

        function toggleFlightInputs() {
            const pickupSelect = document.getElementById('pickup_location');
            const returnSelect = document.getElementById('return_location');

            const pickupType = pickupSelect.options[pickupSelect.selectedIndex].getAttribute('data-type').toLowerCase();
            const returnType = returnSelect.options[returnSelect.selectedIndex].getAttribute('data-type').toLowerCase();

            const pickupFlight = document.getElementById('pickup-flight-container');
            const returnFlight = document.getElementById('return-flight-container');

            if (pickupType.includes('airport')) {
                pickupFlight.classList.remove('hidden');
                pickupFlight.classList.add('block');
            } else {
                pickupFlight.classList.add('hidden');
                pickupFlight.classList.remove('block');
            }

            if (returnType.includes('airport')) {
                returnFlight.classList.remove('hidden');
                returnFlight.classList.add('block');
            } else {
                returnFlight.classList.add('hidden');
                returnFlight.classList.remove('block');
            }
        }
     
            document.addEventListener('DOMContentLoaded', function () {
                syncLocations();  
                toggleFlightInputs();
            });



            function updateReturnLocation() {
            const sameLocationCheckbox = document.getElementById('same_location');
            const pickupLocation = document.getElementById('pickup_location');
            const returnLocation = document.getElementById('return_location');

            if (sameLocationCheckbox.checked) {
                returnLocation.value = pickupLocation.value;
            }

            toggleFlightInputs(); // Call this to update flight field visibility
        }

        // Syn Flight Number
        document.addEventListener('DOMContentLoaded', function () {
            const pickupInput = document.getElementById('pickup_flight_number');
            const pickupSynced = document.querySelector('input[name="flight_number"]');

            const returnInput = document.getElementById('return_flight_number');
            const returnSynced = document.querySelector('input[name="return_flight_number_info"]');

            if (pickupInput && pickupSynced) {
                pickupInput.addEventListener('input', function () {
                    // console.log('Syncing pickup flight number:', this.value);
                    pickupSynced.value = this.value;
                });
            }

            if (returnInput && returnSynced) {
                returnInput.addEventListener('input', function () {
                    // console.log('Syncing return flight number:', this.value);
                    returnSynced.value = this.value;
                });
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            // Attach event listeners to each extra checkbox
            let extrasCheckboxes = document.querySelectorAll('input[name="extras"]');

            extrasCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateBookingSummary);
            });
        });

        // Data Captures of all Fields
        function updateBookingSummary() {
            // Store all form values
            let pickupDate = document.getElementById('pickup').value;
            let returnDate = document.getElementById('return').value;
            let pickupTime = document.getElementById('pickup_time').value;
            let returnTime = document.getElementById('return_time').value;
            let flightNumber = document.getElementById('pickup_flight_number').value;
            let returnFlightNumber = document.getElementById('return_flight_number').value;
            let discountCode = document.getElementById('BookingDiscountCode').value;

            function formatDate(dateStr) {
                let options = {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                };
                return dateStr ? new Date(dateStr).toLocaleDateString('en-US', options) : 'Not Selected';
            }

            let formattedPickupDate = formatDate(pickupDate);
            let formattedReturnDate = formatDate(returnDate);

            // Calculate rental duration
            let rentalDays = 'N/A';
            if (pickupDate && returnDate) {
                let startDate = new Date(pickupDate);
                let endDate = new Date(returnDate);
                let diffTime = Math.abs(endDate - startDate);
                rentalDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); // Convert to days
            }

            // Capture locations with titles (data-type attributes)
            let pickupLocationElement = document.getElementById('pickup_location');
            let returnLocationElement = document.getElementById('return_location');

            let pickupLocation = pickupLocationElement.options[pickupLocationElement.selectedIndex].getAttribute(
                'data-type') || 'Not Selected';
            let returnLocation = returnLocationElement.options[returnLocationElement.selectedIndex].getAttribute(
                'data-type') || 'Not Selected';

                let bookingSummary = `
                    <h3 class="font-bold text-lg mb-2">{{ __('messages.date_location') }}</h3>
                    <p><strong>{{ __('messages.pickup') }}:</strong> ${formattedPickupDate} ${pickupTime}</p>
                    <p><strong>{{ __('messages.location') }}:</strong> ${pickupLocation}</p>
                    ${flightNumber ? `<p><strong>{{ __('messages.flight_number') }}:</strong> ${flightNumber}</p>` : ''}
                    <p><strong>{{ __('messages.return') }}:</strong> ${formattedReturnDate} ${returnTime}</p>
                    <p><strong>{{ __('messages.location') }}:</strong> ${returnLocation}</p>
                    ${returnFlightNumber ? `<p><strong>{{ __('messages.return_flight_number') }}:</strong> ${returnFlightNumber}</p>` : ''}
                    <p><strong>{{ __('messages.rental_duration') }}:</strong> ${rentalDays} {{ __('messages.days') }}</p>
                `;

            // Preserve the selected car details if they exist
            let selectedCarName = document.getElementById('selected-car-name').value;
            if (selectedCarName) {
                let pickupDateFormatted = formatDateDDMM(pickupDate);
                let returnDateFormatted = formatDateDDMM(returnDate);

                let brochureRate = parseFloat(document.querySelector('label input[type="radio"]:checked').closest('label')
                    .querySelector('.text-blue-800').textContent.replace('€', ''));

                let perDayCostSummary = calculatePerDayCost(brochureRate, rentalDays);

                // 🆕 Get the selected car object from the global carsWithPrices
                let selectedCarId = document.querySelector('label input[type="radio"]:checked')?.value;
                let selectedCar = window.carWithPrices?.find(car => car.id == selectedCarId);

                let tooltipHtml = '';
               if (selectedCar && selectedCar.tooltip) {
                    tooltipHtml = `
                    <div class="text-sm">
                        ${selectedCar.tooltip_text.replace(/\n/g, '<br>')}
                    </div>
                `;
                }

                let carSummary = `
                    <h3 class="font-bold text-lg mb-1 mt-2">{{ __('messages.selected_car') }}</h3>
                     <p><strong>${selectedCarName}</strong></p>
                    ${tooltipHtml}
                `;

                bookingSummary += carSummary;
            }
            // Update the booking details section in the UI
            document.getElementById('selected-booking-details').innerHTML = bookingSummary;
        }

        // Function to calculate per-day cost and total
        function calculatePerDayCost(totalRate, rentalDays) {
            if (rentalDays > 0) {
                let perDayCost = totalRate / rentalDays; // Divide the total rate by the number of days
                return `${rentalDays} x ${perDayCost.toFixed(2)} = <strong>€${totalRate.toFixed(2)}</strong>`;
            } else {
                return `€${totalRate.toFixed(2)}`;
            }
        }

        // Function to format dates as DD/MM
        function formatDateDDMM(dateStr) {
            let date = new Date(dateStr);
            let day = String(date.getDate()).padStart(2, '0'); // Add leading zero if necessary
            let month = String(date.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed in JS
            return `${day}/${month}`;
        }

        // Hide message when buttons are clicked
        document.addEventListener("DOMContentLoaded", function () {
            let messageElement = document.getElementById('booking-message');

            function hideMessage() {
                if (messageElement) {
                    messageElement.style.display = 'none';
                }
            }

            document.getElementById('next-step').addEventListener('click', function () {
                hideMessage();
                updateBookingSummary();
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const allSteps = ['step-1', 'step-2', 'step-3', 'step-4'];
            let stepCompleted = {
                'step-1': false,
                'step-2': false,
                'step-3': false,
                'step-4': false
            };

            function showStep(stepId) {
                allSteps.forEach(id => {
                    const stepEl = document.getElementById(id);
                    const stepBtn = document.getElementById(id + '-btn');
                    const icon = stepBtn.querySelector('.not-allowed-icon');

                    stepEl.classList.add('hidden');
                    stepBtn.classList.remove('bg-primary-500', 'text-white');
                    stepBtn.classList.add('bg-gray-200');

                    // Hide all icons (no icon for previous or current)
                    if (icon) icon.classList.add('hidden');
                });

                const activeStepEl = document.getElementById(stepId);
                const activeBtn = document.getElementById(stepId + '-btn');

                activeStepEl.classList.remove('hidden');
                activeBtn.classList.remove('bg-gray-200');
                activeBtn.classList.add('bg-primary-500', 'text-white');
            }

            // STEP BUTTON CLICK
            document.querySelectorAll('.step-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const targetStep = this.id.replace('-btn', '');
                    const targetIndex = allSteps.indexOf(targetStep);
                    const currentIndex = allSteps.findIndex(id =>
                        !document.getElementById(id).classList.contains('hidden')
                    );

                    let canAccess = true;
                    for (let i = 0; i < targetIndex; i++) {
                        if (!stepCompleted[allSteps[i]]) {
                            canAccess = false;
                            break;
                        }
                    }

                    const warningIcon = this.querySelector('.warning-icon');

                    if (targetIndex <= currentIndex || canAccess) {
                        // ✅ Mark current step as completed
                        stepCompleted[allSteps[currentIndex]] = true;

                        showStep(targetStep);
                        if (warningIcon) warningIcon.classList.add('hidden');
                    } else {
                        if (warningIcon) warningIcon.classList.remove('hidden');
                    }
                });

                // SHOW ICON ONLY FOR NOT-ALLOWED NEXT STEPS
                btn.addEventListener('mouseenter', function() {
                    const targetStep = this.id.replace('-btn', '');
                    const targetIndex = allSteps.indexOf(targetStep);
                    const currentIndex = allSteps.findIndex(id =>
                        !document.getElementById(id).classList.contains('hidden')
                    );

                    let canAccess = true;
                    for (let i = 0; i < targetIndex; i++) {
                        if (!stepCompleted[allSteps[i]]) {
                            canAccess = false;
                            break;
                        }
                    }

                    const icon = this.querySelector('.not-allowed-icon');

                    // Only show icon if it's a NEXT step and access is blocked
                    if (targetIndex > currentIndex && !canAccess && icon) {
                        icon.classList.remove('hidden');
                        this.classList.add('cursor-not-allowed');
                    }
                });

                btn.addEventListener('mouseleave', function() {
                    const icon = this.querySelector('.not-allowed-icon');
                    if (icon) icon.classList.add('hidden');
                    this.classList.remove('cursor-not-allowed');
                });
            });

            // PREVIOUS BUTTON HANDLER
            document.querySelectorAll('.prev-step').forEach(btn => {
                btn.addEventListener('click', function() {
                    const prevStep = this.getAttribute('data-prev');
                    showStep(prevStep);
                });
            });

            // INITIAL DISPLAY
            showStep('step-1');
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
@endsection