@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')

    <!-- Hero Section -->
    <section class="relative bg-[#EFF4FC] text-primary-500 py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="md:text-7xl text-5xl font-extrabold font-lato">{{ $cmsInfo->title ?? 'Privacy Policy' }}</h1>
            <p class="mt-2 text-md text-gray-800 font-medium font-lato">{{ $cmsInfo->subtitle ?? '' }}</p>
        </div>
    </section>

    <style>
        /* In your CSS or Tailwind config if necessary */
        .prose ul {
            list-style-type: disc;
            padding-left: 2.25rem;
            /* Tailwind's pl-5 */
        }

        .prose ol {
            list-style-type: decimal;
            padding-left: 2.25rem;
        }
    </style>


    <section class="py-16 md:px-6 px-0">
        <div class="max-w-7xl mx-auto">
            <!-- Privacy Policy Container -->
            <div class="bg-whit md:p-8 p-4 font-lato">

                <div>
                    @if($cmsInfo && $cmsInfo->status == 'active') <!-- Check if cmsInfo exists and its status is active -->
                        <h2>{{ $cmsInfo->subtitle ?? $cmsInfo->subtitle_en }}</h2> <!-- Provide fallback subtitle -->
                        <div class="prose prose-lg !leading-[30px] font-lato max-w-none list-disc pl-6 space-y-2">
                            {!! $cmsInfo->text ?? $cmsInfo->text_en !!}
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