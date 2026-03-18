@extends('layouts.app')

@section('title', 'Special Offers')

@section('content')

<!-- Hero Section -->
<section class="relative bg-[#EFF4FC] text-primary-500 py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-[50px] md:text-[80px] tracking-[1.2px] font-extrabold font-lato">{{ $cmsSections['special_offer']->title ?? 'Special Offers' }}</h1>
        <p class="mt-2 text-md text-gray-800 font-medium font-lato">{{ $cmsSections['special_offer']->subtitle ?? 'We always try to offer the best possible deals to our customers.' }}</p>
    </div>
</section>

<div class="container mx-auto px-4 py-8 font-lato">
    <header class="text-center mb-12">
        <p class="mt-2 text-lg text-gray-600">{!! nl2br($cmsSections['special_offer']->text ?? 'Here you can find our current <strong>"Special offers"!</strong> <br>Take advantage of our current “Special offers” and make your Car Hire Reservation online, today!' )!!}</p>
    </header>

    <section class="grid md:grid-cols-3 gap-8">
        <!-- Offer 1: Internet Discount 10% -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:scale-105">
            <img src="{{ $cmsSections['special_offer_1']->picture ? asset('storage/' . $cmsSections['special_offer_1']->picture) : asset('/images/63_special_offers.jpg') }}" alt="Internet Discount" class="w-full h-48 object-contain">
            <div class="p-6">
                <h2 class="text-2xl font-semibold text-primary-500 mb-4 font-lato">{{ $cmsSections['special_offer_1']->title ?? '1. Internet Discount 10%' }}</h2>
                <p class="text-gray-700 mb-4">{!! $cmsSections['special_offer_1']->text ?? 'Make your car hire reservation online today, take advantage of a 10% discount, on our official Pricelist, and pay upon delivery!!!!' !!}</p>
            </div>
        </div>

        <!-- Offer 2: Greekstones Club 5% Additional Discount -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:scale-105">
            <img src="{{ $cmsSections['special_offer_2']->picture ? asset('storage/' . $cmsSections['special_offer_2']->picture) : asset('/images/member.png') }}" alt="Greekstones Club" class="w-full h-48 object-contain">
            <div class="p-6">
                <h2 class="text-2xl font-semibold text-primary-500 mb-4 font-lato">{{ $cmsSections['special_offer_2']->title ?? '2. "Greekstones Club" Members 5% Additional Discount' }}</h2>
                <p class="text-gray-700 mb-4">{!! $cmsSections['special_offer_1']->text ?? '"Greekstones Club" members can take advantage of an additional 5% discount (15% discount in total) on our official Pricelist!' !!}</p>
            </div>
        </div>

        <!-- Offer 3: Special Occasion - Groups -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden transition-transform transform hover:scale-105">
            <img src="{{ $cmsSections['special_offer_3']->picture ? asset('storage/' . $cmsSections['special_offer_3']->picture) : asset('/images/traveldiscount.jpg') }}" alt="Special Occasion - Groups" class="w-full h-48 object-cover">
            <div class="p-6">
                <h2 class="text-2xl font-semibold text-primary-500 mb-4 font-lato">{{ $cmsSections['special_offer_3']->title ?? '3. "Special Occasion" - Groups' }}</h2>
                <p class="text-gray-700 mb-4">{!! $cmsSections['special_offer_3']->text ?? 'If you are traveling in a group or celebrating a special occasion in Kefalonia, then please send us an email so we can arrange the best deal for you. (Valid for 5 cars or more)' !!}</p>
            </div>
        </div>
    </section>

    <footer class="mt-12 mb-8 text-center">
        <p class="text-lg text-gray-600 font-bold">{{ __('messages.special_notice_1') }}</p><br>
         <p class="text-lg text-gray-600 font-bold italic">{{ __('messages.special_notice_2') }}</p>
    </footer>
</div>

@endsection
