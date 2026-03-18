{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('hero')
    <section class="relative bg-blue-50">
        <!-- Reservation Form Overlay -->

        <div class="relative overflow-hidden">
            <div class="swiper-container w-full h-[420px] md:h-[600px] lg:h-[700px]">
                <div class="swiper-wrapper">
                    @if($banners->isNotEmpty())
                        @foreach($banners as $banner)
                            <div class="swiper-slide relative bg-cover bg-[position:top_right] bg-no-repeat flex items-center justify-start h-full px-4 sm:px-6 md:px-12 lg:px-16 xl:px-32"
                                style="background-image: url('{{ asset('storage/' . $banner->pictures) }}');">

                                <!-- Optional overlay -->
                                <div class="absolute inset-0 bg-white/10"></div>
                                @php
                                    $maxWidthClass = app()->getLocale() === 'el'
                                        ? 'max-w-full sm:max-w-lg md:max-w-2xl lg:max-w-4xl'
                                        : 'max-w-full sm:max-w-lg md:max-w-2xl lg:max-w-3xl';
                                @endphp

                                <!-- Content Wrapper -->
                                <div class="relative z-10 text-left text-white flex flex-col justify-center h-full w-full 
                                            {{ $maxWidthClass }} space-y-4 sm:space-y-3 md:space-y-4 md:-mt-[70px] mt-[10px]">
                                    <h1
                                        class="text-4xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight text-[#0038AE] font-lato">
                                        {{ $banner->title }}
                                    </h1>
                                    <h4
                                        class="text-lg sm:text-xl md:text-2xl text-gray-800 font-lato font-semibold capitalize leading-6 sm:leading-7 md:leading-8 lg:leading-10">
                                        {{ $banner->subtitle }}
                                    </h4>
                                    <div
                                        class="text-sm sm:text-base text-gray-800 font-lato font-normal leading-5 sm:leading-6 max-w-prose">
                                        <p>
                                            {!! $banner->summary !!}
                                        </p>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Default Slide -->
                        <div class="swiper-slide relative bg-cover bg-center bg-no-repeat flex items-center justify-start h-[400px] sm:h-[450px] md:h-[500px] lg:h-[400px] xl:h-[450px] px-4 sm:px-6 md:px-12 lg:px-16 xl:px-32"
                            style="background-image: url('{{ asset('/images/heroback.png') }}');">

                            <div class="absolute inset-0"></div>

                            <div
                                class="relative text-left text-white z-10 flex flex-col justify-center h-full w-full max-w-full sm:max-w-lg md:max-w-2xl lg:max-w-3xl space-y-2 sm:space-y-3 md:space-y-4">
                                <h1
                                    class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight text-[#0038AE] font-lato">
                                    Rent a Car the EASY WAY!
                                </h1>
                                <h4
                                    class="text-lg sm:text-xl md:text-2xl text-gray-800 font-lato font-semibold capitalize leading-6 sm:leading-7 md:leading-8 lg:leading-10">
                                    Our aim is your car hire in Kefalonia to be a good part of the holidays!!
                                </h4>
                                <p
                                    class="text-sm sm:text-base text-gray-800 font-lato font-normal leading-5 sm:leading-6 max-w-prose">
                                    "Greekstones" - Rent a car is a family run business, located on the beautiful island of
                                    Kefalonia (or Cephalonia) in Greece.
                                </p>
                            </div>
                        </div>
                        <div class="swiper-slide relative bg-cover bg-center bg-no-repeat flex items-center justify-start h-[400px] sm:h-[450px] md:h-[500px] lg:h-[400px] xl:h-[450px] px-4 sm:px-6 md:px-12 lg:px-16 xl:px-32"
                            style="background-image: url('{{ asset('/images/aboutus.jpg') }}');">

                            <div class="absolute inset-0"></div>

                            <div
                                class="relative text-left text-white z-10 flex flex-col justify-center h-full w-full max-w-full sm:max-w-lg md:max-w-2xl lg:max-w-3xl space-y-2 sm:space-y-3 md:space-y-4">
                                <h1
                                    class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight text-[#0038AE] font-lato">
                                    Rent a Car in Kefalonia & enjoy peace of mind!
                                </h1>
                                <h4
                                    class="text-lg sm:text-xl md:text-2xl text-gray-800 font-lato font-semibold capitalize leading-6 sm:leading-7 md:leading-8 lg:leading-10">
                                    Our aim is your car hire in Kefalonia to be a good part of the holidays!!
                                </h4>
                                <p
                                    class="text-sm sm:text-base text-gray-800 font-lato font-normal leading-5 sm:leading-6 max-w-prose">
                                    "Greekstones" - Rent a car is a family run business, located on the beautiful island of
                                    Kefalonia (or Cephalonia) in Greece.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Swiper controls -->
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

        <style>
            .swiper-button-prev,
            .swiper-button-next {
                /* background: #1F2937; */
                color: rgb(103, 103, 103);
                width: 40px;
                height: 40px;
                border-radius: 100px;
                opacity: 0.8 !important;
                transition: opacity 0.3s ease !important;
            }

            .swiper-button-prev:hover,
            .swiper-button-next:hover {
                opacity: 1 !important;
                /* Full opacity when hovered */
            }

            .swiper-button-next:after,
            .swiper-button-prev:after {
                font-size: 30px;
                font-weight: 600;
            }

            .swiper-pagination-bullet-active {
                background-color: #0038AE;
                background-color: #0038AE;
            }
        </style>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                new Swiper(".swiper-container", {
                    loop: true,
                    autoplay: {
                        delay: 8000,
                        disableOnInteraction: false
                    },
                    navigation: {
                        nextEl: ".swiper-button-next",
                        prevEl: ".swiper-button-prev"
                    },
                    pagination: {
                        el: ".swiper-pagination",
                        clickable: true
                    },
                    slidesPerView: 1,
                    spaceBetween: 0,
                    effect: 'slide', // or 'fade'
                });
            });
        </script>


        <form id="step-1-form"
            class="max-w-6xl w-11/12 lg:w-10/12 bg-white rounded-2xl shadow-lg py-8 px-4 sm:px-6 flex flex-col font-lato mx-auto mt-8 static md:absolute md:bottom-0 md:left-1/2 md:transform md:-translate-x-1/2 md:translate-y-[60%] z-20">
            <!-- Make a Reservation Heading -->
            <div
                class="md:absolute md:top-[-44px] md:left-0 md:translate-x-0 mx-auto bg-gradient-to-r from-teal-400 to-primary-500 bg-primary-500 text-white px-6 py-2 rounded-t-2xl font-medium text-center text-lg w-fit shadow-md mb-8">
                {{ __('messages.make_reservation') }}
            </div>

            <!-- First Row: Pickup & Return Date & Time -->
            @php
                $times = [];
                for ($hour = 0; $hour < 24; $hour++) {
                    for ($minute = 0; $minute < 60; $minute += 15) {
                        $times[] = sprintf('%02d:%02d', $hour, $minute); // Format the time as HH:MM
                    }
                }
                $defaultTime = '09:00'; // Set default time
            @endphp
            <div class="flex flex-col md:flex-row w-full gap-4 md:gap-6">
                <!-- Pick Up -->
                <div class="flex flex-col w-full md:w-1/3">
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <label for="pickup"
                                class="font-bold text-gray-600 mb-1 block">{{ __('messages.pick_up_date') }}</label>
                            <input type="date" id="pickup" name="pickup"
                                class="bg-white border border-gray-300 rounded-xl p-3 shadow-sm w-full outline-none text-gray-700"
                                required min="{{ now()->format('Y-m-d') }}">
                        </div>
                        <div class="w-1/3">
                            <label for="pickup_time"
                                class="font-bold text-gray-600 mb-1 block">{{ __('messages.pick_up_time') }}</label>
                            <select id="pickup_time" name="pickup_time"
                                class="border rounded-xl px-4 py-3.5 w-full bg-white border-gray-300 text-gray-700">
                                @foreach($times as $time)
                                    <option value="{{ $time }}" {{ $time == $defaultTime ? 'selected' : '' }}>{{ $time }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="md:flex w-full md:w-2/3 gap-4">
                    <div class="flex flex-col w-full md:w-1/2">
                        <label class="font-bold text-gray-600 mb-2">{{ __('messages.pick_up_location') }}</label>
                        <div class="relative">
                            <div
                                class="flex items-center space-x-3 bg-white border border-gray-300 rounded-xl px-3 py-1 shadow-sm cursor-pointer">
                                <i class="fas fa-map-marker-alt text-teal-500"></i>
                                <select id="pickup_location" name="pickup_location"
                                    class="py-2 px-2 w-full bg-transparent outline-none appearance-none"
                                    onchange="updateReturnLocation(); toggleFlightInputs();">
                                    <option value="" disabled>Select Location</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}" data-type="{{ $location->title_en }}"
                                            data-price="{{ $location->price }}" {{ str_contains($location->title_en, 'Airport') ? 'selected' : '' }}>
                                            {{ $location->title }}
                                        </option>
                                    @endforeach
                                </select>
                                <i
                                    class="fas fa-chevron-down text-gray-400 pointer-events-none absolute right-4 top-1/2 transform -translate-y-1/2"></i>
                            </div>
                        </div>
                    </div>

                    <div id="pickup-flight-container" class="flex flex-col w-full md:w-1/2 mt-4 md:mt-0">
                        <label class="font-bold text-gray-600 mb-2">{{ __('messages.flight_number') }}</label>
                        <div class="flex items-center space-x-3 bg-white border border-gray-300 rounded-xl p-3 shadow-sm">
                            <i class="fas fa-plane text-teal-500"></i>
                            <input type="text" id="pickup_flight_number" name="pickup_flight_number"
                                placeholder="{{ __('messages.flight_number') }}"
                                class="bg-transparent outline-none w-full text-gray-700 placeholder-gray-400" />
                        </div>
                    </div>

                    <div id="pickup-address-container" class="hidden flex-col w-full md:w-1/2 mt-4 md:mt-0">
                        <label for="pickup_address" style="font-size:15px;"
                            class="font-bold text-gray-600 mb-2">{{ __('messages.delivery_exact_accommodation') }}</label>
                        <div class="flex items-center space-x-3 bg-white border border-gray-300 rounded-xl p-3 shadow-sm">
                            <input type="text" id="pickup_address" name="pickup_address"
                                placeholder="{{ __('messages.delivery_exact_accommodation') }}"
                                class="bg-transparent outline-none w-full text-gray-700 placeholder-gray-400" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Row: Location, Flight Number, Greekstones Club Member -->
            <div class="flex flex-col md:flex-row w-full gap-4 pt-6">

                <!-- Return -->
                <div class="flex flex-col w-full md:w-1/2">
                    <div class="flex gap-4">
                        <div class="flex-1">
                            <label for="return"
                                class="font-bold text-gray-600 mb-1 block">{{ __('messages.return_date') }}</label>
                            <input type="date" id="return" name="return"
                                class="bg-white border border-gray-300 rounded-xl p-3 shadow-sm w-full outline-none text-gray-700"
                                required>
                        </div>
                        <div class="w-1/3">
                            <label for="return_time"
                                class="font-bold text-gray-600 mb-1 block">{{ __('messages.return_time') }}</label>
                            <select id="return_time" name="return_time"
                                class="border rounded-xl px-4 py-3.5 w-full bg-white border-gray-300 text-gray-700">
                                @foreach($times as $time)
                                    <option value="{{ $time }}" {{ $time == $defaultTime ? 'selected' : '' }}>{{ $time }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-center">
                    <div class="flex flex-col w-full md:w-1/3 items-center">
                        <div class="group relative inline-block">
                            <!-- Tooltip -->
                            <div
                                class="bg-primary-500 absolute top-[-10px] left-[50%] transform -translate-x-1/2 z-20 mb-3 whitespace-nowrap rounded-[5px] py-1.5 px-3.5 text-sm text-white opacity-0 group-hover:opacity-100">
                                {{ __('messages.same_as_pickup') }}
                            </div>

                            <div class="flex items-center space-x-1">
                                <input type="checkbox" id="same_location" name="same_location"
                                    class="h-4 w-4 text-teal-500 border border-gray-300 rounded mx-4 mt-6"
                                    onclick="syncLocations()" />
                            </div>
                        </div>
                    </div>
                </div>


                <div class="md:flex w-full md:w-2/3 gap-4">
                    <div class="flex flex-col w-full md:w-1/2">
                        <label class="font-bold text-gray-600 mb-2">{{ __('messages.return_location') }}</label>
                        <div class="relative">
                            <div
                                class="flex items-center space-x-3 bg-white border border-gray-300 rounded-xl px-3 py-1 shadow-sm cursor-pointer">
                                <i class="fas fa-map-marker-alt text-teal-500"></i>
                                <select id="return_location" name="return_location"
                                    class="py-2 px-2 w-full bg-transparent outline-none appearance-none"
                                    onchange="toggleFlightInputs();">
                                    <option value="" disabled>Select Location</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}" data-type="{{ $location->title_en }}"
                                            data-price="{{ $location->price }}" {{ str_contains($location->title_en, 'Airport') ? 'selected' : '' }}>
                                            {{ $location->title }}
                                        </option>
                                    @endforeach
                                </select>

                                <i
                                    class="fas fa-chevron-down text-gray-400 pointer-events-none absolute right-4 top-1/2 transform -translate-y-1/2"></i>
                            </div>
                        </div>
                    </div>

                    <div id="return-flight-container" class="flex flex-col w-full md:w-1/2 mt-4 md:mt-0">
                        <label class="font-bold text-gray-600 mb-2">{{ __('messages.return_flight_number') }}</label>
                        <div class="flex items-center space-x-3 bg-white border border-gray-300 rounded-xl p-3 shadow-sm">
                            <i class="fas fa-plane text-teal-500"></i>
                            <input type="text" id="return_flight_number" name="return_flight_number"
                                placeholder="{{ __('messages.return_flight_number') }}"
                                class="bg-transparent outline-none w-full text-gray-700 placeholder-gray-400" />
                        </div>
                    </div>

                    <div id="return-address-container" class="hidden flex-col w-full md:w-1/2 mt-4 md:mt-0">
                        <label for="return_address"
                            class="font-bold text-gray-600 mb-2">{{ __('messages.return_exact_accommodation') }}</label>
                        <div class="flex items-center space-x-3 bg-white border border-gray-300 rounded-xl p-3 shadow-sm">
                            <input type="text" id="return_address" name="return_address"
                                placeholder="{{ __('messages.return_exact_accommodation') }}"
                                class="bg-transparent outline-none w-full text-gray-700 placeholder-gray-400" />
                        </div>
                    </div>
                </div>

                <!-- Greekstones Club Member -->
                <div class="flex flex-col w-full md:w-1/3">
                    <label class="font-bold text-gray-600 mb-2">{{ __('messages.greekstone_member') }}</label>
                    <input type="text" id="BookingDiscountCode" name="dataBookingdiscount_code"
                        placeholder="{{ __('messages.greekstone_member') }}"
                        class="bg-white border border-gray-300 rounded-xl p-3 shadow-sm w-full outline-none text-gray-700 placeholder-gray-400"
                        maxlength="15" autocomplete="off" />
                    <div id="errorMessage" style="color:red; display:none;">{{ __('messages.invalid_code') }}</div>
                </div>

                <script>
                    const input = document.getElementById('BookingDiscountCode');
                    const errorMessage = document.getElementById('errorMessage');

                    input.addEventListener('input', () => {
                        let val = input.value.toUpperCase();

                        // Allow only G, R, I, E, 9, digits, and dashes
                        val = val.replace(/[^GRIE09\d-]/g, '');

                        // Remove dashes for reformatting
                        val = val.replace(/-/g, '');

                        // Limit length max 12 (4 prefix + 8 digits)
                        if (val.length > 12) {
                            val = val.slice(0, 12);
                        }

                        const prefix = val.slice(0, 4);

                        if (prefix !== 'GRI9' && prefix !== 'GRE9') {
                            errorMessage.style.display = 'block';
                            input.classList.add('border-red-500');
                            input.classList.remove('border-green-500');
                            input.value = val;
                            return;
                        } else {
                            errorMessage.style.display = 'none';
                            input.classList.remove('border-red-500');
                        }

                        let rest = val.slice(4).replace(/\D/g, '');

                        // If rest has fewer than 6 digits, no 6th digit to check yet
                        // If 6th digit exists but is NOT '1', force it to '1'
                        if (rest.length >= 6 && rest.charAt(5) !== '1') {
                            rest = rest.substring(0, 5) + '1' + rest.substring(6);
                        }

                        // Limit rest to 8 digits max
                        if (rest.length > 8) {
                            rest = rest.slice(0, 8);
                        }

                        // Format with dashes
                        let formatted = prefix;

                        if (rest.length > 0) formatted += rest.substring(0, 5);      // first 5 digits
                        if (rest.length > 5) formatted += '-' + rest.charAt(5);      // 6th digit (forced 1)
                        if (rest.length > 6) formatted += '-' + rest.substring(6, 8); // last 2 digits

                        input.value = formatted;

                        // Validate full pattern
                        const pattern = /^(GRI9|GRE9)\d{5}-1-\d{2}$/;

                        if (pattern.test(formatted)) {
                            errorMessage.style.display = 'none';
                            input.classList.remove('border-red-500');
                            input.classList.add('border-green-500');
                        } else {
                            errorMessage.style.display = 'block';
                            input.classList.remove('border-green-500');
                            input.classList.add('border-red-500');
                        }
                    });
                </script>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full sm:w-1/2 lg:w-1/4 mx-auto bg-primary-500 bg-gradient-to-r from-primary-600 to-teal-400 text-white mt-6 py-4 rounded-full font-semibold shadow-lg transition hover:from-teal-400 hover:to-primary-600">
                {{ __('messages.get_qoute') }}
            </button>
        </form>

        <script>
            // Update return location if pickup location changes
            function updateReturnLocation() {
                const sameLocationCheckbox = document.getElementById('same_location');
                const pickupLocation = document.getElementById('pickup_location');
                const returnLocation = document.getElementById('return_location');

                if (sameLocationCheckbox.checked) {
                    returnLocation.value = pickupLocation.value;
                }
            }

            function toggleFlightInputs() {
                const pickupSelect = document.getElementById('pickup_location');
                const returnSelect = document.getElementById('return_location');

                const pickupOption = pickupSelect.options[pickupSelect.selectedIndex];
                const returnOption = returnSelect.options[returnSelect.selectedIndex];

                const pickupType = pickupOption?.getAttribute('data-type')?.toLowerCase() || '';
                const returnType = returnOption?.getAttribute('data-type')?.toLowerCase() || '';

                const pickupFlight = document.getElementById('pickup-flight-container');
                const returnFlight = document.getElementById('return-flight-container');

                const pickupAddress = document.getElementById('pickup-address-container');
                const returnAddress = document.getElementById('return-address-container');

                // Show flight number fields if it's an airport
                toggleVisibility(pickupFlight, pickupType.includes('airport'));
                toggleVisibility(returnFlight, returnType.includes('airport'));

                // Show address fields if it's NOT airport, port, or KTEL
                const showPickupAddress = !pickupType.includes('airport') && !pickupType.includes('port') && !pickupType.includes('ktel') && !pickupType.includes('bus station');
                const showReturnAddress = !returnType.includes('airport') && !returnType.includes('port') && !returnType.includes('ktel') && !returnType.includes('bus station');


                toggleVisibility(pickupAddress, showPickupAddress);
                toggleVisibility(returnAddress, showReturnAddress);
            }


            function toggleVisibility(element, show) {
                if (show) {
                    element.classList.remove('hidden');
                    element.classList.add('flex');
                } else {
                    element.classList.add('hidden');
                    element.classList.remove('flex');
                }
            }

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

                // New logic for showing/hiding address fields
                const pickupOption = pickupLocation.options[pickupLocation.selectedIndex];
                const returnOption = returnLocation.options[returnLocation.selectedIndex];

                const pickupType = pickupOption?.getAttribute('data-type')?.toLowerCase() || '';
                const returnType = returnOption?.getAttribute('data-type')?.toLowerCase() || '';

                const showPickupAddress = !pickupType.includes('airport') && !pickupType.includes('port') && !pickupType.includes('ktel') && !pickupType.includes('bus station');
                const showReturnAddress = !returnType.includes('airport') && !returnType.includes('port') && !returnType.includes('ktel') && !returnType.includes('bus station');

                const pickupAddressContainer = document.getElementById('pickup-address-container');
                const returnAddressContainer = document.getElementById('return-address-container');

                toggleVisibility(pickupAddressContainer, showPickupAddress);
                toggleVisibility(returnAddressContainer, showReturnAddress);
            }


            // Auto-fill pickup date with today's date when the page loads
            document.addEventListener('DOMContentLoaded', function () {
                const pickupInput = document.getElementById('pickup');
                const returnInput = document.getElementById('return');

                // Get tomorrow's date in YYYY-MM-DD format
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                const tomorrowFormatted = tomorrow.toISOString().split('T')[0];

                // Set pickup date to tomorrow
                pickupInput.value = tomorrowFormatted;
                pickupInput.setAttribute('min', tomorrowFormatted);

                // Set return date to 3 days after pickup by default
                const minReturnDate = new Date(tomorrow);
                minReturnDate.setDate(minReturnDate.getDate() + 3);
                returnInput.valueAsDate = minReturnDate;
                returnInput.setAttribute('min', minReturnDate.toISOString().split('T')[0]);
            });

            // Pickup date change listener to update return date
            document.getElementById('pickup').addEventListener('change', function () {
                const pickupInput = document.getElementById('pickup');
                const returnInput = document.getElementById('return');

                const pickupDate = new Date(pickupInput.value);
                const minReturnDate = new Date(pickupDate);
                minReturnDate.setDate(pickupDate.getDate() + 3); // 3 days after pickup date

                returnInput.disabled = false;
                returnInput.valueAsDate = minReturnDate;
                returnInput.setAttribute('min', minReturnDate.toISOString().split('T')[0]);
            });

            const validDiscountCodes = <?php echo json_encode($discountCodes); ?>;

            document.getElementById('step-1-form').addEventListener('submit', function (event) {
                event.preventDefault(); // Prevent form from submitting normally

                const bookingDiscountCode = document.getElementById('BookingDiscountCode').value.trim();
                const errorMessage = document.getElementById('errorMessage');

                // Hide error by default
                errorMessage.style.display = 'none';

                // Only validate if user entered a code
                if (bookingDiscountCode && !validDiscountCodes.includes(bookingDiscountCode)) {
                    errorMessage.style.display = 'block';
                    return;
                }

                // If code is valid or empty, proceed
                const pickup = document.getElementById('pickup').value;
                const pickup_time = document.getElementById('pickup_time').value;
                const return_date = document.getElementById('return').value;
                const return_time = document.getElementById('return_time').value;
                const pickup_location = document.getElementById('pickup_location').value;
                const return_location = document.getElementById('return_location').value;
                const pickup_flight_number = document.getElementById('pickup_flight_number').value;
                const return_flight_number = document.getElementById('return_flight_number').value;
                const pickup_address = document.getElementById('pickup_address').value;
                const return_address = document.getElementById('return_address').value;

                // Store in localStorage
                localStorage.setItem('pickup', pickup);
                localStorage.setItem('pickup_time', pickup_time);
                localStorage.setItem('return', return_date);
                localStorage.setItem('return_time', return_time);
                localStorage.setItem('pickup_location', pickup_location);
                localStorage.setItem('return_location', return_location);
                localStorage.setItem('pickup_flight_number', pickup_flight_number);
                localStorage.setItem('return_flight_number', return_flight_number);
                localStorage.setItem('pickup_address', pickup_address); // added
                localStorage.setItem('return_address', return_address); // added  
                localStorage.setItem('BookingDiscountCode', bookingDiscountCode);

                // Redirect
                window.location.href = '{{ route('booking.form') }}';
            });
        </script>
    </section>
