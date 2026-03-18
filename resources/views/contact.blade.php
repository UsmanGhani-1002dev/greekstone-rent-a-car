@extends('layouts.app')

@section('content')

@section('title', 'Contact')

<!-- Hero Section -->
<section class="relative bg-cover bg-center" style="background-image: url('/images/aboutus.jpg');">
    <div class="absolute inset-0 "></div>
  
    <!-- Breadcrumbs -->
    <div class="container mx-auto px-4 py-4 relative z-10">
      <nav class="text-white text-sm mb-4">
        <ol class="flex space-x-2">
          <li><a href="#" class="text-black hover:text-gray-600">{{ __('messages.home') }}</a></li>
          <li class="text-gray-500">/</li>
          <li class="text-primary-500 font-bold">{{ __('messages.Contact') }}</li>
        </ol>
      </nav>
    </div>
  
    <!-- Hero Content -->
    <div class="container mx-auto px-4 py-20 relative z-10">
      <h1 class="text-5xl md:text-6xl font-bold text-primary-500 mb-4">{{ $cmsSections->title ?? 'Contact Us' }}</h1>
      <p class="text-lg font-medium md:text-xl text-gray-700 mb-8 font-maven">
        {{ $cmsSections->subtitle ?? 'You can fill in your details and your message in the contact form <br>and will contact you as soon as possible.' }}
      </p>
    </div>
</section>

