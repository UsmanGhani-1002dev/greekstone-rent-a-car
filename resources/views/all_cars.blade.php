@extends('layouts.app')

@section('title', 'Fleets')

@section('content')

<section class="bg-white pt-24 pb-12"> 
    <div class="container mx-auto px-4"> 
        
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row justify-between items-start lg:items-center mb-10 font-lato px-4 sm:px-6 lg:px-0 gap-6">
            <!-- Left Section -->
            <div class="w-full lg:w-auto">
                <p class="text-gray-700 font-bold text-xs pl-16">
                   @if(app()->getLocale() === 'en')
                        {{ $cmsSection['vehicles']->meta ?? 'Vehicles' }}
                    @else
                        {{ __('messages.vehicles') }}
                    @endif
                </p>
                <div class="flex items-center gap-5 mt-2">
                    <div class="w-10 h-[2px] bg-primary-500"></div>
                    <h2 class="text-primary-500 font-bold text-lg sm:text-xl md:text-2xl !text-[22px] lg:!text-[27px] font-lato">
                        {{ $cmsSection->subtitle ?? 'Our Fleet' }}
                    </h2>
                </div>
                <h1 class="text-[38px] md:text-[45px] tracking-[0.5px] md:tracking-[2px] font-bold text-[#333333] font-lato">
                    {{ $cmsSection->title ?? 'Explore our Vehicles' }}
                </h1>
            </div>

            <!-- Filter Form -->
            <form action="{{ route('filter_cars') }}" method="GET" class="w-full sm:w-auto">
                <div class="relative w-full sm:w-64 bg-[#F5F8FF] rounded-lg flex items-center shadow-md">
                    <select name="category" id="category-filter"
                        class="appearance-none bg-transparent w-full text-gray-900 font-medium focus:outline-none cursor-pointer px-4 py-4 pr-10"
                        onchange="this.form.submit()">
                        <option value="" class="text-gray-500">{{ __('messages.all_categories') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}"
                                @if(request('category') == $category) selected @endif>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
                        <div class="bg-primary-200 p-2 rounded-full">
                            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        
        <div class="container mx-auto">
            <!-- Car Listing Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 justify-center mb-12">
                @foreach($cars as $car)
                    <div class="p-4 font-lato">
                        <div class="bg-white rounded-xl shadow-lg p-8 border-[3px] border-[#EFF4FC] relative transition-transform duration-300 hover:scale-105 hover:shadow-xl group h-full">
                            
                            <!-- Category Label -->
                            <div class="text-base font-medium text-primary-600 uppercase">Category: {{ $car->category->name }}</div>
        
                            <!-- Age Restriction Tag -->
                        @php
                            $lowerAgeCategories = ['A2', 'B', 'C'];
                            $minAge = in_array($car->category->name, $lowerAgeCategories) ? 21 : 25;
                        @endphp
                        
                        <div class="absolute top-3 right-3 bg-primary-600 text-white px-2 py-1 rounded-lg text-xs font-bold opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                            AGE: {{ $minAge }}+
                        </div>
                            
                            <!-- Car Title -->
                            <h3 class="text-[26px] font-bold text-gray-900 mt-2 leading-6 font-lato">
                                {{ $car->title }}
                                <!--<span class="text-[20px] text-gray-700 font-medium"> or similar</span>-->
                            </h3>
                            
                            <!-- Car Image -->
                            <div class="flex justify-center mt-4">
                                <div class="w-80 h-60 bg-white rounded-md overflow-hidden flex items-center justify-center">
                                    <img src="{{ asset('storage/' . $car->pictures) }}"
                                         alt="Car Image"
                                         class="max-w-full max-h-full object-contain" />
                                </div>
                            </div>
                            
                            <!-- Car Features -->
                            <div class="flex justify-center items-center mt-4 space-x-4 text-gray-600 text-sm">
                                <!-- Category -->
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                        <i class="fas fa-cogs text-xl text-[#c0d1f6]"></i>
                                    </div>
                                    <span class="font-bold text-gray-600">{{ $car->type }}</span>
                                </div>
                                
                                <!-- Positions -->
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                        <i class="fa-solid fa-car-side text-xl text-[#c0d1f6]"></i>
                                    </div>
                                    <span class="font-bold text-gray-600">{{ $car->positions }}</span>
                                </div>
                                
                                <!-- Doors -->
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                        <i class="fa-solid fa-chair text-xl text-[#c0d1f6]"></i>
                                    </div>
                                    <span class="font-bold text-gray-600">{{$car->doors}}</span>
                                </div>
                                
                                <!-- Motor -->
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                        <img src="public/images/engine.png" alt="Engine Icon" class="w-6 h-6">
                                    </div>
                                    <span class="font-bold text-gray-600">{{ $car->motor ?? '-' }}</span>
                                </div>
                                
                                <!-- Air Conditioning (If Available) -->
                                @if($car->air_conditioning == 'Yes')
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                        <i class="fas fa-fan text-xl text-[#c0d1f6]"></i>
                                    </div>
                                    <span class="font-bold text-gray-600">A/C</span>
                                </div>
                                @endif
                                
                                <!-- Fuel Type -->
                                <div class="flex flex-col items-center gap-1">
                                    <div class="w-10 h-10 flex justify-center items-center border border-blue-300 rounded-full">
                                        <i class="fas fa-gas-pump text-xl text-[#c0d1f6]"></i>
                                    </div>
                                    <span class="font-bold text-gray-600">Petrol</span>
                                </div>
                            </div>
                            
                            <!-- Get Quote Button -->
                            <div class="mt-6 flex justify-center">
                                <a href="{{ route('booking.form')}}" class="bg-primary-500 hover:bg-gradient-to-r from-teal-400 to-primary-500 text-white px-6 py-2 rounded-full text-lg font-semibold shadow-lg transition-all duration-300 ease-in-out">
                                    {{ __('messages.get_qoute') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
    
    </div>                 
</section>

@endsection