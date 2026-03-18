{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>
        @hasSection('title')
            @yield('title') – Greekstone Rent a Car
        @else
            Greekstone Rent a Car
        @endif
    </title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Include your compiled Tailwind CSS -->
   <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('dist/output.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Maven+Pro:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('/public/images/favicon.ico') }}">
      <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body class="bg-white text-gray-800">

    {{-- Authenticated User Top Bar --}}
    @auth
    @if(auth()->user()->groups->contains('name', 'Site Administrators'))
    <div class="bg-[#022a7d] text-white px-4 py-2 shadow-lg sticky top-0 z-[100]">
        <div class="flex justify-between items-center">
            {{-- Navigation with Home Icon and Links --}}
            <div class="flex items-center space-x-4 flex-wrap">
                <a href="{{ route('home') }}" class="text-white hover:text-gray-300">
                    <img src="{{ asset('public/images/home.png') }}" alt="Home" class="h-5 w-5 inline-block">
                </a>

                <div class="relative group">
                    <a href="{{ route('car_listing') }}" class="text-gray-200 hover:text-white text-sm font-semibold py-2 font-maven">Management</a>
                    <div class="absolute hidden group-hover:block bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-40 left-0">
                        <a href="{{ route('car_listing') }}" class="block px-4 py-1 hover:bg-gray-600 text-xs font-semibold font-maven">Cars</a>
                        <a href="{{ route('car_category') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Cars Categories</a>
                        <a href="{{ route('features_listing') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Extras</a>
                        <a href="{{ route('location.index') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Location</a>
                        <a href="{{ route('season_lisitng') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Periods</a>
                        <a href="{{ route('discount_index') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Discount Codes</a>
                        <a href="{{ route('banner_listing') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Banners</a>
                        <a href="{{ route('cmsinfo_lisitng') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Static Texts</a>
                        <a href="{{ route('cmsuploads_listing') }}" class="block px-4 pb-4 pt-1 hover:bg-gray-600 text-sm font-semibold font-maven">Images/Files</a>
                    </div>
                </div>
                <div class="relative group">
                    <a href="#" class="text-gray-200 hover:text-white text-sm font-semibold py-2 font-maven">Reservation</a>
                    <div class="absolute hidden group-hover:block bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-40 left-0">
                        <a href="{{ route('awaiting_approval.index') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Awaiting Approvals</a>
                        <a href="{{ route('bookingindex') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Reservations</a>
                        <a href="{{ route('paymentindex') }}" class="block px-4 pt-1 pb-4 hover:bg-gray-600 text-sm font-semibold font-maven">Payments</a>
                    </div>
                </div>
                <div class="relative group">
                    <a href="#" class="text-gray-200 hover:text-white text-sm font-semibold py-2 font-maven">Information</a>
                    <div class="absolute hidden group-hover:block bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-40 left-0">           
                        <a href="{{ route('pricing_list') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Price List</a>
                        <a href="{{ route('contact_index') }}" class="block px-4 pt-1 pb-4 hover:bg-gray-600 text-sm font-semibold font-maven">Communication</a>
                    </div>
                </div>
                <div class="relative group">
                    <a href="#" class="text-gray-200 hover:text-white text-sm font-semibold py-2 font-maven">Access</a>
                    <div class="absolute hidden group-hover:block bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-40 left-0">
                        <a href="{{ route('cmsuser_index') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Users</a>
                        <a href="{{ route('roles.index') }}" class="block px-4 pt-1 pb-4 hover:bg-gray-600 text-sm font-semibold font-maven">Groups</a>
                    </div>
                </div>
                <div class="relative group">
                    <a href="#" class="text-gray-200 hover:text-white text-sm font-semibold py-2 font-maven">Tools</a>
                    <div class="absolute hidden group-hover:block bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-40 left-0">
                        <a href="{{ route('cmsMenu.index') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Edit Menu</a>
                        <a href="{{ route('admin.setting.logs') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">System Logs</a>
                        <a href="{{ route('clear.cache') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Clear Cache</a>
                        <a href="/cms/main/phpinfo" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Php Info</a>
                    </div>
                </div>

                <div class="relative group">
                    <a href="#" class="text-gray-200 hover:text-white text-sm font-semibold py-2 font-maven">Setting</a>
                    <div class="absolute hidden group-hover:block bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-40 left-0">
                        <a href="{{ route('admin.settings.index') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">General(el)</a>
                        <a href="{{ route('admin.settings.general_en') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">General</a>
                        <a href="{{ route('admin.settings.map') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Google Maps</a>
                        <a href="{{ route('admin.settings.functions') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Functions</a>
                        <a href="{{ route('admin.settings.application') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">Application</a>
                        <a href="{{ route('admin.settings.cardlink') }}" class="block px-4 py-1 hover:bg-gray-600 text-sm font-semibold font-maven">CardLink</a>
                    </div>
                </div>
            </div>


            <style>
                @media (max-width:600px){
                    .logoutdesk{
                        display:none;
                    }
                }
            </style>

            {{-- Logout Link with Icon --}}
            <div class="flex items-center space-x-2 logoutdesk">
                <img src="{{ asset('public/images/exit.png') }}" alt="Logout Icon" class="h-4 w-4">
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="hover:underline text-sm font-semibold">
                        Disconnection
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif
    @endauth

    {{-- Top Header --}}
    <div>
         <style>
                @keyframes gradientMove {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            .animate-gradient {
                background: linear-gradient(90deg, white, #4cccdd, #00abbd); /* 90deg makes the gradient go from left to right */
                background-size: 100% 200%;
                animation: gradientMove 6s ease infinite;
            }

        </style>
       <header id="header" class="bg-gradient-to-r from-white to-[#0097a7] fixed z-40 w-full animate-gradient">
        <div class="mx-auto w-[90%] max-w-[1600px] flex justify-between items-center py-5">
            <!-- Logo Section -->
            <div class="flex items-center">
                <a href="{{ route('home') }}">
                    <img 
                        src="{{ isset($logoPath) && $logoPath ? asset('storage/app/public/' . $logoPath) : asset('public/images/logo.png') }}" 
                        alt="Company Logo" 
                        class="w-[{{ isset($logoWidth) && is_numeric($logoWidth) ? $logoWidth : 200 }}px max-sm:w-64 h-auto">
                </a>
            </div>
            
            {{-- Dynamic Menu --}}
            <!--@php-->
            <!--    function renderCmsMenu($menus, $parentId = null)-->
            <!--    {-->
            <!--        // Filter menus based on parent_id-->
            <!--        $filtered = $menus->where('parent_id', $parentId);-->
            <!--        if ($filtered->isEmpty()) return;-->

            <!--        // Start a basic unordered list-->
            <!--        echo '<ul class="flex space-x-6 font-lato">'; -->

            <!--        foreach ($filtered as $menu) {-->
            <!--            // Determine URL-->
            <!--            $url = !empty($menu->link) ? $menu->link : ($menu->info_key ? url('/cms/' . $menu->info_key) : '#');-->
                        
            <!--            // Check if the current route is active-->
            <!--            $isActive = request()->is('*' . basename($url) . '*') ? 'text-primary-500' : 'text-gray-100';-->

            <!--            // Render the menu item-->
            <!--            echo '<li class="text-sm font-semibold">';-->
            <!--            echo '<a href="' . $url . '" class="' . $isActive . ' hover:text-primary-500">';-->
            <!--            echo e($menu->{'name_' . app()->getLocale()} ?? $menu->name_en);-->
            <!--            echo '</a>';-->

            <!--            // Recursive call for child menus-->
            <!--            renderCmsMenu($menus, $menu->id);-->
            <!--            echo '</li>';-->
            <!--        }-->
            <!--        echo '</ul>';-->
            <!--    }-->
            <!--@endphp-->
            <!--<div class="hidden lg:flex items-center space-x-6 font-lato">-->
            <!--    <div class="cms-menu">-->
            <!--            {!! renderCmsMenu($cmsMenus) !!}-->
            <!--    </div>-->
                <!-- Language Dropdown -->
            <!--    <div class="relative">-->
            <!--        <div>-->
                        <!-- Language Button -->
            <!--        <button type="button" class="inline-flex justify-center items-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="language-menu-button">-->
            <!--            @if(app()->getLocale() == 'en')-->
            <!--                <img src="/images/english_flag.png" alt="English" class="w-6 h-4 mr-2" />-->
            <!--            @elseif(app()->getLocale() == 'el')-->
            <!--                <img src="/images/greek_flag.jpg" alt="Greek" class="w-6 h-4 mr-2" />-->
            <!--            @elseif(app()->getLocale() == 'it')-->
            <!--                <img src="/images/flag_italy.png" alt="Italian" class="w-6 h-4 mr-2" />-->
            <!--            @endif-->
                        <!-- Arrow -->
            <!--            <svg class="-mr-1 ml-2 h-5 w-5 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" id="dropdown-arrow">-->
            <!--                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />-->
            <!--            </svg>-->
            <!--        </button>-->

            <!--        </div>-->

                    <!-- Dropdown Menu -->
            <!--        <div class="hidden origin-top-right absolute right-0 mt-2 w-24 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-10" id="language-menu" role="menu" aria-orientation="vertical" aria-labelledby="language-menu-button">-->
            <!--            <div class="py-1" role="none">-->
                            <!-- English Option -->
            <!--                <a href="{{ url('lang/en') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ app()->getLocale() == 'en' ? 'bg-gray-50' : '' }}" role="menuitem">-->
            <!--                    <img src="/images/english_flag.png" alt="English" class="w-6 h-4 mr-3" />-->
            <!--                    @if(app()->getLocale() == 'en')-->
            <!--                        <svg class="ml-auto h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">-->
            <!--                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />-->
            <!--                        </svg>-->
            <!--                    @endif-->
            <!--                </a>-->
                            <!-- Greek Option -->
            <!--                <a href="{{ url('lang/el') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ app()->getLocale() == 'el' ? 'bg-gray-50' : '' }}" role="menuitem">-->
            <!--                    <img src="/images/greek_flag.jpg" alt="Greek" class="w-6 h-4 mr-3" />-->
            <!--                    @if(app()->getLocale() == 'el')-->
            <!--                        <svg class="ml-auto h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">-->
            <!--                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />-->
            <!--                        </svg>-->
            <!--                    @endif-->
            <!--                </a>-->
                            <!-- Italian -->
            <!--                <a href="{{ url('lang/it') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ app()->getLocale() == 'it' ? 'bg-gray-50' : '' }}">-->
            <!--                    <img src="/images/flag_italy.png" alt="Italian" class="w-6 h-4 mr-3" />-->
            <!--                    @if(app()->getLocale() == 'it')-->
            <!--                        <svg class="ml-auto h-4 w-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">-->
            <!--                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>-->
            <!--                        </svg>-->
            <!--                    @endif-->
            <!--                </a>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->

            <!--    <script>-->
            <!--        const menuButton = document.getElementById('language-menu-button');-->
            <!--        const menu = document.getElementById('language-menu');-->
            <!--        const dropdownArrow = document.getElementById('dropdown-arrow');-->

            <!--        menuButton.addEventListener('click', function() {-->
            <!--            const isOpen = !menu.classList.contains('hidden');-->
                        
            <!--            if (isOpen) {-->
            <!--                menu.classList.add('hidden');-->
            <!--                dropdownArrow.style.transform = 'rotate(0deg)';-->
            <!--            } else {-->
            <!--                menu.classList.remove('hidden');-->
            <!--                dropdownArrow.style.transform = 'rotate(180deg)';-->
            <!--            }-->
            <!--        });-->

            <!--        document.addEventListener('click', function(e) {-->
            <!--            if (!menuButton.contains(e.target) && !menu.contains(e.target)) {-->
            <!--                menu.classList.add('hidden');-->
            <!--                dropdownArrow.style.transform = 'rotate(0deg)';-->
            <!--            }-->
            <!--        });-->
            <!--    </script>-->
            <!--</div>-->

            <!-- Navigation Menu and Actions Section -->
            <div class="flex items-center">
                <!-- Navigation Menu -->
                <nav id="nav-menu" class="hidden lg:flex space-x-6 items-center font-lato">
                    <a href="{{ route('company') }}" class="text-gray-100 {{ Request::is('company') ? 'text-primary-500' : 'hover:text-primary-500' }} text-sm font-semibold">{{ __('messages.About us') }}</a>
                    <a href="{{ route('kefalonia') }}" class="text-gray-100 {{ Request::routeIs('kefalonia') ? 'text-primary-500' : 'hover:text-primary-500' }} text-sm font-semibold">{{ __('messages.Kefalonia') }}</a>
                    <a href="{{ route('booking.form') }}" class="text-gray-100 {{ Request::routeIs('booking.form') ? 'text-primary-500' : 'hover:text-primary-500' }} text-sm font-semibold">{{ __('messages.Reservations') }}</a>
                    <a href="{{ route('filter_cars') }}" class="text-gray-100 {{ Request::routeIs('filter_cars') ? 'text-primary-500' : 'hover:text-primary-500' }} text-sm font-semibold">{{ __('messages.Fleet') }}</a>
                    <a href="{{ route('specialoffers') }}" class="text-gray-100 {{ Request::routeIs('specialoffers') ? 'text-primary-500' : 'hover:text-primary-500' }} text-sm font-semibold">{{ __('messages.Special Offers') }}</a>
                    <a href="{{ route('termandconditions') }}" class="text-gray-100 {{ Request::routeIs('termandconditions') ? 'text-primary-500' : 'hover:text-primary-500' }} text-sm font-semibold">{{ __('messages.Terms & Conditions') }}</a>
                    <a href="{{ route('contact_form') }}" class="text-gray-100 {{ Request::routeIs('contact_form') ? 'text-primary-500' : 'hover:text-primary-500' }} text-sm font-semibold">{{ __('messages.Contact') }}</a>
                    <a href="{{ route('showcmscontent', ['key' => 'faq']) }}" class="text-gray-100 {{ Request::routeIs('showcmscontent') ? 'text-primary-500' : 'hover:text-primary-500' }} text-sm font-semibold">{{ __('messages.FAQ') }}</a>
                    <!-- Booking Search -->
                    <a href="{{ route('searchBookingForm') }}"
                    class="flex items-center gap-1 text-gray-100 {{ Request::routeIs('searchBookingForm') ? 'text-primary-500' : 'hover:text-primary-500' }} text-sm font-semibold"
                    aria-label="Search your reservation">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1011 18.5a7.5 7.5 0 005.65-2.85z" />
                        </svg>
                        {{ __('messages.Booking Search') }}
                    </a>
                    <!-- Language Dropdown -->
                    <div class="relative">
                        <div>
                        <button type="button" class="inline-flex justify-center items-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="language-menu-button">
                            @if(app()->getLocale() == 'en')
                                <img src="{{ asset('/public/images/english_flag.png') }}" alt="English" class="w-6 h-4 mr-2" />
                            @elseif(app()->getLocale() == 'el')
                                <img src="{{ asset('/public/images/greek_flag.jpg') }}" alt="Greek" class="w-6 h-4 mr-2" />
                            @elseif(app()->getLocale() == 'it')
                                <img src="{{ asset('/public/images/Flag_Italy.png') }}" alt="Greek" class="w-6 h-4 mr-2" />
                            @endif
                            <!-- Arrow -->
                            <svg class="-mr-1 ml-2 h-5 w-5 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" id="dropdown-arrow">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>

                        </div>

                        <!-- Dropdown Menu -->
                        <div class="hidden origin-top-right absolute right-0 mt-2 w-24 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-10" id="language-menu" role="menu" aria-orientation="vertical" aria-labelledby="language-menu-button">
                            <div class="py-1" role="none">
                                <!-- English Option -->
                                <a href="{{ url('lang/en') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ app()->getLocale() == 'en' ? 'bg-gray-50' : '' }}" role="menuitem">
                                    <img src="{{ asset('/public/images/english_flag.png') }}" alt="English" class="w-6 h-4 mr-3" />
                                    @if(app()->getLocale() == 'en')
                                        <svg class="ml-auto h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </a>
                                <!-- Greek Option -->
                                <a href="{{ url('lang/el') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ app()->getLocale() == 'el' ? 'bg-gray-50' : '' }}" role="menuitem">
                                    <img src="{{ asset('/public/images/greek_flag.jpg') }}" alt="Greek" class="w-6 h-4 mr-3" />
                                    @if(app()->getLocale() == 'el')
                                        <svg class="ml-auto h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </a>
                                <!-- Italian -->
                                <a href="{{ url('lang/it') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ app()->getLocale() == 'it' ? 'bg-gray-50' : '' }}" role="menuitem">
                                    <img src="{{ asset('/public/images/Flag_Italy.png') }}" alt="Italian" class="w-6 h-4 mr-3" />
                                    @if(app()->getLocale() == 'it')
                                        <svg class="ml-auto h-4 w-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </a>
                            </div>
                        </div>
                    </div>

                    <script>
                    // Toggle dropdown functionality
                    const menuButton = document.getElementById('language-menu-button');
                    const menu = document.getElementById('language-menu');
                    const dropdownArrow = document.getElementById('dropdown-arrow');

                    menuButton.addEventListener('click', function() {
                        const isOpen = !menu.classList.contains('hidden');
                        
                        if (isOpen) {
                            menu.classList.add('hidden');
                            dropdownArrow.style.transform = 'rotate(0deg)';
                        } else {
                            menu.classList.remove('hidden');
                            dropdownArrow.style.transform = 'rotate(180deg)';
                        }
                    });

                    // Close dropdown when clicking outside
                    document.addEventListener('click', function(e) {
                        if (!menuButton.contains(e.target) && !menu.contains(e.target)) {
                            menu.classList.add('hidden');
                            dropdownArrow.style.transform = 'rotate(0deg)';
                        }
                    });
                    </script>
                </nav>   
            </div>
            
            <button id="mobile-menu-btn" class="lg:hidden flex flex-col justify-center items-center w-8 h-8 relative focus:outline-none" aria-label="Toggle mobile menu">
                <span class="hamburger-line line1 w-6 h-0.5 bg-gray-100 block transition-all duration-300"></span>
                <span class="hamburger-line line2 w-6 h-0.5 bg-gray-100 block mt-1 transition-all duration-300"></span>
                <span class="hamburger-line line3 w-6 h-0.5 bg-gray-100 block mt-1 transition-all duration-300"></span>
            </button>
        </div>
    </header>
    
    <!-- Mobile Menu Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 z-30 overlay hidden lg:hidden"></div>

    <!-- Mobile Menu -->
    <nav id="mobile-menu" class="fixed top-0 left-0 h-full w-80 max-w-[85vw] bg-white shadow-2xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out lg:hidden">
        <div class="flex flex-col h-full">
            <!-- Mobile Menu Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <img 
                    src="{{ isset($logoPath) && $logoPath ? asset('storage/app/public/' . $logoPath) : asset('public/images/logo.png') }}" 
                    alt="Company Logo" 
                    class="w-[200px] h-auto">
                <button id="mobile-close-btn" class="p-2 rounded-full hover:bg-gray-100 focus:outline-none" aria-label="Close mobile menu">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu Items -->
            <div class="flex-1 overflow-y-auto py-6">
                
                <div class="px-6 py-4 flex items-center justify-center gap-4">
                    <a href="{{ url('lang/en') }}">
                        <img src="{{ asset('/public/images/english_flag.png') }}" alt="English" class="w-8 h-5 rounded shadow @if(app()->getLocale() == 'en') ring-2 ring-primary-500 @endif">
                    </a>
                    <a href="{{ url('lang/el') }}">
                        <img src="{{ asset('/public/images/greek_flag.jpg') }}" alt="Greek" class="w-8 h-5 rounded shadow @if(app()->getLocale() == 'el') ring-2 ring-primary-500 @endif">
                    </a>
                </div>
                <div class="px-6 space-y-2 font-lato">
                    <a href="{{ route('company') }}" class="flex items-center py-3 text-gray-700 hover:text-[#0097a7] hover:bg-gray-50 rounded-lg transition-all duration-200 mobile-menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18v18M6.75 9h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.75m-.75 3h.75m-.75 3h.75m-3.75-16.5h.75m-.75 3h.75m-.75 3h.75m-.75 3h.75" />
                        </svg>
                        About us
                    </a>
                    
                    <a href="{{ route('kefalonia') }}" class="flex items-center py-3 text-gray-700 hover:text-[#0097a7] hover:bg-gray-50 rounded-lg transition-all duration-200 mobile-menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        Kefalonia
                    </a>
                    
                    <a href="{{ route('booking.form') }}" class="flex items-center py-3 text-gray-700 hover:text-[#0097a7] hover:bg-gray-50 rounded-lg transition-all duration-200 mobile-menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5a2.25 2.25 0 002.25-2.25m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5a2.25 2.25 0 012.25 2.25v7.5" />
                        </svg>
                        Reservations
                    </a>
                    
                    <a href="{{ route('filter_cars') }}" class="flex items-center py-3 text-gray-700 hover:text-[#0097a7] hover:bg-gray-50 rounded-lg transition-all duration-200 mobile-menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0 1.5 1.5 0 013 0zM18.75 18.75a1.5 1.5 0 01-3 0 1.5 1.5 0 013 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        Fleet
                    </a>
                    
                    <a href="{{ route('specialoffers') }}" class="flex items-center py-3 text-gray-700 hover:text-[#0097a7] hover:bg-gray-50 rounded-lg transition-all duration-200 mobile-menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                        </svg>
                        Special Offers
                    </a>
                    
                    <a href="{{ route('termandconditions') }}" class="flex items-center py-3 text-gray-700 hover:text-[#0097a7] hover:bg-gray-50 rounded-lg transition-all duration-200 mobile-menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        Terms & Conditions
                    </a>
                    
                    <a href="{{ route('contact_form') }}" class="flex items-center py-3 text-gray-700 hover:text-[#0097a7] hover:bg-gray-50 rounded-lg transition-all duration-200 mobile-menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                        Contact
                    </a>
                    
                    <a href="{{ route('showcmscontent', ['key' => 'faq']) }}" class="flex items-center py-3 text-gray-700 hover:text-[#0097a7] hover:bg-gray-50 rounded-lg transition-all duration-200 mobile-menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                        </svg>
                        FAQ
                    </a>
                </div>

                <!-- Search Section -->
                <div class="px-6 py-4 border-t border-gray-200 mt-6">
                    <a href="{{ route('searchBookingForm') }}" class="flex items-center justify-center w-full py-3 px-4 bg-[#0097a7] text-white rounded-lg hover:bg-[#007a87] transition-colors duration-200 font-semibold mobile-menu-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1011 18.5a7.5 7.5 0 005.65-2.85z" />
                        </svg>
                        Booking Search
                    </a>
                </div>
            </div>
        </div>
    </nav>
        
       
    <div class="pt-[88px]">
        @yield('hero')
    </div>
    {{-- Main Content --}}
    <main class="mx-auto">
        @yield('content')
    </main>

    {{-- Footer --}}

<footer class="bg-cover bg-center text-gray-600 text-sm font-lato border-t border-gray-200 pt-12" style="background-image: url('{{ asset('public/images/footer-background-1.jpg') }}');">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between gap-8 pb-6 border-b border-gray-300">
                <!-- Company Info -->
                <div class="md:w-1/2">
                    <h3 class="text-primary-500 font-bold text-2xl mb-1 font-lato">{{ !empty($footer_title_about_us) ? $footer_title_about_us : $footer_about_us_en }}</h3>
                    <div class="border-b-2 border-primary-500 w-24 mb-4"></div>
    

                     @if($footerAbout)
                        <div class="space-y-2">
                            {!! $footerAbout->text_en !!}
                        </div>
                    @else
                        <p class="pb-2 font-bold text-gray-700">Main Office:</p>
                        {!! $address !!}. {{ $city }}

                        @if($svoronata_text)
                            <p class="mt-2 mb-5">{!! str_replace('\n', '<br>', e($svoronata_text)) !!}</p>
                        @endif

                        <p class="font-bold text-gray-700">Skala Branch Office:</p>
                        @if($staircase_text)
                            <p class="mt-2">{!! str_replace('\n', '<br>', e($staircase_text)) !!}</p>
                        @endif
                    @endif
    
                    @if($email_public)
                        <p class="mt-8 text-gray-700">Email: <a href="mailto:{{ $email_public }}" class="text-blue-600 hover:underline">{{ $email_public }}</a></p>
                    @endif
                </div>
    
                <!-- Sitemap -->
                <div class="md:w-1/2">
                    <h3 class="text-primary-500 font-bold text-2xl mb-1 font-lato">{{ !empty($footer_title_sitemap) ? $footer_title_sitemap : $footer_sitemap_en }}</h3>
                    <div class="border-b-2 border-primary-500 w-24 mb-4"></div>
    
                    <ul class="space-y-2">
                        <li> <a href="{{ route('company') }}" class="text-primary-500 {{ Request::is('company') ? 'text-primary-600' : 'hover:text-primary-600' }} text-sm font-semibold">{{ __('messages.About us') }}</a></li>
                        <li><a href="{{ route('kefalonia') }}" class="text-primary-600 hover:underline">{{ __('messages.Kefalonia') }}</a></li>
                        <li><a href="{{ route('booking.form') }}" class="text-primary-600 hover:underline">{{ __('messages.Reservations') }}</a></li>
                        <li><a href="{{ route('filter_cars') }}" class="text-primary-600 hover:underline">{{ __('messages.Fleet') }}</a></li>
                        <li><a href="{{ route('specialoffers') }}" class="text-primary-600 hover:underline">{{ __('messages.Special Offers') }}</a></li>
                        <li><a href="{{ route('termandconditions') }}" class="text-primary-600 hover:underline">{{ __('messages.Terms & Conditions') }}</a></li>
                        <li><a href="{{ route('contact_form') }}" class="text-primary-600 hover:underline">{{ __('messages.Contact') }}</a></li>
                        <li><a href="{{ route('showcmscontent',['key' => 'faq'])}}" class="text-primary-600 hover:underline">{{ __('messages.FAQ') }}</a></li>
                        <li><a href="{{ route('showcmscontent',['key' => 'privacypolicy'])}}" class="text-primary-600 hover:underline">{{ __('messages.Privacy Policy') }}</a></li>
                        <li><a href="{{ route('showcmscontent', ['key' => 'transactionsecur']) }}" class="text-primary-600 hover:underline">{{ __('messages.Transaction Security') }}</a></li>
                    </ul>
                </div>
            </div>
    
            <!-- Bottom Info -->
            <div class="flex flex-col md:flex-row justify-between py-6 text-gray-600">
                <div class="text-center md:text-left mb-4 md:mb-0">
                    <p class="mb-4">{{ isset($copyright) ? $copyright : 'Greekstone' }}</p>
                    @if(!empty($signature))
                        {!! $signature !!}
                    @endif
                </div>
    
                <!-- Social Icons -->
                <div class="flex justify-center mt-4 space-x-2">
                    <a href="{{ $facebook_url }}" aria-label="Facebook">
                        <img src="{{ asset('/public/images/facebook-logo-32.jpg') }}" alt="Facebook">
                    </a>
                    <a href="{{ $twitter_url }}" aria-label="Twitter">
                        <img src="{{ asset('/public/images/twitter-logo-32.jpg')}}" alt="Twitter">
                    </a>
                </div>

            </div>
        </div>
    </footer>
    
    <!-- Scroll to Top Button -->
    <button id="scrollToTop" 
        class="fixed bottom-6 right-6 bg-primary-500 text-white p-3 rounded-full shadow-lg hover:bg-blue-600 transition-all duration-300 transform hover:scale-110 opacity-0 invisible z-50"
        onclick="scrollToTop()">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
        </svg>
    </button>

    <script>
        // Show/hide scroll to top button based on scroll position
        window.addEventListener('scroll', function() {
            const scrollToTopBtn = document.getElementById('scrollToTop');
            if (window.pageYOffset > 300) {
                scrollToTopBtn.classList.remove('opacity-0', 'invisible');
                scrollToTopBtn.classList.add('opacity-100', 'visible');
            } else {
                scrollToTopBtn.classList.add('opacity-0', 'invisible');
                scrollToTopBtn.classList.remove('opacity-100', 'visible');
            }
        });

        // Smooth scroll to top function
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
    
    
   <script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileOverlay = document.getElementById('mobile-overlay');
        const mobileCloseBtn = document.getElementById('mobile-close-btn');
        const mobileMenuItems = document.querySelectorAll('.mobile-menu-item');

        if (!mobileMenuBtn || !mobileMenu || !mobileOverlay || !mobileCloseBtn) return;

        function toggleMobileMenu(event) {
            if (event) event.preventDefault();
            const isOpen = !mobileMenu.classList.contains('-translate-x-full');
            if (isOpen) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        }

        function openMobileMenu() {
            mobileMenu.classList.remove('-translate-x-full');
            mobileOverlay.classList.remove('hidden');
            mobileMenuBtn.classList.add('hamburger-active');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobileMenu.classList.add('-translate-x-full');
            mobileOverlay.classList.add('hidden');
            mobileMenuBtn.classList.remove('hamburger-active');
            document.body.style.overflow = '';
        }

        mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        mobileCloseBtn.addEventListener('click', function(event) {
            if (event) event.preventDefault();
            closeMobileMenu();
        });
        mobileOverlay.addEventListener('click', closeMobileMenu);

        mobileMenuItems.forEach((item) => {
            item.addEventListener('click', closeMobileMenu);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !mobileMenu.classList.contains('-translate-x-full')) {
                closeMobileMenu();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && !mobileMenu.classList.contains('-translate-x-full')) {
                closeMobileMenu();
            }
        });
    });
</script>


</body>

</html>



