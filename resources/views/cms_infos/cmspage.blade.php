@extends('layouts.app')

@section('content')

 <!-- Hero Section -->
 <section class="relative bg-[#EFF4FC] text-primary-500 py-20">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-7xl font-extrabold font-lato">{{ $title_en ?? $title_el }}</h1>
        <p class="mt-2 text-md text-gray-800 font-medium font-lato">{{ $cmsInfo->subtitle_en ?? '' }}</p>
    </div>
</section>


<section class="px-6">
    <div class="max-w-7xl mx-auto">
        <!-- Privacy Policy Container -->
        <div class="bg-whit p-8 font-lato">

            <div>
                    <h2 class="font-semibold">{{ $subtitle_en ?? $subtitle_el }}</h2>
                    <div class="content-text whitespace-pre-line font-lato pb-10">
                        {!! $text_en ?? $text_el !!}
                    </div>
    
                    @if($cmsInfo->picture)
                        <div class="cms-images">
                            @foreach(explode(',', $cmsInfo->picture) as $picture)
                                <img src="{{ asset('storage/' . $picture) }}" alt="CMS Image">
                            @endforeach
                        </div>
                    @endif
            </div>
           
        </div>
    </div>
</section>


@endsection