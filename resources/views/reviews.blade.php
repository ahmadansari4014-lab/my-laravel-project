@extends('layouts.app')

@section('title', 'Client Reviews')
@section('meta_description', 'Reviews from real estate agents and business owners who work with Cloud Dextra virtual assistants.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'Images/bg/reviews.jpg',
        'eyebrow' => 'Reviews',
        'title' => 'What Our Clients Say',
        'text' => 'Real estate agents and business owners on working with a Cloud Dextra assistant.',
    ])

    <section class="cd-photo bg-white py-20">
        @include('partials.section-bg', ['photo' => 'reviews'])
        <div class="max-w-6xl mx-auto px-6">
            @if (count(config('site.review_profiles')))
                <div class="cd-panel text-center mb-12">
                    <p class="text-slate-600">Read and check our reviews on these sites:</p>
                    @include('partials.review-badges')
                </div>
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach (config('testimonials') as $t)
                    @include('partials.testimonial-card', ['t' => $t])
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.cta-band')
@endsection
