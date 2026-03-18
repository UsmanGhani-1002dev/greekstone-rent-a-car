{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($page_title) ? "$page_title - Greekstone Rent a Car" : 'Greekstone Rent a Car' }}</title>

    <!-- jQuery (must come first) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- jQuery UI (requires jQuery) -->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

    <!--@vite(['resources/css/app.css', 'resources/js/app.js'])-->
    <link href="{{ asset('public/css/output.css') }}" rel="stylesheet">
     <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="icon" type="image/x-icon" href="{{ asset('/images/favicon.ico') }}">
     <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-white text-gray-800" x-data="{ sidebarOpen: false, openMenu: null }">

    {{-- Top Bar --}}
    <div class="bg-gray-800 text-white py-4 px-4 sm:px-6 flex justify-between items-center relative z-50">
        <div class="flex items-center space-x-4">
            <!-- Mobile Menu Toggle -->
            <button 
                @click="sidebarOpen = !sidebarOpen" 
                class="lg:hidden text-white hover:text-gray-300 focus:outline-none focus:text-gray-300"
                aria-label="Toggle sidebar"
            >
                <i class="fas fa-bars text-xl"></i>
            </button>
            
            <img src="{{ isset($logoPath) && $logoPath ? asset('storage/' . $logoPath) : asset('/images/logo.png') }}" alt="Greekstones Logo" class="h-8 sm:h-10 w-auto">
        </div>

        {{-- Right side of the top bar (e.g., user profile or other links) --}}
        <div class="flex items-center space-x-2 sm:space-x-6">
            @auth
                <!-- Language Dropdown -->
                <div class="relative">
                    <div>
                        <!-- Language Button -->
                        <button type="button" class="inline-flex justify-center items-center w-full rounded-md border border-gray-300 shadow-sm px-2 sm:px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="language-menu-button">
                            @if(app()->getLocale() == 'en')
                                <img src="{{ asset('/images/english_flag.png') }}" alt="English" class="w-4 sm:w-6 h-3 sm:h-4 mr-1 sm:mr-2" />
                            @elseif(app()->getLocale() == 'el')
                                <img src="{{ asset('/images/greek_flag.jpg') }}" alt="Greek" class="w-4 sm:w-6 h-3 sm:h-4 mr-1 sm:mr-2" />
                            @elseif(app()->getLocale() == 'it')
                                <img src="{{ asset('/images/Flag_Italy.png') }}" alt="Italian" class="w-4 sm:w-6 h-3 sm:h-4 mr-1 sm:mr-2"  />
                            @endif
                            <!-- Arrow -->
                            <svg class="-mr-1 ml-1 sm:ml-2 h-4 sm:h-5 w-4 sm:w-5 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" id="dropdown-arrow">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
    
                    <!-- Dropdown Menu -->
                    <div class="hidden origin-top-right absolute right-0 mt-2 w-24 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-10" id="language-menu" role="menu" aria-orientation="vertical" aria-labelledby="language-menu-button">
                        <div class="py-1" role="none">
                            <!-- English Option -->
                            <a href="{{ url('lang/en') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ app()->getLocale() == 'en' ? 'bg-gray-50' : '' }}" role="menuitem">
                                <img src="{{ asset('/images/english_flag.png') }}" alt="English" class="w-6 h-4 mr-3" />
                                <span class="mr-auto font-bold">EN</span>
                                @if(app()->getLocale() == 'en')
                                    <svg class="ml-auto h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </a>
                            <!-- Greek Option -->
                            <a href="{{ url('lang/el') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ app()->getLocale() == 'el' ? 'bg-gray-50' : '' }}" role="menuitem">
                                <img src="{{ asset('/images/greek_flag.jpg') }}" alt="Greek" class="w-6 h-4 mr-3" />
                                <span class="mr-auto font-bold">GR</span>
                                @if(app()->getLocale() == 'el')
                                    <svg class="ml-auto h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                @endif
                            </a>
                            <!-- Italian Option -->
                            <a href="{{ url('lang/it') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ app()->getLocale() == 'it' ? 'bg-gray-50' : '' }}" role="menuitem">
                                <img src="{{ asset('/images/Flag_Italy.png') }}" alt="Greek" class="w-6 h-4 mr-3" />
                                <span class="mr-auto font-bold">IT</span>
                                @if(app()->getLocale() == 'it')
                                    <svg class="ml-auto h-4 w-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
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
            
                <div class="text-sm hidden sm:block">
                    {{ __('messages.welcome') }}, {{ Auth::user()->username }}
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class=" flex items-center space-x-2 hover:underline text-xs font-semibold">
                        <img src="{{ asset('/images/exit.png') }}" alt="Logout Icon" class="h-4 w-4">
                        <span class="hidden sm:inline">{{ __('messages.logout') }}</span>
                    </button>
                </form>
            @endauth
        </div>
    </div>
    
    <!-- Sidebar Overlay for Mobile -->
    <div 
        x-show="sidebarOpen" 
        x-cloak
        @click="sidebarOpen = false" 
        class="fixed inset-0 bg-[#020202d1] bg-opacity-50 z-40 lg:hidden"
    ></div>

    {{-- Authenticated User Sidebar --}}
    @auth
    @if(auth()->user()->groups->contains('name', 'Site Administrators'))
    <div class="flex">
        <div class="fixed lg:static inset-y-0 left-0 z-50 bg-gray-800 text-white w-64 py-6 px-6 flex flex-col justify-between transform transition-transform duration-300 ease-in-out lg:translate-x-0":class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" >
            
            <!-- Mobile Close Button -->
            <div class="lg:hidden flex justify-end mb-4">
                <button 
                    @click="sidebarOpen = false"
                    class="text-white hover:text-gray-300"
                >
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="space-y-6 flex-1 overflow-y-auto">

                <a href="{{ route('home') }}" class="block text-white hover:text-gray-300 mb-4 flex items-center">
                    <i class="fas fa-home mr-3"></i> {{ __('messages.home') }}
                </a>

                {{-- Management Menu --}}
                <div class="relative">
                    <button @click="openMenu === 'management' ? openMenu = null : openMenu = 'management'" class="block text-gray-200 hover:text-white text-sm font-semibold py-2 flex justify-between w-full items-center">
                        <span><i class="fas fa-tasks mr-3"></i> {{ __('messages.managment') }}</span>
                        <i :class="openMenu === 'management' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                    </button>
                    <div x-show="openMenu === 'management'" x-cloak class="bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-full">
                        <a href="{{ route('car_listing') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.cars') }}</a>
                        <a href="{{ route('car_category') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.car_category') }}</a>
                        <a href="{{ route('features_listing') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.extras') }}</a>
                        <a href="{{ route('location.index') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.locations') }}</a>
                        <a href="{{ route('season_lisitng') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.periods') }}</a>
                        <a href="{{ route('discount_index') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.disocunts') }}</a>
                        <a href="{{ route('banner_listing') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.banners') }}</a>
                        <a href="{{ route('cmsinfo_lisitng') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.static_pages') }}</a>
                        <a href="{{ route('cmsuploads_listing') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.images_files') }}</a>
                    </div>
                </div>

                {{-- Reservation Menu --}}
                <div class="relative">
                    <button @click="openMenu === 'reservation' ? openMenu = null : openMenu = 'reservation'" class="block text-gray-200 hover:text-white text-sm font-semibold py-2 flex justify-between w-full items-center">
                        <span><i class="fas fa-calendar-alt mr-3"></i> {{ __('messages.reservations') }}</span>
                        <i :class="openMenu === 'reservation' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                    </button>
                    <div x-show="openMenu === 'reservation'" x-cloak class="bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-full">
                        <a href="{{ route('awaiting_approval.index') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.awaiting_approval') }}</a>
                        <a href="{{ route('bookingindex') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.reservations') }}</a>
                        <a href="{{ route('paymentindex') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.payments') }}</a>
                    </div>
                </div>

                {{-- Information Menu --}}
                <div class="relative">
                    <button @click="openMenu === 'information' ? openMenu = null : openMenu = 'information'" class="block text-gray-200 hover:text-white text-sm font-semibold py-2 flex justify-between w-full items-center">
                        <span><i class="fas fa-info-circle mr-3"></i> {{ __('messages.information') }}</span>
                        <i :class="openMenu === 'information' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                    </button>
                    <div x-show="openMenu === 'information'" x-cloak class="bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-full">
                        <a href="{{ route('pricing_list') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.price_lists') }}</a>
                        <a href="{{ route('contact_index') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.communications') }}</a>
                    </div>
                </div>

                {{-- Access Menu --}}
                <div class="relative">
                    <button @click="openMenu === 'access' ? openMenu = null : openMenu = 'access'" class="block text-gray-200 hover:text-white text-sm font-semibold py-2 flex justify-between w-full items-center">
                        <span><i class="fas fa-key mr-3"></i> {{ __('messages.access') }}</span>
                        <i :class="openMenu === 'access' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                    </button>
                    <div x-show="openMenu === 'access'" x-cloak class="bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-full">
                        <a href="{{ route('cmsuser_index') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.users') }}</a>
                        <a href="{{ route('roles.index') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.groups') }}</a>
                    </div>
                </div>

                {{-- Tools Menu --}}
                <div class="relative">
                    <button @click="openMenu === 'tools' ? openMenu = null : openMenu = 'tools'" class="block text-gray-200 hover:text-white text-sm font-semibold py-2 flex justify-between w-full items-center">
                        <span><i class="fas fa-toolbox mr-3"></i> {{ __('messages.tools') }}</span>
                        <i :class="openMenu === 'tools' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                    </button>
                    <div x-show="openMenu === 'tools'" x-cloak class="bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-full">
                        <a href="{{ route('cmsMenu.index') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.edit_menu') }}</a>
                        <a href="{{ route('admin.setting.logs') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.system_logs') }}</a>
                        <a href="{{ route('clear.cache') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.clear_cache') }}</a>
                        <a href="/cms/main/phpinfo" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.php_info') }}</a>
                    </div>
                </div>

                {{-- Setting --}}
                <div class="relative">
                    <button @click="openMenu === 'setting' ? openMenu = null : openMenu = 'setting'" class="block text-gray-200 hover:text-white text-sm font-semibold py-2 flex justify-between w-full items-center">
                        <span><i class="fas fa-cog mr-3"></i> {{ __('messages.settings') }}</span>
                        <i :class="openMenu === 'setting' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
                    </button>
                    <div x-show="openMenu === 'setting'" x-cloak class="bg-gray-700 text-white text-sm mt-1 shadow-lg z-10 w-full">
                        <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.general_el') }}</a>
                        <a href="{{ route('admin.settings.general_en') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.general_en') }}</a>
                        <a href="{{ route('admin.settings.map') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.google_maps') }}</a>
                        <a href="{{ route('admin.settings.functions') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.functions') }}</a>
                        <a href="{{ route('admin.settings.application') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.application') }}</a>
                        <a href="{{ route('admin.settings.cardlink') }}" class="block px-4 py-2 hover:bg-gray-600">{{ __('messages.card_link') }}</a>
                    </div>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST" class="inline w-full">
                @csrf
                <button type="submit" class="flex items-center space-x-2 bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-4 rounded-full w-full text-center">
                    <img src="{{ asset('/images/exit.png') }}" alt="Logout Icon" class="h-4 w-4">
                    <span>{{ __('messages.disconnection') }}</span>
                </button>
            </form>
        </div>

        {{-- Main Content Area --}}
        <div class="flex-1 mx-auto py-14 
        @if (View::hasSection('full_content')) w-full px-8 @else max-w-7xl px-4 @endif">
            @hasSection('content')
                @yield('content')
            @else
                @yield('full_content')
            @endif
        </div>
    </div>
    @endif
    @endauth

    {{-- Footer --}}
    <footer class="bg-gray-800 text-white border-t py-4 w-full">
        <div class="max-w-7xl mx-auto px-4 text-sm text-center items-center">
            <p>{{ isset($copyright) ? $copyright : '© 2001-2024 Greekstone. All Right Reserved.' }}</p>
        </div>
    </footer>
</body>
</html>
