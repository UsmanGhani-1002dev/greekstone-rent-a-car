@extends('layouts.app')

@section('title', 'FAQ')

@section('content')

<!-- Hero Section -->
<section class="relative bg-[#EFF4FC] text-primary-500 py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="md:text-[80px] text-[45px] tracking-[1.2px] font-extrabold font-lato">{{ $cmsInfo->title ?? 'Greekstone FAQ' }}</h1>
        <p class="mt-2 text-md text-gray-800 font-medium font-lato">
            {{ $cmsInfo->subtitle ?? 'Here we answer some of the most common questions or concerns that you may have:' }}
    </div>
</section>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<div class="max-w-5xl mx-auto p-4 my-12 font-lato">
    <div class="space-y-5">

        @if($cmsInfo)
        <div class="content-text space-y-4 font-lato">
            {!! !empty($cmsInfo->text) ? $cmsInfo->text : $cmsInfo->text_en !!}
        </div>
        @else
     @php
        $faqs = [
            "I have a driver's license, but my country does not belong to the European Union. Can I drive in Greece?" =>
            "In case your national Driver's license was issued in the UK, or in the USA, or in Australia or in Canada or in Gibraltar and your driver's license's document is written in English, yes you can drive in Greece using your National D.L.<br>If your country does not belong to the EU or your license was issued elsewhere, you must present an International Driving Permit along with your original license.",

            "I am over 21 years old and I have a driving license for more than 12 months. Can I rent one of your cars?" =>
            "Yes! You can hire a car from us, class A2, B or C.",

            "I want to use my credit card for the rental of the vehicle  from Greekstones. Will any additional  amount have to be blocked on my credit card as a guarantee for the car hire?" =>
            "No. You will only be charged the agreed amount for the car hire .All of our packages provide full insurance cover from the first € (no excess), therefore no guarantee is required.",

            "Can I pay for my car hire in cash upon delivery of the vehicle?" =>
            "Yes, you can.",

            "Can I pay for the car hire by Debit Card?" =>
            "Yes! You can pay by Debit card. However, if delivery of the vehicle is made outside our offices, a prerequisite is that you must notify us in advance.",

            "My Credit Card Provider covers car hire insurance. Can I use this package instead of yours to achieve a better price for my car rental?" =>
            "No. The prices of our packages offered are inclusive! We do not make any exceptions.",

            "What happens if I return the car  before the agreed  date & time ?" =>
            "In case you return the car earlier than the agreed date & time ,there will be no refund.",

            "Can I make a car reservation by telephone?" =>
            "Of course. You can call our central office at +30 2671042201 and make a reservation in just a few minutes. By giving all the information requested your car will be waiting for you where and when you want!",

            "How can I become a member of \"Greekstones\" Club ?" =>
            "Once you have hired a car with \"Greekstones\" , you automatically qualify to become a member of \"Greekstones\" club. Membership registration is free of charge, valid for a lifetime and there is no renewal fee.<br><br>Caution! Following the Laws regarding the protection of \"personal data\", if a member of the \"Greekstones\" Club remains inactive for more than 5 years, he/she is being deleted. Of course he/she can rejoin after his/her next rental.",

            "What documents should I have with me to rent a car from “Greekstones”?" =>
            "a) Valid Driving License and <br>b) your passport or your ID card.<br>",

            "While I 'm trying to place an online booking, in the 2nd & 3rd stage I can only see the \"Brochure's Rate\"! When am I going to see again the discounted price?" =>
            "The discounted price will appear again on the 4th Stage after you select a  Payment Method.When you \"click\" on  a payment method, the next screen will show a price analysis for your booking including the discounts and any extras you may have chosen in stage 2.If you aprove the final price, you can press the \"Confirm\" button to send us your booking.",
        ];
        @endphp

        @foreach($faqs as $question => $answer)
        <div x-data="{ open: false }"
            :class="open ? 'border-primary-500 bg-[#f8fbff] shadow-xl' : 'border-gray-200 bg-white shadow-sm'"
            class="transition-all duration-300 ease-in-out transform border-2 rounded-xl p-5 hover:scale-[1.01]">

            <div @click="open = !open"
                class="flex justify-between items-center cursor-pointer text-md font-semibold text-gray-800">
                <span class="w-[90%]">{{ $loop->iteration }}. {{ $question }}</span>

                <!-- Plus / Minus Icon -->
                <div
                    class="w-8 h-8 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 text-xl font-bold transition-all duration-300 ease-in-out select-none">
                    <span x-show="!open" x-transition.opacity.duration.200ms>+</span>
                    <span x-show="open" x-transition.opacity.duration.200ms>−</span>
                </div>
            </div>

            <div x-show="open" x-transition.duration.400ms class="mt-3 text-gray-700 leading-relaxed">
                {!! $answer !!}
            </div>
        </div>
        @endforeach
@endif
    </div>
</div>

@endsection
