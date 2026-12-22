@extends('layouts.app')

@section('title', 'Real Estate Marketing and CRM Tips Blog')
@section('meta_description', 'Practical tips for real estate agents on CRM follow-up, social media, SEO and working with a virtual assistant.')

@section('content')
    @include('partials.page-hero', ['image' => 'Images/bg/grow.jpg', 'eyebrow' => 'Blog', 'title' => 'Tips to Grow Your Real Estate Business', 'text' => 'CRM follow-up, social media, SEO and back-office ideas from the Cloud Dextra team.'])
    <section class="cd-photo cd-wide max-w-6xl mx-auto px-6 py-20">
        @include('partials.section-bg', ['photo' => 'desk'])
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach (config('blog') as $slug => $post)
                <a href="{{ route('blog.show', $slug) }}" class="reveal group rounded-3xl overflow-hidden bg-white border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-1 transition-all duration-300" style="--reveal-delay:{{ $loop->index * 90 }}ms">
                    <div class="h-48 overflow-hidden"><img src="{{ asset($post['image']) }}" alt="" loading="lazy" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"></div>
                    <div class="p-6">
                        <div class="text-xs font-bold uppercase tracking-widest text-blue-600 mb-2">{{ $post['tag'] }}</div>
                        <h2 class="text-xl font-extrabold text-slate-900 mb-3 group-hover:text-blue-700">{{ $post['title'] }}</h2>
                        <p class="text-slate-600 mb-4">{{ $post['excerpt'] }}</p>
                        <span class="text-sm font-bold text-blue-600">Read the article &rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @include('partials.cta-band')
@endsection