@endsection


@section('content')

    <style>
        .btn-grad {
            background: #000000;
            border: 2px solid transparent;
            background-clip: padding-box, border-box;
            background-origin: border-box;
            transition: all .3s ease-in-out;
            border-radius: 100px;
        }

        .btn-grad:hover {
            background-image: linear-gradient(90deg, #36D2B6, #0038AE);
        }
    </style>
    <section>
        <div class="bg-blue-50 py-6 rounded-lg pt-[100px] md:pt-[250px] pb-[30px]">
            <div
                class="max-w-7xl mx-auto flex flex-wrap md:flex-nowrap justify-center md:justify-between items-center text-center text-blue-900">

                <!-- Feature Item 1 -->
                <div class="w-1/2 md:flex-1 px-4 mb-6 md:mb-0">
                    <div class="flex flex-col items-center font-ubuntu gap-1">
                        <img src="{{ $cmsSection['feature1']->picture ? asset('storage/' . $cmsSection['feature1']->picture) : asset('images/24hrs_service.svg') }}"
                            alt="Icon" class="w-12 h-12 text-blue-700">
                        <p class="font-thin">{{ $cmsSection['feature1']->title ?? '24hrs Breakdown service' }}</p>
                    </div>
                </div>

                <!-- Divider -->
                <div class="hidden md:block h-12 border-l border-[#C0D1F6]"></div>

                <!-- Feature Item 2 -->
                <div class="w-1/2 md:flex-1 px-4 mb-6 md:mb-0">
                    <div class="flex flex-col items-center font-ubuntu gap-1">
                        <img src="{{ $cmsSection['feature2']->picture ? asset('storage/' . $cmsSection['feature2']->picture) : asset('images/unlimited_kilometers.svg') }}"
                            alt="Icon" class="w-8 h-8 text-blue-700">
                        <p class="mt-2 font-thin">{{ $cmsSection['feature2']->title ?? 'Unlimited Kilometers' }}</p>
                    </div>
                </div>

                <!-- Divider -->
                <div class="hidden md:block h-12 border-l border-[#C0D1F6]"></div>

                <!-- Feature Item 3 -->
                <div class="w-1/2 md:flex-1 px-4 mb-6 md:mb-0">
                    <div class="flex flex-col items-center font-ubuntu gap-1">
                        <img src="{{ $cmsSection['feature3']->picture ? asset('storage/' . $cmsSection['feature3']->picture) : asset('images/no_credit_card_fee.svg') }}"
                            alt="Icon" class="w-8 h-8 text-blue-700">
                        <p class="mt-2 font-thin">{{ $cmsSection['feature3']->title ?? 'No Credit Card’s Fee' }}</p>
                    </div>
                </div>

                <!-- Divider -->
                <div class="hidden md:block h-12 border-l border-[#C0D1F6]"></div>

                <!-- Feature Item 4 -->
                <div class="w-1/2 md:flex-1 px-4 mb-6 md:mb-0">
                    <div class="flex flex-col items-center font-ubuntu gap-1">
                        <img src="{{ $cmsSection['feature4']->picture ? asset('storage/' . $cmsSection['feature4']->picture) : asset('images/special_offers.svg') }}"
                            alt="Icon" class="w-8 h-8 text-blue-700">
                        <p class="mt-2 font-thin">{{ $cmsSection['feature4']->title ?? 'Special offers for cash payments' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="bg-white pt-24 pb-12">
        <div class="container mx-auto px-4">
            <div
                class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start md:items-center mb-0 md:mb-10 font-lato md:text-left">
                <!-- Left Section -->
                <div>
                    <p class="text-gray-700 font-bold text-xs pl-20">
                        @if(app()->getLocale() === 'en')
                            {{ $cmsSection['vehicles']->meta ?? __('messages.vehicles') }}
                        @else
                            {{ __('messages.vehicles') }}
                        @endif
                    </p>
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-[2px] bg-primary-500"></div>
                        <h2 class="text-primary-500 font-bold !text-[27px] font-lato">
                            {{ $cmsSection['vehicles']->subtitle ?? 'Our Fleet' }}</h2>
                    </div>
                    <h1
                        class="text-[40px] md:text-[45px] tracking-[0.5px] md:tracking-[2px] font-bold text-[#333333] font-lato">
                        {{ $cmsSection['vehicles']->title ?? 'Explore our Vehicles' }}</h1>
                </div>

                <!-- Right Section (Button) -->
                <a href="{{ route('filter_cars') }}"
                    class="relative inline-block px-[2px] py-[2px] rounded-full text-primary-500 font-lato bg-gradient-to-r from-primary-600 to-teal-400 mx-auto md:mx-0 md:!ml-20 mt-4 md:mt-12 ">
                    <span
                        class="font-bold block bg-white px-12 py-3 rounded-full text-center hover:bg-gradient-to-r hover:from-primary-600 hover:to-teal-400 hover:text-white">
                        {{ __('messages.see_all_cars') }}
                    </span>
                </a>
            </div>
            <div class="-mx-3 flex flex-wrap justify-center mb-0 sm:mb-12">
                <!-- Car 1 -->
                <div class="relative container mx-auto my-12">
                    <div class="swiper px-4">
                        <div class="swiper-wrapper">
                            @foreach($cars as $car)

                                <div class="swiper-slide p-4 md:w-1/2 lg:w-4/12 font-lato">
                                    <div
                                        class="bg-white rounded-xl shadow-lg p-8 border-[3px] border-[#EFF4FC] relative transform transition-transform duration-300 hover:scale-105 hover:shadow-xl group h-full">
                                        <div class="text-base font-medium text-primary-600 uppercase">
                                            {{ __('messages.category') }}: {{ $car->category->name }}</div>
                                        @php
                                            $lowerAgeCategories = ['A2', 'B', 'C'];
                                            $minAge = in_array($car->category->name, $lowerAgeCategories) ? 21 : 25;
                                        @endphp

                                        <div
                                            class="absolute top-3 right-3 bg-primary-600 text-white px-2 py-1 rounded-lg text-xs font-bold opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                            AGE: {{ $minAge }}+
                                        </div>


                                        <h3 class="text-[26px] font-bold text-gray-900 mt-4 font-lato leading-[23px]">
                                            {{ $car->title }}</h3>

                                        <div class="flex justify-center mt-4">
                                            <div
                                                class="w-80 h-60 bg-white rounded-md overflow-hidden flex items-center justify-center">
                                                <img src="{{ asset('storage/' . $car->pictures) }}" alt="Car Image"
                                                    class="max-w-full max-h-full object-contain" />
                                            </div>
                                        </div>

                                        <div
                                            class="flex justify-center items-center mt-4 space-x-4 text-gray-600 text-sm !mb-6 ">
                                            <div class="flex flex-col items-center gap-1">
                                                <div
                                                    class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                                    <i class="fas fa-cogs text-2xl text-[#c0d1f6]"></i>
                                                </div>
                                                <span class="font-bold text-gray-600">{{ $car->type }}</span>
                                            </div>
                                            <div class="flex flex-col items-center gap-1">
                                                <div
                                                    class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                                    <i class="fa-solid fa-car-side text-2xl text-[#c0d1f6]"></i>
                                                </div>
                                                <span class="font-bold text-gray-600">{{ $car->positions }}</span>
                                            </div>
                                            <div class="flex flex-col items-center gap-1">
                                                <div
                                                    class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                                    <i class="fa-solid fa-chair text-2xl text-[#c0d1f6]"></i>
                                                </div>
                                                <span class="font-bold text-gray-600">{{$car->doors}}</span>
                                            </div>
                                            <div class="flex flex-col items-center gap-1">
                                                <div
                                                    class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                                    <img src="{{ asset('images/engine.png') }}" alt="Engine Icon"
                                                        class="w-6 h-6">
                                                </div>
                                                <span class="font-bold text-gray-600">{{ $car->motor ?? '-' }}</span>
                                            </div>
                                            @if($car->air_conditioning == 'Yes')
                                                <div class="flex flex-col items-center gap-1">
                                                    <div
                                                        class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                                        <i class="fas fa-fan text-2xl text-[#c0d1f6]"></i>
                                                    </div>
                                                    <span class="font-bold text-gray-600">A/C</span>
                                                </div>
                                            @endif
                                            <div class="flex flex-col items-center gap-1">
                                                <div
                                                    class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                                    <i class="fas fa-gas-pump text-2xl text-[#c0d1f6]"></i>
                                                </div>
                                                <span class="font-bold text-gray-600">Petrol</span>
                                            </div>
                                        </div>


                                        <div class="mt-4 flex justify-center items-center">
                                            {{-- <div>
                                                <span class="text-[#333333] text-sm">From</span>
                                                <div class="text-[#333333] text-3xl font-bold">
                                                    00.<span class="text-base text-gray-400"> 00 </span>
                                                    <span class="text-sm text-gray-600">/day</span>
                                                </div>
                                            </div> --}}
                                            <a href="{{ route('booking.form')}}"
                                                class="bg-primary-500 hover:bg-gradient-to-r hover:from-teal-400 hover:to-primary-500 text-white px-6 py-2 rounded-full text-lg font-semibold shadow-[0_3px_32px_#C0D1F6] transition-all duration-300 ease-in-out">
                                                {{ __('messages.get_qoute') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            @endforeach
                        </div>
                    </div>
                    <div
                        class="swiper-button-prev absolute left-2 lg:!left-[-30px] !top-1/2 transform -translate-y-1/2 !z-10 text-blue-500">
                    </div>
                    <div
                        class="swiper-button-next absolute !right-2 lg:!right-[-30px] !top-1/2 transform -translate-y-1/2 !z-10 text-blue-500">
                    </div>
                </div>
            </div>

            <!--<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>-->
            <script>
                const swiper = new Swiper('.swiper', {
                    slidesPerView: 1,
                    spaceBetween: 10,
                    loop: true,
                    autoplay: {
                        delay: 8000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    breakpoints: {
                        768: {
                            slidesPerView: 2,
                        },
                        1024: {
                            slidesPerView: 3,
                        },
                    },
                });
            </script>

        </div>
    </section>



    <section class="px-6 sm:!px-8 pb-10">
        <div class="bg-white p-8 rounded-3xl shadow-[0_3px_32px_#C0D1F6] max-w-7xl w-full border border-gray-200 mx-auto">
            <!-- Title -->
            <h2 class="text-2xl font-bold text-center text-primary-500 mb-16 font-lato">
                {{ $cmsSection['rental_benefits']->title ?? 'Included In Every Car Rental' }}
            </h2>

            <!-- Grid Layout -->
            @php
                $rawContent = $cmsSection['rental_benefits']->text ?? '';
                $hasContent = !empty($rawContent) && trim(strip_tags($rawContent)) !== '';
            @endphp

            @if ($hasContent)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-12 gap-y-6 font-ubuntu">
                    @php
                        $content = $rawContent;
                        $items = [];

                        $cleanContent = $content;

                        $cleanContent = str_replace(['<br>', '<br/>', '<br />'], "\n", $cleanContent);
                        $cleanContent = strip_tags($cleanContent);


                        $cleanContent = preg_replace('/[ \t]+/', ' ', $cleanContent); // Multiple spaces to single
                        $cleanContent = preg_replace('/\n\s*\n/', "\n", $cleanContent); // Multiple line breaks to single
                        $cleanContent = trim($cleanContent);

                        // Method 6: Auto-number any content if no numbers found
                        if (empty($items) && !empty($cleanContent)) {
                            $lines = array_filter(explode("\n", $cleanContent), function ($line) {
                                return !empty(trim($line));
                            });
                            foreach ($lines as $index => $line) {
                                $text = trim($line);
                                if (!empty($text)) {
                                    $items[] = ['number' => $index + 1, 'text' => $text];
                                }
                            }
                        }
                    @endphp

                    @if (!empty($items))
                        @foreach ($items as $index => $item)
                            <div class="flex items-center gap-3 {{ $index < 12 ? 'border-b pb-3' : 'pb-3' }}">
                                <span
                                    class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">
                                    {{ $item['number'] }}
                                </span>
                                <p class="text-gray-800">{{ $item['text'] }}</p>
                            </div>
                        @endforeach
                    @else
                        <!-- Fallback to original static content if parsing fails -->
                        <div class="flex items-center gap-3 border-b pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">1</span>
                            <p class="text-gray-800">24hrs Breakdown Service</p>
                        </div>
                        <div class="flex items-center gap-3 border-b pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">2</span>
                            <p class="text-gray-800">Road map & route planner for free</p>
                        </div>
                        <div class="flex items-center gap-3 border-b pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">3</span>
                            <p class="text-gray-800">Third party public liability and property damage insurance</p>
                        </div>
                        <div class="flex items-center gap-3 border-b pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">4</span>
                            <p class="text-gray-800">Super C.D.W (collision damage waiver) Insurance Available</p>
                        </div>
                        <div class="flex items-center gap-3 border-b pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">5</span>
                            <p class="text-gray-800">VAT and local taxes</p>
                        </div>
                        <div class="flex items-center gap-3 border-b pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">6</span>
                            <p class="text-gray-800">Unlimited Kilometers</p>
                        </div>
                        <div class="flex items-center gap-3 border-b pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">7</span>
                            <p class="text-gray-800">Delivery / collection from Airport & Town Port for free</p>
                        </div>
                        <div class="flex items-center gap-3 border-b pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">8</span>
                            <p class="text-gray-800">Loyalty Discounts</p>
                        </div>
                        <div class="flex items-center gap-3 pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">9</span>
                            <p class="text-gray-800">No Credit Card's Fee</p>
                        </div>
                        <div class="flex items-center gap-3 pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">10</span>
                            <p class="text-gray-800">GPS Security on all cars</p>
                        </div>
                        <div class="flex items-center gap-3 pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">11</span>
                            <p class="text-gray-800">Initial Legal Aid</p>
                        </div>
                        <div class="flex items-center gap-3 pb-3">
                            <span
                                class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">12</span>
                            <p class="text-gray-800">Unique 'Fastrack' delivery service</p>
                        </div>
                    @endif
                </div>
            @else
                <!-- Original fallback content when no CMS content -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-x-12 gap-y-6 font-ubuntu">
                    <div class="flex items-center gap-3 border-b pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">1</span>
                        <p class="text-gray-800">24hrs Breakdown Service</p>
                    </div>
                    <div class="flex items-center gap-3 border-b pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">2</span>
                        <p class="text-gray-800">Road map & route planner for free</p>
                    </div>
                    <div class="flex items-center gap-3 border-b pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">3</span>
                        <p class="text-gray-800">Third party public liability and property damage insurance</p>
                    </div>
                    <div class="flex items-center gap-3 border-b pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">4</span>
                        <p class="text-gray-800">Super C.D.W (collision damage waiver) Insurance Available</p>
                    </div>
                    <div class="flex items-center gap-3 border-b pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">5</span>
                        <p class="text-gray-800">VAT and local taxes</p>
                    </div>
                    <div class="flex items-center gap-3 border-b pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">6</span>
                        <p class="text-gray-800">Unlimited Kilometers</p>
                    </div>
                    <div class="flex items-center gap-3 border-b pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">7</span>
                        <p class="text-gray-800">Delivery / collection from Airport & Town Port for free</p>
                    </div>
                    <div class="flex items-center gap-3 border-b pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">8</span>
                        <p class="text-gray-800">Loyalty Discounts</p>
                    </div>
                    <div class="flex items-center gap-3 pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">9</span>
                        <p class="text-gray-800">No Credit Card's Fee</p>
                    </div>
                    <div class="flex items-center gap-3 pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">10</span>
                        <p class="text-gray-800">GPS Security on all cars</p>
                    </div>
                    <div class="flex items-center gap-3 pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">11</span>
                        <p class="text-gray-800">Initial Legal Aid</p>
                    </div>
                    <div class="flex items-center gap-3 pb-3">
                        <span
                            class="bg-primary-500 mr-2.5 flex h-[26px] w-full max-w-[26px] items-center justify-center rounded-full text-base text-white">12</span>
                        <p class="text-gray-800">Unique 'Fastrack' delivery service</p>
                    </div>
                </div>
            @endif
            <div class="flex justify-center mt-12">
                <a href="{{ route('termandconditions') }}"
                    class="relative inline-block px-[2px] py-[2px] rounded-full text-primary-500 font-lato bg-gradient-to-r from-primary-600 to-teal-400">
                    <span
                        class="font-bold block bg-white px-8 md:px-12 py-3 rounded-full text-center hover:bg-gradient-to-r hover:from-primary-600 hover:to-teal-400 hover:text-white">
                        {{ __('messages.check_our_terms') }}
                    </span>
                </a>
            </div>
        </div>
    </section>

    <section class="relative">
        <img src="{{ asset('/images/background3.jpg')}}" alt="Beach Image"
            class="w-full h-[600px] object-cover object-center">
    </section>

    <section class="relative bg-transparent pb-16 px-2 md:px-16 lg:px-20 rounded-2xl">
        <div
            class="max-w-7xl mx-auto flex flex-wrap lg:flex-nowrap gap-12 lg:gap-20 bg-[#F2FFFD] p-8 md:p-12 lg:p-20 rounded-2xl flex-1 -mt-[300px] z-10">
            <div class="w-full lg:w-1/2">
                <p class="text-gray-700 font-bold text-xs pl-20">
                    {{ $cmsSection['Why Choose Greekstones?']->meta ?? 'Greekstone' }}</p>
                <div class="flex items-center gap-5">
                    <div class="w-14 h-[1.5px] bg-primary-500"></div>
                    <h2 class="text-primary-500 font-bold !text-[27px] font-lato">
                        {{ $cmsSection['Why Choose Greekstones?']->subtitle ?? 'Your passport to the roads of Kefalonia' }}
                    </h2>
                </div>
                <h1
                    class="text-[45px] max-sm:text-4xl  tracking-[1px] md:tracking-[2px] font-bold text-[#333333] leading-[50px] my-6 font-lato">
                    {{ $cmsSection['Why Choose Greekstones?']->title ?? 'Why Choose Greekstone?' }}</h1>
                <div class="text-[#333333] mb-6 font-lato pl-20 max-sm:pl-0 leading-[32px]">
                    {!! $cmsSection['Why Choose Greekstones?']->text ??
        'Our mission is to provide the highest level of standards, emphasis on vehicle safety, cleanliness, and exceptional client service. Renting a car should be a great experience – give us a chance to show you!' !!}
                </div>
                <a href="{{ route('booking.form') }}"
                    class="relative inline-block px-[2px] py-[2px] rounded-full text-primary-500 font-lato bg-gradient-to-r from-primary-600 to-teal-400 !ml-20 mt-4 lg:mt-12">
                    <span
                        class="font-bold block bg-white px-12 py-3 rounded-full text-center hover:bg-gradient-to-r hover:from-primary-600 hover:to-teal-400 hover:text-white">
                        {{ __('messages.get_qoute') }}
                    </span>
                </a>
            </div>

            <div class="w-full lg:w-1/2">
                <div class="grid md:grid-cols-2 gap-10 font-lato">
                    <div class="flex flex-col items-left space-y-4">
                        <div class="w-14 h-14  flex items-left justify-center rounded-full text-lg font-bold">
                            <img src="{{ asset('images/why_choose_us_1.svg') }}">
                        </div>
                        <div class="text-left space-y-4 leading-[28px]">
                            <h3 class="text-[21px] font-semibold font-lato leading-[37px]">
                                {{ $cmsSection['Why Choose Card 1']->title ?? 'Car Hire in Cephalonia since 2001' }}</h3>
                            <p class="text-[#333333] leading-[28px] text-base">
                                {!! $cmsSection['Why Choose Card 1']->text ?? 'We have been operating in the car hire market since 2001, offering Cephalonia visitors the best car hire deals and services.' !!}
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col items-left space-y-4">
                        <div class="w-14 h-14  flex items-left justify-center rounded-full text-lg font-bold">
                            <img src="{{ asset('images/why_choose_us2.svg') }}">
                        </div>
                        <div class="text-left space-y-4 leading-[28px]">
                            <h3 class="text-[21px] font-semibold font-lato leading-[37px]">
                                {{ $cmsSection['Why Choose Card 2']->title ?? 'Fast Track Procedures' }}</h3>
                            <p class="text-[#333333] leading-[28px] text-base">
                                {!! $cmsSection['Why Choose Card 2']->text ?? 'At Greekstone we offer the fastest car collection process, in order you to be ready to explore Kefalonia by car in no time.' !!}
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col items-left space-y-4">
                        <div class="w-14 h-14  flex items-left justify-center rounded-full text-lg font-bold">
                            <img src="{{ asset('images/why_choose_us3.svg') }}">
                        </div>
                        <div class="text-left space-y-4 leading-[28px]">
                            <h3 class="text-[21px] font-semibold font-lato leading-[37px]">
                                {{ $cmsSection['Why Choose Card 3']->title ?? 'No hidden charges' }}</h3>
                            <p class="text-[#333333] leading-[28px] text-base">
                                {!! $cmsSection['Why Choose Card 3']->text ?? 'Avoid hidden charges with our straightforward policy.' !!}
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col items-left space-y-4">
                        <div class="w-14 h-14  flex items-left justify-center rounded-full text-lg font-bold">
                            <img src="{{ asset('images/why_choose_us4.svg') }}">
                        </div>
                        <div class="text-left space-y-4 leading-[28px]">
                            <h3 class="text-[21px] font-semibold font-lato leading-[37px]">
                                {{ $cmsSection['Why Choose Card 4']->title ?? 'Best Rates Guaranteed' }}</h3>
                            <p class="text-[#333333] leading-[28px] text-base">
                                {!! $cmsSection['Why Choose Card 4']->text ?? 'At Greekstone we have extensive online expertise and our team members offer you the best local knowledge.' !!}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="pb-10 pt-5">
        <div class="container mx-auto px-6 lg:px-4 space-y-12">
            <div class="flex flex-wrap items-center">
                <div class="py-4 w-full lg:w-6/12">
                    <img src="{{ $cmsSection['aboutus']->picture ? asset('storage/' . $cmsSection['aboutus']->picture) : asset('/images/about us.jpeg') }}"
                        width="1000" alt="..." height="650" class="rounded-3xl">
                </div>
                <div class="py-4 w-full lg:w-6/12">
                    <div class="bg-white lg:-ml-12 lg:pl-12 lg:py-12">
                        <h2 class="mb-2 text-primary-500 text-xl font-lato">
                            {{ $cmsSection['aboutus']->subtitle ?? 'Rental Cars &amp; Much More' }}</h2>
                        <h3 class="capitalize font-bold mb-4 text-4xl text-gray-900 xl:text-5xl font-lato !leading-[50px]">
                            {{ $cmsSection['aboutus']->title ?? 'Experience a Rental service like never before' }}</h3>
                        <div class="bg-primary-500 mb-6 pb-1 w-2/12"></div>
                        <p class="mb-6 font-lato font-light text-[#333333]">
                            {!! $cmsSection['aboutus']->text ?? '"Greekstones" - Rent a car is a family-run business, located on the beautiful island of Kefalonia (or Cephalonia) in Greece.' !!}
                        </p>
                        <a href="{{ route('company') }}"
                            class="bg-primary-500 hover:bg-primary-600 inline-block px-6 py-3 text-white rounded-full btn-grad mt-4">{{ __('messages.learn_more') }}</a>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap items-center">
                <div class="py-4 w-full lg:w-4/12 xl:mr-auto xl:w-3/12">
                    <h4 class="capitalize font-bold mb-2 text-3xl text-gray-900">
                        {{ $cmsSection['service_section']->title ?? 'Our Service is Built With Trust' }}</h4>
                    <p class="font-lato font-light text[#333333]">
                        {!! $cmsSection['service_section']->text ?? 'The company provides quality Car Hire services through our 3 offices in Skala and Svoronata and also  all over the island (including the Kefalonia Airport (EFL)),upon request.' !!}
                    </p>
                </div>
                <div class="py-4 w-full lg:w-8/12">
                    <div class="-mx-4 flex flex-wrap">
                        <div class="p-4 w-full md:w-4/12">
                            <div>
                                @if (!empty($cmsSection['service_Card_1']->icon))
                                    <img src="{{ asset('storage/' . $cmsSection['service_Card_1']->icon) }}" alt="Service Image"
                                        class="w-20 h-20 object-cover mb-3">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 65 65" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="h-20 mb-3 text-primary-500 w-20">
                                        <path
                                            d="M13 50v-1.849a2.73 2.73 0 0 0-.741-1.87l-4.038-4.293A4.499 4.499 0 0 1 7 38.907V21.998A2.998 2.998 0 0 1 9.998 19h.004A2.999 2.999 0 0 1 13 21.998V27m38 23v-1.849c0-.695.265-1.364.741-1.87l4.038-4.293A4.499 4.499 0 0 0 57 38.907V21.998A2.998 2.998 0 0 0 54.002 19h-.004A2.999 2.999 0 0 0 51 21.998V27M29 56.379v-4.933c0-.383-.152-.751-.424-1.022A1.442 1.442 0 0 0 27.554 50H13.446c-.383 0-.751.152-1.022.424A1.442 1.442 0 0 0 12 51.446v4.933m23 0v-4.933c0-.383.152-.751.424-1.022A1.442 1.442 0 0 1 36.446 50h14.108c.383 0 .751.152 1.022.424.272.271.424.639.424 1.022v4.933" />
                                        <path
                                            d="M28 50v-5.491c0-2.439-1-4.771-2.767-6.453l-7.49-7.13a2.71 2.71 0 0 0-3.785.047l-.002.002a2.767 2.767 0 0 0 0 3.912l4.527 4.527M36 50v-5.491c0-2.439 1-4.771 2.767-6.453l7.49-7.13a2.71 2.71 0 0 1 3.785.047l.002.002a2.767 2.767 0 0 1 0 3.912l-4.527 4.527M22.25 16.464a1.499 1.499 0 0 1 1.5-1.5h3.75a1.5 1.5 0 0 0 1.5-1.5V9.5A1.5 1.5 0 0 1 30.5 8h3A1.5 1.5 0 0 1 35 9.5v3.964a1.5 1.5 0 0 0 1.5 1.5h3.75a1.5 1.5 0 0 1 1.5 1.5V19.5a1.503 1.503 0 0 1-1.5 1.5H36.5a1.503 1.503 0 0 0-1.5 1.5v4a1.5 1.5 0 0 1-1.5 1.5h-3a1.5 1.5 0 0 1-1.5-1.5v-4a1.503 1.503 0 0 0-1.5-1.5h-3.75a1.503 1.503 0 0 1-1.5-1.5v-3.036z" />
                                    </svg>
                                @endif
                                <h4 class="font-bold text-gray-900 text-xl font-lato">
                                    {{ $cmsSection['service_Card_1']->title ?? 'Insured & Safe' }}</h4>
                            </div>
                        </div>
                        <div class="p-4 w-full md:w-4/12">
                            <div>
                                @if (!empty($cmsSection['service_Card_2']->icon))
                                    <img src="{{ asset('storage/' . $cmsSection['service_Card_2']->icon) }}" alt="Service Image"
                                        class="w-20 h-20 object-cover mb-3">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 65 65" xml:space="preserve"
                                        fill-rule="evenodd" clip-rule="evenodd" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-miterlimit="2" stroke="currentColor" width="5rem" height="5rem"
                                        class="h-20 mb-3 text-primary-500 w-20">
                                        <path
                                            d="M49.972 21.334c.003-2.264.011-4.339.028-5.976a2.574 2.574 0 0 0-1.082-2.109 2.596 2.596 0 0 0-2.344-.351m-.249.334-.002.001m-16.987-.534a17.589 17.589 0 0 1-11.907.2l-.003-.001A2.596 2.596 0 0 0 14 15.358v18.717m17.455 18.167 11.83-6.799"
                                            fill="none" stroke-width="2"></path>
                                        <path
                                            d="M54 14.908a6.172 6.172 0 0 0-8.146-5.848l-.002.001a14.905 14.905 0 0 1-9.999-.166l-2.623-.984a3.507 3.507 0 0 0-2.46 0l-2.623.984a14.905 14.905 0 0 1-9.999.166l-.002-.001A6.172 6.172 0 0 0 10 14.908V34.14a17.257 17.257 0 0 0 8.263 14.728l11.35 6.93a3.504 3.504 0 0 0 3.573.048l12.156-6.986A17.256 17.256 0 0 0 54 33.898v-18.99z"
                                            fill="none" stroke-width="2" stroke-linecap="butt"></path>
                                        <circle cx="32" cy="26" r="5" fill="none" stroke-width="2"></circle>
                                        <path d="M21.169 40.5C23.64 36.554 27.574 34 32 34c4.426 0 8.36 2.554 10.831 6.5"
                                            fill="none" stroke-width="2"></path>
                                    </svg>
                                @endif
                                <h4 class="font-bold text-gray-900 text-xl font-lato">
                                    {{ $cmsSection['service_Card_2']->title ?? 'Useful  Information' }}</h4>
                            </div>
                        </div>
                        <div class="p-4 w-full md:w-4/12">
                            <div>
                                @if (!empty($cmsSection['service_Card_3']->icon))
                                    <img src="{{ asset('storage/' . $cmsSection['service_Card_3']->icon) }}" alt="Service Image"
                                        class="w-20 h-20 object-cover mb-3">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 65 65" xml:space="preserve"
                                        fill-rule="evenodd" clip-rule="evenodd" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-miterlimit="2" stroke="currentColor" width="5rem" height="5rem"
                                        class="h-20 mb-3 text-primary-500 w-20">
                                        <path
                                            d="M38.028 13.749c8.148 2.342 14.116 9.856 14.116 18.753m-.479 4.315c-1.966 8.695-9.745 15.195-19.03 15.195m-4.854-.61c-8.423-2.159-14.656-9.807-14.656-18.9m.48-4.314c1.966-8.695 9.744-15.195 19.03-15.195m0 33.193v7.316m-13.1-7.9 1.674-1.674m-2.258-11.426h-7.316m7.9-13.099 1.674 1.674m11.426-9.575v7.317m11.425 2.258 1.674-1.674m7.901 13.099h-7.316M44.06 43.928l1.674 1.674"
                                            fill="none" stroke-width="2"></path>
                                        <circle cx="32.635" cy="32.502" r="26" fill="none" stroke-width="2"></circle>
                                        <path
                                            d="M37.039 34.711a2.369 2.369 0 0 1 1.652 2.01l.214 2a2.177 2.177 0 0 1-2.167 2.412h-.001c-5.92 0-10.727-4.807-10.727-10.728 0-1.799.444-3.495 1.228-4.985a2.779 2.779 0 0 1 2.365-1.44c.457-.051.973-.064 1.467-.077a1.956 1.956 0 0 1 2.004 2.038l-.17 4.093a1.522 1.522 0 0 1-.934 1.34l-1.584.66a6.562 6.562 0 0 0 2.251 3.485l1.456-1.725 2.946.917z"
                                            fill="none" stroke-width="2"></path>
                                    </svg>
                                @endif
                                <h4 class="font-bold text-gray-900 text-xl font-lato">
                                    {{ $cmsSection['service_Card_3']->title ?? '24/7 Support' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="relative w-full h-[800px] mb-20">
        <img src="{{ $cmsSection['Area Guide']->background ? asset('storage/' . $cmsSection['Area Guide']->background) : asset('/images/45.jpg') }}"
            alt="Zante Island" class="absolute inset-0 w-full h-full object-cover">

        <div class="relative flex items-center justify-end h-full w-full bg-[rgba(0,0,0,0.4)]">
            <div class="max-w-lg bg-white p-8 md:p-16 rounded-3xl shadow-lg mr-[30px] ml-[30px] md:mr-[200px] md:ml-0">
                <div class="max-w-6xl mx-auto">
                    <p class="text-[#333333] font-semibold text-xs pl-16 font-lato">
                        @if(app()->getLocale() === 'en')
                            {{ $cmsSection['Area Guide']->meta ?? 'Explore' }}
                        @else
                            {{ __('messages.area_guide') }}
                        @endif
                    </p>
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-[1.5px] bg-primary-500"></div>
                        <h2 class="text-primary-500 font-bold !text-[27px] font-lato">
                            {{ $cmsSection['Area Guide']->subtitle ?? 'Area Guide' }}</h2>
                    </div>
                    <h1
                        class="text-[35px] md:text-[45px] tracking-[1px] !leading-[49px] font-extrabold text-[#272727] font-lato mt-2">
                        {{ $cmsSection['Area Guide']->title ?? 'Explore Kefalonia Island' }}</h1>
                    <div class="text-[16px] text-[#333333] font-[300] font-lato  !leading-[29px] ml-0 md:ml-20">
                        <p>{!! $cmsSection['Area Guide']->text ?? 'Breathtaking natural landscapes, seductive views, towering seaside cliffs in the North and West Coast, quaint villages, enticing beaches and vivid nightlife make every traveller fall in love with this paradise island!' !!}
                        </p>
                    </div>
                    <a href="{{route('kefalonia')}}"
                        class="relative inline-block px-[2px] py-[2px] rounded-full text-primary-500 font-lato bg-gradient-to-r from-primary-600 to-teal-400 ml-0 md:!ml-20 mt-12 ">
                        <span
                            class="font-bold block bg-white px-12 py-3 rounded-full text-center hover:bg-gradient-to-r hover:from-primary-600 hover:to-teal-400 hover:text-white">
                            {{ __('messages.learn_more') }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </section>


    <section>
        <style>
            .fade {
                animation: fadeEffect 1.5s ease-in-out;
            }

            @keyframes fadeEffect {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }
        </style>
        <div class="max-w-7xl mx-auto mb-8 p-4 lg:p-0">
            <p class="text-gray-700 font-md text-xs pl-20 font-lato">
                @if(app()->getLocale() === 'en')
                    {{ $cmsSection['Our Locations top']->meta ?? 'Popular Locations' }}
                @else
                    {{ __('messages.popular_locations') }}
                @endif
            </p>
            <div class="flex items-center gap-5">
                <div class="w-12 h-[1.5px] bg-primary-500"></div>
                <h2 class="text-primary-500 font-bold !text-[25px] font-lato">
                    {{ $cmsSection['Our Locations top']->subtitle ?? 'Places You Can Visit' }}</h2>
            </div>
            <h1 class="text-[44px] tracking-[1px] font-extrabold text-[#333333] font-lato -mt-2">
                {{ $cmsSection['Our Locations top']->title ?? 'Areas we deliver' }}</h1>
            <div class="text-[16px] text-[#333333] font-[300] font-lato !leading-[29px] ml-0 md:ml-20">
                <p class="">
                    {!! $cmsSection['Our Locations top']->text ?? 'Greekstone have an Airport Office as well as delivering to many<br> popular locations all over Kefalonia.' !!}
                </p>
            </div>
        </div>

        <div class="p-4 lg:p-0">
            <div class="max-w-7xl mx-auto rounded-3xl overflow-hidden flex flex-col lg:flex-row shadow-lg font-lato">
                <!-- Left Section -->
                <div
                    class="w-full lg:w-1/3 bg-primary-500 bg-gradient-to-b from-teal-400 to-primary-700 p-6 sm:p-10 text-white">
                    <div class="space-y-6">
                        @foreach($cmsLocations as $index => $location)
                            <div>
                                <h2 class="text-base sm:text-lg font-bold font-lato">
                                    <span class="text-lg sm:text-xl mr-2 sm:mr-4">{{ sprintf('%02d', $loop->iteration) }}</span>
                                    {{ $location->title ?? ' '}}
                                </h2>
                                <div class="text-sm mt-1 ml-10">
                                    <p>{!! $location->text ?? '' !!}</p>
                                </div>
                                <hr class="border-white mt-4">
                            </div>
                        @endforeach
                    </div>
                </div>

                @php
                    $locale = session('locale', 'en');

                    $heights = [
                        'el' => [
                            'base' => 'h-[350px]',
                            'sm' => 'sm:h-[600px]',
                            'lg' => 'lg:h-[910px]'
                        ],
                        'it' => [
                            'base' => 'h-[320px]',
                            'sm' => 'sm:h-[550px]',
                            'lg' => 'lg:h-[800px]'
                        ],
                        'en' => [
                            'base' => 'h-[300px]',
                            'sm' => 'sm:h-[500px]',
                            'lg' => 'lg:h-[760px]'
                        ]
                    ];

                    $currentHeights = $heights[$locale] ?? $heights['en'];

                    $baseHeight = $currentHeights['base'];
                    $smHeight = $currentHeights['sm'];
                    $lgHeight = $currentHeights['lg'];
                @endphp

                <div class="w-full lg:w-2/3 relative">
                    <div id="carousel" class="relative w-full {{ $baseHeight }} {{ $smHeight }} {{ $lgHeight }}">
                        @if($cmsLocations->isNotEmpty())
                            <img src="{{ $cmsLocations->first()->picture ? asset('storage/' . $cmsLocations->first()->picture) : asset('/images/cruseshipport.jpg') }}"
                                class="w-full h-full object-cover fade" id="carouselImage"
                                alt="{{ $cmsLocations->first()->title }}">
                        @else
                            <img src="{{ asset('/images/cruseshipport.jpg') }}" class="w-full h-full object-cover fade"
                                id="carouselImage" alt="Default Location">
                        @endif
                        <div class="absolute inset-0 bg-primary-300/30"></div>
                    </div>
                    <div class="max-w-sm absolute bottom-6 sm:bottom-10 left-4 sm:left-8 md:left-16 text-white"
                        id="contentSlider">
                        <div class="text-md sm:text-lg font-bold mb-1 sm:mb-2 font-lato" id="contentNumber">01</div>
                        <h3 class="text-xl sm:text-2xl font-bold font-lato" id="contentTitle">
                            {{ $cmsLocations->first()->title ?? '' }}
                        </h3>
                        <div class="text-sm sm:text-base mt-1 sm:mt-2 mb-2 sm:mb-4" id="contentText">
                            <p>
                                {!! $cmsLocations->first()->text ?? '' !!}
                            </p>
                        </div>

                        @php $locale = session('locale', 'en'); @endphp
                        <a href="{{ route('company') }}"
                            class="mt-4 px-4 sm:px-6 py-2 bg-white text-xs sm:text-sm text-primary-700 font-semibold rounded-full shadow-md hover:bg-[#36D2B6] hover:text-white">
                            {{ __('messages.learn_more') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            // Generate images and content arrays from CMS data
            const images = [
                @foreach($cmsLocations as $location)
                    "{{ $location->picture ? asset('storage/' . $location->picture) : asset('images/default.jpg') }}",
                @endforeach
                ];

            const contentData = [
                @foreach($cmsLocations as $location)
                        {
                        title: "{{ addslashes($location->title ?? '') }}",
                        text: "{{ addslashes(strip_tags($location->text ?? '')) }}",
                        link: "{{ $location->meta ?? route('company') }}",
                        buttonText: "{{ addslashes(__('messages.learn_more')) }}"
                    },
                @endforeach
                ];

            let index = 0;

            function changeSlide() {
                if (images.length === 0) return; // Safety check

                index = (index + 1) % images.length;

                const imgElement = document.getElementById("carouselImage");
                const numberElement = document.getElementById("contentNumber");
                const titleElement = document.getElementById("contentTitle");
                const textElement = document.getElementById("contentText");
                const linkElement = document.querySelector("#contentSlider a");

                imgElement.classList.remove("fade");
                numberElement.classList.remove("fade");
                titleElement.classList.remove("fade");
                textElement.classList.remove("fade");

                setTimeout(() => {
                    imgElement.src = images[index];
                    imgElement.alt = contentData[index].title;
                    numberElement.textContent = `${String(index + 1).padStart(2, '0')}`;
                    titleElement.textContent = contentData[index].title;
                    textElement.textContent = contentData[index].text;
                    linkElement.href = contentData[index].link;
                    linkElement.textContent = contentData[index].buttonText;

                    imgElement.classList.add("fade");
                    numberElement.classList.add("fade");
                    titleElement.classList.add("fade");
                    textElement.classList.add("fade");
                }, 1000);
            }

            // Only start carousel if there are multiple items
            if (images.length > 1) {
                setInterval(changeSlide, 3000);
            }
        </script>
    </section>

    <!-- FAQ Section -->
    <section class="max-w-5xl mx-auto p-8 md:p-20 pt-20">
        <div class="flex items-center gap-5">
            <div class="w-12 h-[1.5px] bg-primary-500"></div>
            <h2 class="text-primary-500 font-extrabold !text-[27px] font-lato">
                {{ $locale === 'el' ? 'Συχνές Ερωτήσεις' : ($cmsSection['faq_1_home']->meta ?? 'Faq') }}</h2>
        </div>
        <h1
            class="text-[38px] md:text-[43px] tracking-[1px] !leading-[49px] font-extrabold text-[#272727] font-lato mt-2 mb-8">
            {{ $cmsSection['faq_1_home']->title ?? 'Greekstone FAQ' }}</h1>

        <div class="space-y-4 font-lato">
            <!-- Question 1 -->
            <div class="bg-white rounded-xl shadow-md border border-gray-200">
                <button
                    class="flex items-center justify-between w-full px-6 py-4 text-left text-gray-900 focus:outline-none">
                    <span
                        class="text-lg font-semibold max-w-[85%] break-words">{{ $cmsSection['faq_1_home']->subtitle ?? 'I have a drivers license, but my country does not belong to the European Union. Can I drive in Greece?' }}</span>
                    <span class="flex items-center justify-center w-8 h-8 bg-primary-200 rounded-full shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m-8-8h16" />
                        </svg>
                    </span>
                </button>
                <div class="px-6 py-4 hidden">
                    <p class="text-[#333333] font-lato font-bold text-[14px] leading-[25px]">
                        {!! $cmsSection['faq_1_home']->text_en ?? 'In case  your national Drivers license was issued in the UK, or in the USA, or in Australia or in Canada or in Gibraltar and your drivers licenses document is written in English, yes you can drive in Greece with using your National D.L.<br><br>If your country does not belong to the European Union or your Drivers license was issued in a country other than those mentioned above, you must present an International Driving Permit along with the original license of your country.' !!}
                    </p>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="bg-white rounded-xl shadow-md border border-gray-200">
                <button
                    class="flex items-center justify-between w-full px-6 py-4 text-left text-gray-900 focus:outline-none">
                    <span
                        class="text-lg font-semibold max-w-[85%] break-words">{{ $cmsSection['faq_2_home']->subtitle ?? 'I am over 21 years old and I have a driving license for more than 12 months. Can I rent one of your cars?' }}</span>
                    <span class="flex items-center justify-center w-8 h-8 bg-primary-200 rounded-full shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m-8-8h16" />
                        </svg>
                    </span>
                </button>
                <div class="px-6 py-4 hidden">
                    <p class="text-[#333333] font-lato font-bold text-[14px] leading-[25px]">
                        {!! $cmsSection['faq_2_home']->text ?? 'Yes! You can hire a car from us, class A2, B or C.' !!}</p>
                </div>
            </div>

            <!-- Question 3 -->
            <div class="bg-white rounded-xl shadow-md border border-gray-200">
                <button
                    class="flex items-center justify-between w-full px-6 py-4 text-left text-gray-900 focus:outline-none">
                    <span
                        class="text-lg font-semibold max-w-[85%] break-words">{{ $cmsSection['faq_3_home']->subtitle ?? 'I want to use my credit card for the rental of the vehicle  from "Greekstones". Will any additional  amount have to be blocked on my credit card as a guarantee for the car hire?' }}</span>
                    <span class="flex items-center justify-center w-8 h-8 bg-primary-200 rounded-full shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m-8-8h16" />
                        </svg>
                    </span>
                </button>
                <div class="px-6 py-4 hidden">
                    <p class="text-[#333333] font-lato font-bold text-[14px] leading-[25px]">
                        {!! $cmsSection['faq_3_home']->text_en ?? 'No. You will only be charged the agreed amount for the car hire .All of our packages provide full insurance cover from the first € (no excess), therefore no guarantee is required.' !!}
                    </p>
                </div>
            </div>

            <!-- Question 4 -->
            <div class="bg-white rounded-xl shadow-md border border-gray-200">
                <button
                    class="flex items-center justify-between w-full px-6 py-4 text-left text-gray-900 focus:outline-none">
                    <span
                        class="text-lg font-semibold max-w-[85%] break-words">{{ $cmsSection['faq_4_home']->subtitle ?? 'Can I pay for my car hire in cash upon delivery of the vehicle?' }}</span>
                    <span class="flex items-center justify-center w-8 h-8 bg-primary-200 rounded-full shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m-8-8h16" />
                        </svg>
                    </span>
                </button>
                <div class="px-6 py-4 hidden">
                    <p class="text-[#333333] font-lato font-bold text-[14px] leading-[25px]">
                        {!! $cmsSection['faq_4_home']->text ?? 'Yes, you can.' !!}</p>
                </div>
            </div>

            <!-- Question 5 -->
            <div class="bg-white rounded-xl shadow-md border border-gray-200">
                <button
                    class="flex items-center justify-between w-full px-6 py-4 text-left text-gray-900 rounded-lg focus:outline-none">
                    <span
                        class="text-lg font-semibold max-w-[85%] break-words">{{ $cmsSection['faq_5_home']->subtitle ?? 'Can I pay for the car hire by Debit Card?' }}</span>
                    <span class="flex items-center justify-center w-8 h-8 bg-primary-200 rounded-full shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary-500" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m-8-8h16" />
                        </svg>
                    </span>
                </button>
                <div class="px-6 py-4 hidden">
                    <p class="text-[#333333] font-lato font-bold text-[14px] leading-[25px]">
                        {!! $cmsSection['faq_5_home']->text ?? 'Yes! You can pay by Debit card. However, if delivery of the vehicle is made outside our offices, a prerequisite is that you must notify us in advance.' !!}
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-10 flex justify-center">
            <a href="{{ route('showcmscontent', ['key' => 'faq'])}}"
                class="relative inline-block px-[2px] py-[2px] rounded-full text-primary-500 font-lato bg-gradient-to-r from-primary-600 to-teal-400">
                <span
                    class="font-bold block bg-white px-12 py-3 rounded-full text-center hover:bg-gradient-to-r hover:from-primary-600 hover:to-teal-400 hover:text-white">
                    {{ __('messages.learn_more') }}
                </span>
            </a>
        </div>
    </section>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('button').forEach(button => {
                button.addEventListener('click', () => {
                    const answer = button.nextElementSibling;
                    const icon = button.querySelector('svg path');

                    if (!answer || !icon) return;

                    if (answer.classList.contains('hidden')) {
                        answer.classList.remove('hidden');
                        icon.setAttribute("d", "M5 12h14"); // Minus icon path
                    } else {
                        answer.classList.add('hidden');
                        icon.setAttribute("d", "M12 4v16m-8-8h16"); // Plus icon path
                    }
                });
            });
        });
    </script>



    <section>
        <div class="flex justify-center items-center pb-20">
            <div
                class="bg-white rounded-3xl shadow-[0_3px_32px_#C0D1F6] p-8 max-w-4xl flex flex-col md:flex-row items-center space-y-6 md:space-y-0 md:space-x-10 relative overflow-hidden">
                <!-- Decorative Elements -->
                <div
                    class="absolute top-0 left-0 w-24 h-24 bg-primary-500 opacity-10 rounded-full transform -translate-x-10 -translate-y-10">
                </div>
                <div
                    class="absolute bottom-0 right-0 w-32 h-32 bg-yellow-400 opacity-10 rounded-full transform translate-x-10 translate-y-10">
                </div>

                <!-- Left Section: Review Content -->
                <div class="flex-1 relative z-10">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-[1.5px] bg-primary-500"></div>
                        <h2 class="text-primary-500 font-bold !text-[25px] font-lato">
                            {{ $locale === 'el' ? 'Εμπειρίες' : ($cmsSection['review']->meta ?? 'Experiences') }}</h2>
                    </div>
                    <h2 class="text-4xl font-extrabold text-gray-900 mt-2 font-lato">
                        {{ $cmsSection['review']->title ?? 'What Our Customers Say' }}</h2>
                    <div class="bg-blue-100 rounded-xl p-6 mt-6 border-l-4 border-blue-500 shadow-md">
                        <p class="text-gray-700 italic leading-relaxed">
                            {!! $cmsSection['review']->text ?? '“Greekstone has provided excellent service every time. Their full comprehensive cover is exactly what we needed. We’ve been renting from them since 1996, and they’ve never disappointed!”' !!}
                        </p>
                        <p class="mt-4 text-blue-800 font-bold">{{ $cmsSection['review']->subtitle ?? 'John Doe' }}<span
                                class="text-gray-500">— Facebook</span></p>
                        <span class="text-orange-400 text-lg">★★★★★</span>
                    </div>
                </div>

                <!-- Right Section: Image & Ratings -->
                <div
                    class="relative w-48 h-48 flex-shrink-0 rounded-full overflow-hidden shadow-lg border-4 border-blue-200 transform hover:scale-105 transition-transform">
                    <img src="{{ $cmsSection['review']->picture ? asset('storage/' . $cmsSection['review']->picture) : asset('/images/review.jpg') }}"
                        alt="Customer Review" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

    </section>

@endsection