<div class="container mx-auto my-20">
    <div class="flex flex-col md:flex-row justify-center">
        <!-- Contact Form -->

        <div class="bg-gray-200 p-8 rounded-lg shadow-lg w-full md:w-1/2">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mt-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            <h1 class="text-2xl font-semibold text-gray-800 mb-4">{{ __('messages.contact_form') }}</h1>
            <p class="text-gray-600 mb-4">{!! __('messages.mandatory_fields') !!}</p>
            <form action="{{ route('contact_form.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="ContactName" class="block text-gray-700 font-medium">{{ __('messages.name') }} *</label>
                    <input type="text" id="ContactName" name="dataContactname" value="{{ old('dataContactname') }}" class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('dataContactname')
                    <div class="text-sm font-semibold text-red-600">{{ 'The Name Field is empty' }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="ContactSurname" class="block text-gray-700 font-medium">{{ __('messages.surname') }} *</label>
                    <input type="text" id="ContactSurname" name="dataContactsurname" value="{{ old('dataContactsurname') }}" class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('dataContactsurname')
                    <div class="text-sm font-semibold text-red-600">{{ 'The Surname Field is empty' }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="ContactAddress" class="block text-gray-700 font-medium">{{ __('messages.address') }}</label>
                    <input type="text" id="ContactAddress" name="dataContactaddress" value="{{ old('dataContactaddress') }}" class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label for="ContactTown" class="block text-gray-700 font-medium">{{ __('messages.town') }}</label>
                    <input type="text" id="ContactTown" name="dataContacttown" value="{{ old('dataContacttown') }}" class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label for="ContactZip" class="block text-gray-700 font-medium">{{ __('messages.zip') }}</label>
                    <input type="text" id="ContactZip" name="dataContactzip" value="{{ old('dataContactzip') }}" class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label for="ContactCountry" class="block text-gray-700 font-medium">{{ __('messages.state_country') }}</label>
                    <input type="text" id="ContactCountry" name="dataContactcountry" value="{{ old('dataContactcountry') }}" class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label for="ContactPhone" class="block text-gray-700 font-medium">{{ __('messages.phone') }} *</label>
                    <input type="tel" id="ContactPhone" name="dataContactphone" value="{{ old('dataContactphone') }}" class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('dataContactphone')
                    <div class="text-sm font-semibold text-red-600">{{ 'The Phone Field is empty' }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="ContactSenderEmail" class="block text-gray-700 font-medium">{{ __('messages.email') }} *</label>
                    <input type="email" id="ContactSenderEmail" name="dataContactsender_email" value="{{ old('dataContactsender_email') }}" class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('dataContactsender_email')
                    <div class="text-sm font-semibold text-red-600">{{'The Email Field is empty' }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="ContactMessage" class="block text-gray-700 font-medium">{{ __('messages.message') }} *</label>
                    <textarea id="ContactMessage" name="dataContactmessage" rows="4" class="w-full px-4 py-2 mt-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('dataContactmessage') }}</textarea>
                    @error('dataContactmessage')
                    <div class="text-sm font-semibold text-red-600">{{ 'The Message Field is empty' }}</div>
                    @enderror
                </div>

                <!-- reCAPTCHA placeholder -->
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">{{ __('messages.recaptcha') }} *</label>
                    <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                    @error('g-recaptcha-response')
                        <div class="text-sm font-semibold text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Add this script right before the closing </body> tag -->
                <script src="https://www.google.com/recaptcha/api.js" async defer></script>

                <div class="text-center">
                    <button type="submit" class="bg-primary-500 w-full text-white font-medium py-2 px-6 rounded-lg hover:bg-primary-600 focus:ring-2 focus:ring-primary-500">{{ __('messages.send') }}</button>
                </div>
            </form>
        </div>

        <!-- Contact Information Section -->
        <div class="w-full md:w-1/3 md:ml-6 ml-0 font-maven">
            <div class="shadow-lg rounded-lg bg-white p-8">
                <h2 class="text-xl font-semibold text-primary-500 pb-4">{{ __('messages.alternatively_you_can:') }}</h2>
                @if (!empty($cmsSections->text))
                <div class="leading-[50px]">
                    {!! $cmsSections->text !!}
                </div>
                @else
                    <div class="space-y-6">
                    <p class="mt-4 text-gray-900 font-semibold">a) Call us at the following numbers:</p>
                    <ul class="list-none mt-2 text-gray-900 space-y-6">
                        <li><b>Main Office:</b> +30 2671042201</li>
                        <li><b>Skala Office:</b> +30 2671083011</li>
                        <li><b>Mobile phone:</b> +30 6942981890</li>
                    </ul>
                    <p class="mt-4 text-gray-900 font-semibold">c) Send us an email at:</p>
                    <a href="mailto:info@greekstones-rentacar.com"><p class="text-blue-500 mt-4 font-semibold">info@greekstones-rentacar.com</p></a>
                    </div>
                @endif   
                
                <p class="mt-10 text-gray-700 font-semibold">
                    <a href="javascript:void(0);" id="lassi" class="hover:text-blue-500 hover:underline text-blue-600">SVORONATA</a> 
                    <a href="javascript:void(0);" id="skala" class="hover:text-blue-500 hover:underline text-blue-600">SKALA</a>
                </p> 
                
                <style>
                    #map {
                        height: 500px;
                        width: 100%;
                    }
                </style>
                <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
                <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzLVwkGttPPx4jBYc-hMu-txDxP584W30"></script>
                
                 <div class="mt-4" id="map"></div>

                    <script type="text/javascript">
                        var map;
                        var initcenter, mainpoint, point0, point1, initzoom;

                        @if(isset($mapSettings['latitude_map_center']) && isset($mapSettings['longitude_map_center']))
                            initcenter = new google.maps.LatLng({{ $mapSettings['latitude_map_center'] }}, {{ $mapSettings['longitude_map_center'] }});
                        @else
                            initcenter = new google.maps.LatLng(38.26, 20.65); // default fallback
                        @endif

                        mainpoint = initcenter;

                        @if(isset($mapSettings['svoronata_latitude']) && isset($mapSettings['svoronata_longitude']))
                            point0 = new google.maps.LatLng({{ $mapSettings['svoronata_latitude'] }}, {{ $mapSettings['svoronata_longitude'] }});
                        @else
                            point0 = new google.maps.LatLng(38.1112, 20.5248); // default
                        @endif

                        @if(isset($mapSettings['latitude_ladder']) && isset($mapSettings['longitude_ladder']))
                            point1 = new google.maps.LatLng({{ $mapSettings['latitude_ladder'] }}, {{ $mapSettings['longitude_ladder'] }});
                        @else
                            point1 = new google.maps.LatLng(38.073745, 20.797868); // default
                        @endif

                        @if(isset($mapSettings['initial_zoom']))
                            initzoom = {{ $mapSettings['initial_zoom'] }};
                        @else
                            initzoom = 10;
                        @endif
                
                        function HomeControl(controlDiv, map) {
                            controlDiv.style.padding = '5px';
                
                            var controlUI = document.createElement('DIV');
                            controlUI.style.backgroundColor = 'white';
                            controlUI.style.borderStyle = 'solid';
                            controlUI.style.borderWidth = '2px';
                            controlUI.style.cursor = 'pointer';
                            controlUI.style.textAlign = 'center';
                            controlUI.title = 'Click to reset the map';
                            controlDiv.appendChild(controlUI);
                
                            var controlText = document.createElement('DIV');
                            controlText.style.fontFamily = 'Arial,sans-serif';
                            controlText.style.fontSize = '12px';
                            controlText.style.padding = '4px';
                            controlText.innerHTML = '<b>Reset Map</b>';
                            controlUI.appendChild(controlText);
                
                            google.maps.event.addDomListener(controlUI, 'click', function() {
                                map.setCenter(initcenter);
                                map.setZoom(initzoom);
                            });
                        }
                
                        function myzoom(place, placezoom) {
                            map.panTo(place);
                            map.setZoom(placezoom || 12);
                        }
                
                        function initialize() {
                            var myOptions = {
                                zoom: initzoom,
                                center: initcenter,
                                mapTypeControlOptions: {
                                    mapTypeIds: [google.maps.MapTypeId.ROADMAP, google.maps.MapTypeId.SATELLITE]
                                },
                                mapTypeId: google.maps.MapTypeId.ROADMAP
                            };
                
                            map = new google.maps.Map(document.getElementById("map"), myOptions);
                
                            var homeControlDiv = document.createElement('DIV');
                            new HomeControl(homeControlDiv, map);
                            homeControlDiv.index = 1;
                            map.controls[google.maps.ControlPosition.TOP_RIGHT].push(homeControlDiv);
                
                            var markerIcon = "{{ asset('/public/images/down.png') }}";

                            var mymarkers = [
                                ['Svoronata', point0, '<div style="line-height:1.2;height:80px;overflow:auto;"><strong><span style="color:#2188C2;">Svoronata</span></strong><br><span style="font-size:11px;">Tel: +30 2671042201</span></div>', markerIcon, 14],
                                ['Skala', point1, '<div style="line-height:1.2;height:80px;overflow:auto;"><strong><span style="color:#2188C2;">Skala</span></strong><br><span style="font-size:11px;">Tel: +30 26710 83011</span></div>', markerIcon, 14]
                            ];
                
                            for (var i = 0; i < mymarkers.length; i++) {
                                var title = mymarkers[i][0];
                                var location = mymarkers[i][1];
                                var content = mymarkers[i][2];
                                var icon = mymarkers[i][3];
                                var zoomLevel = mymarkers[i][4];
                
                                var marker = new google.maps.Marker({
                                    position: location,
                                    map: map,
                                    title: title,
                                    icon: icon
                                });
                
                                attachInfoWindow(marker, content, location, zoomLevel);
                            }
                        }
                
                        function attachInfoWindow(marker, content, location, zoomLevel) {
                            var infowindow = new google.maps.InfoWindow({
                                content: content
                            });
                
                            google.maps.event.addListener(marker, 'mouseover', function () {
                                infowindow.open(map, marker);
                            });
                
                            google.maps.event.addListener(marker, 'mouseout', function () {
                                infowindow.close(map, marker);
                            });
                
                            google.maps.event.addListener(marker, 'click', function () {
                                map.setZoom(zoomLevel);
                                map.panTo(location);
                            });
                        }
                
                        $(document).ready(function () {
                            initialize();
                
                            $('#lassi').click(function () {
                                myzoom(point0, 14); // Svoronata
                            });
                
                            $('#skala').click(function () {
                                myzoom(point1, 14); // Skala
                            });
                        });
                    </script>
            </div>
        </div>
    </div>
</div>

@endsection