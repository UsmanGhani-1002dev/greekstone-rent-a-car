@extends('layouts.app')

@section('title', 'Transactions Security')

@section('content')



 <!-- Hero Section -->
 <section class="relative bg-[#EFF4FC] text-primary-500 py-20">
    <div class="container mx-auto px-4 text-center">
         <h1 class="md:text-7xl text-4xl font-extrabold font-lato">{{ $cmsInfo->title_en ?? $cmsInfo->title_el ?? 'Transactions Security' }}</h1>
    <p class="mt-2 text-md text-gray-800 font-medium font-lato">{{ $cmsInfo->subtitle_en ?? '' }}</p>
    </div>
</section>


<section class="py-16 md:px-6 px-0">
    <div class="max-w-7xl mx-auto">
        <!-- Privacy Policy Container -->
        <div class="bg-whit p-8 font-lato">

            <div>
                @if($cmsInfo && $cmsInfo->status == 'active') <!-- Check if cmsInfo exists and its status is active -->
                    <h2>{{ $cmsInfo->subtitle_en ?? $cmsInfo->subtitle_el }}</h2> <!-- Provide fallback subtitle -->
                    <div class="content-text font-lato !leading-[30px]">
                        {!! $cmsInfo->text_en ?? $cmsInfo->text_el !!}
                    </div>
            
                    @if($cmsInfo->picture) <!-- Check if pictures exist -->
                        <div class="cms-images">
                            @foreach(explode(',', $cmsInfo->picture) as $picture)
                                <img src="{{ asset('storage/' . $picture) }}" alt="CMS Image">
                            @endforeach
                        </div>
                    @endif
                @else
                    <p>Content is not available.</p> <!-- Content unavailable message -->
                @endif
            </div>
           
        </div>
    </div>
</section>




@endsection