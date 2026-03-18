@extends('layouts.app')

@section('title', 'About Us')

@section('content')

<!-- Hero Section -->
<section class="relative bg-cover bg-center" style="background-image: url('/images/aboutus.jpg');">
    <div class="absolute inset-0 "></div>
  
    <!-- Breadcrumbs -->
    <div class="container mx-auto px-4 py-4 relative z-10">
      <nav class="text-white text-sm mb-4">
        <ol class="flex space-x-2">
          <li><a href="{{ route('home') }}" class="text-black hover:text-gray-600">{{ __('messages.home') }}</a></li>
          <li class="text-gray-500">/</li>
          <li class="text-primary-500 font-bold">{{ __('messages.About us') }}</li>
        </ol>
      </nav>
    </div>
  
    <!-- Hero Content -->
    <div class="container mx-auto px-4 py-20 relative z-10">
      <h1 class="text-5xl md:text-6xl font-bold text-primary-500 mb-4">{{ $cmsSections['aboutus_page']->subtitle ?? 'Welcome to Greekstones' }}</h1>
      <div class="text-lg font-medium md:text-xl text-gray-700 mb-8 font-maven">
          <p>
            {!! $cmsSections['aboutus_page']->text ?? 'Discover the beautiful island of Kefalonia with comfort and ease.' !!}
          </p>
      </div>
      <a href="#highlights" class="inline-block bg-primary-500 text-white py-3 px-6 rounded-lg text-lg font-semibold hover:bg-primary-600 transition">
        {{ __('messages.explore_more_services') }}
      </a>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 lg:px-12">
        <!-- Our Company Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
            <!-- Image -->
            <div class="flex items-center">
                <img 
                    src="{{ $cmsSections['aboutus_company']->picture ? asset('storage/' . $cmsSections['aboutus_company']->picture) : asset('/images/company5.jpg') }}" 
                    width="1000" 
                    alt="About Us" 
                    height="650" 
                    class="rounded-3xl"
                />
            </div>
            
            <!-- Text -->
            <div class="flex flex-col justify-center">
                <h2 class="text-4xl font-bold text-left mb-4 text-primary-500 font-lato ">
                    {{ $cmsSections['aboutus_company']->title ?? 'Our Company' }}
                </h2>
                <span class="block w-20 h-1 bg-primary-500 mb-8 rounded-full"></span>
                <div class="space-y-4">
                    {!!  $cmsSections['aboutus_company']->text ?? '
                    <p class="text-lg text-gray-600 mb-6 font-lato">
                        <strong>"Greekstones"</strong> - Rent a car is a family-run business located on the beautiful island of Kefalonia, Greece. Kefalonia is the largest of the Ionian Islands, located in the western part of the country, in the Ionian Sea.
                    </p>
                    <p class="text-lg text-gray-600 mb-6 font-lato">
                        The company provides quality Car Hire services through our 3 offices in Skala, Svoronata, and all over the island (including Kefalonia Airport (EFL)), upon request.
                    </p>
                    <p class="text-lg text-gray-600 font-lato">
                        Our commitment to providing safe, clean cars, with comprehensive insurance and no hidden fees, ensures a hassle-free experience. With 24/7 road assistance and local information, "Greekstones" is a trusted choice for car rentals in Kefalonia.
                    </p>' !!}
                    </div>
            </div>
        </div>
        

        <!-- Brief History Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16" id="highlights">
            <!-- Text -->
            <div class="flex flex-col justify-center order-2 lg:order-1">
                <h2 class="text-4xl font-bold text-left mb-4 text-primary-500 font-lato">
                    {{ $cmsSections['aboutus_breifhistory']->title ?? 'Breif History' }}
                </h2>
                <span class="block w-20 h-1 bg-primary-500 mb-8 rounded-full"></span>
                <div class="space-y-6">
                    {!! $cmsSections['aboutus_breifhistory']->text ?? '
                    <p class="text-lg text-gray-600 mb-6 font-lato">
                        Founded in 2001, "Greekstones" sought to revolutionize car rentals in Kefalonia by focusing on customer satisfaction. We began with just two offices and 30 cars, and have since grown to a fleet of over 300 vehicles.
                    </p>
                    <p class="text-lg text-gray-600 mb-6 font-lato">
                        Today, we continue to serve travelers with a wide range of vehicles that meet the diverse needs of our clients, providing high-quality service across the island.
                    </p>' !!}
                    </div>
            </div>
            <!-- Image -->
            <div class="flex items-center order-1 lg:order-2">
                <img src="{{ $cmsSections['aboutus_breifhistory']->picture ? asset('storage/' . $cmsSections['aboutus_breifhistory']->picture) : asset('/images/about us.jpeg') }}" alt="Brief History" class="w-full h-auto rounded-lg shadow-lg">
            </div>
        </div>

        <!-- Our Philosophy Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
            <!-- Image -->
            <div class="flex items-center">
                <img src="{{ $cmsSections['aboutus_philosophy']->picture ? asset('storage/' . $cmsSections['aboutus_philosophy']->picture) : asset('/images/company3.jpg') }}" alt="Our Philosophy" class="w-full h-auto rounded-lg shadow-lg">
            </div>
            <!-- Text -->
            <div class="flex flex-col justify-center">
                <h2 class="text-4xl font-bold text-left mb-4 text-primary-500 font-lato">{{ $cmsSections['aboutus_philosophy']->title ?? 'Our Philosophy' }}</h2>
                <span class="block w-20 h-1 bg-primary-500 mb-8 rounded-full font-lato"></span>
                <div class="space-y-4 ">
                    {!! $cmsSections['aboutus_philosophy']->text ?? '
                <p class="text-lg text-gray-600 mb-6 font-lato">
                    Each client is unique and special to us. Regardless of nationality or background, we treat every traveler as a V.I.P., ensuring they feel welcome, safe, and valued during their stay in Kefalonia.
                </p>
                <p class="text-lg text-gray-600 font-lato">
                    Trust, friendship, and hospitality are at the core of our philosophy. We strive to offer more than we promise, turning customers into lifelong friends.
                </p>
                ' !!}
                </div>
            </div>
        </div>

        <!-- Our Standards Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Text -->
            <div class="flex flex-col justify-center order-2 lg:order-1">
                <h2 class="text-4xl font-bold text-left mb-4 text-primary-500 font-lato">{{ $cmsSections['aboutus_standard']->title ?? 'Our Standards' }}</h2>
                <span class="block w-20 h-1 bg-primary-500 mb-8 rounded-full"></span>
            <div class="space-y-4">
                {!! $cmsSections['aboutus_standard']->text ?? '
                <ul class="space-y-5 text-lg text-gray-700 font-lato">
                    <li class="flex items-start gap-3">
                        <div class="bg-primary-200 text-primary-500 rounded-full p-2 mt-1">
                            <!-- Check Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Provide the best service for car rentals in Kefalonia.</span>
                    </li>
            
                    <li class="flex items-start gap-3">
                        <div class="bg-primary-200 text-primary-500 rounded-full p-2 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Offer safe, clean, and reliable cars with full insurance coverage (no-excess).</span>
                    </li>
            
                    <li class="flex items-start gap-3">
                        <div class="bg-primary-200 text-primary-500 rounded-full p-2 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Deliver vehicles on time, at an attractive price, with no hidden costs.</span>
                    </li>
            
                    <li class="flex items-start gap-3">
                        <div class="bg-primary-200 text-primary-500 rounded-full p-2 mt-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span>Make friends, not just customers, and aim to create unforgettable holidays!</span>
                    </li>
                </ul> ' !!}
                </div>
            </div>
            
            <!-- Image -->
            <div class="flex items-center order-1 lg:order-2">
                <img src="{{ $cmsSections['aboutus_standard']->picture ? asset('storage/' . $cmsSections['aboutus_standard']->picture) : asset('/images/company5.jpg') }}" alt="Our Standards" class="w-full h-auto rounded-lg shadow-lg">
            </div>
        </div>
    </div>
</section>


@endsection