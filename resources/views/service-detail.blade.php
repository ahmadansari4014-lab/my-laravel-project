@extends('layouts.app')

@php
    // Keyword-first name, e.g. "Real Estate CRM Management", for titles and the H1
    $seoName = str_contains($service['title'], 'Real Estate') ? $service['title'] : 'Real Estate ' . $service['title'];
@endphp

@php
    // Background picture for each service, from public/Images/bg/sections
    $servicePhoto = [
        'social-media-management' => 'social', 'backend-operations' => 'tools', 'crm-management' => 'results',
        'cold-calling' => 'headset', 'mls-listing-management' => 'listing', 'transaction-coordination' => 'plans',
        'video-editing' => 'editing', 'email-marketing' => 'inbox', 'website-management' => 'website',
        'seo' => 'seo', 'google-business-profile' => 'maps', 'lead-capture' => 'growth',
    ][$slug] ?? 'desk';
@endphp

@section('title', $service['seo_title'] ?? $seoName . ' Services for Agents')
@section('meta_description', $service['short'] . ' ' . config('company.legal_name') . ' provides virtual assistants for US real estate agents.')

@section('content')
<div class="relative bg-slate-950 text-slate-300 overflow-hidden" style="overflow: clip">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
        <div class="absolute inset-0 opacity-[0.07] [background-image:linear-gradient(to_right,#94a3b8_1px,transparent_1px),linear-gradient(to_bottom,#94a3b8_1px,transparent_1px)] [background-size:56px_56px] [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_75%)]"></div>
        <div class="absolute -top-40 right-0 w-[700px] h-[500px] rounded-full bg-blue-600/25 blur-[140px]"></div>
        <div class="absolute top-[55%] -left-40 w-[500px] h-[500px] rounded-full bg-cyan-500/10 blur-[120px]"></div>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="relative max-w-7xl mx-auto px-6 pt-10 text-sm text-slate-500">
        <a href="{{ route('services') }}" class="hover:text-cyan-300">Services</a>
        <span class="mx-2">/</span>
        <span class="text-slate-200 font-semibold">{{ $service['title'] }}</span>
    </nav>

    <!-- Hero -->
    <section class="relative max-w-7xl mx-auto px-6 pt-10 pb-24 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="reveal">
            <span class="text-cyan-400 font-bold tracking-widest uppercase text-xs">Real Estate Virtual Assistant Services</span>
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mt-3 mb-5 tracking-tight">{{ $seoName }}</h1>
            <p class="text-lg text-slate-400 leading-relaxed mb-8">{{ $service['description'] }}</p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('contact') }}" class="px-8 py-4 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-white font-bold transition text-center shadow-lg shadow-blue-600/30">Book a Free Strategy Call</a>
                <a href="tel:{{ config('company.phone.tel') }}" class="px-8 py-4 rounded-xl border border-slate-700 bg-slate-900/60 text-white font-bold hover:border-cyan-400 hover:text-cyan-300 transition text-center">Call {{ config('company.phone.display') }}</a>
            </div>
            @if ($slug === 'cold-calling')
                <p class="mt-6 text-sm text-slate-400">Not available in every state. <a href="#state-rules" class="text-cyan-300 font-bold underline">Check your state</a></p>
            @endif
        </div>
        @if ($service['mock'] === 'video')
            <div class="reveal" style="--reveal-delay:150ms">@include('partials.video-editor-demo')</div>
        @else
            <div class="reveal rounded-3xl overflow-hidden shadow-2xl shadow-blue-950/60 border border-slate-700" style="--reveal-delay:150ms">
                @include('partials.re-mockups', ['type' => $service['mock'], 'size' => 'lg'])
            </div>
        @endif
    </section>

    @includeWhen($slug === 'cold-calling', 'partials.cold-calling-states')

    <!-- What's included -->
    <section class="cd-photo relative border-y border-slate-800/80 bg-slate-900/40 py-24">
        @include('partials.section-bg', ['photo' => $servicePhoto, 'tone' => 'dark'])
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="cd-panel cd-fit reveal text-3xl md:text-5xl font-extrabold text-white mb-12 text-center">What's Included</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($service['includes'] as $item)
                    <div class="reveal rounded-2xl border border-slate-800 bg-slate-900/70 p-6 flex items-start gap-3 hover:border-blue-500/50 transition" style="--reveal-delay:{{ $loop->index * 80 }}ms">
                        <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-600 to-cyan-500 text-white flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </span>
                        <span class="font-semibold text-slate-200 pt-1">{{ $item }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($slug === 'crm-management')
        <div>@include('partials.crm-showcase')</div>
    @endif
    <!-- How it works -->
    @if (! empty($service['process']))
        <section class="cd-photo cd-wide relative max-w-7xl mx-auto px-6 py-24">
        @include('partials.section-bg', ['photo' => 'plans', 'tone' => 'dark'])
            <h2 class="cd-panel cd-fit reveal text-3xl md:text-5xl font-extrabold text-white mb-4 text-center">How It Works</h2>
            <p class="cd-panel reveal text-slate-400 text-center max-w-2xl mx-auto mb-12">Every step is agreed with you on your strategy call, and your account manager keeps you updated along the way.</p>
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($service['process'] as [$stepTitle, $stepText])
                    <li class="reveal rounded-2xl border border-slate-800 bg-slate-900/70 p-6" style="--reveal-delay:{{ $loop->index * 80 }}ms">
                        <span class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 text-white font-bold flex items-center justify-center mb-4">{{ $loop->iteration }}</span>
                        <h3 class="text-lg font-bold text-white mb-2">{{ $stepTitle }}</h3>
                        <p class="text-slate-400 leading-relaxed">{{ $stepText }}</p>
                    </li>
                @endforeach
            </ol>
        </section>
    @endif

    <!-- Client videos (Video Editing page) -->
    @if (! empty($service['videos']))
        <section class="cd-photo cd-wide relative max-w-7xl mx-auto px-6 py-24">
        @include('partials.section-bg', ['photo' => 'editing', 'tone' => 'dark'])
            <h2 class="cd-panel cd-fit reveal text-3xl md:text-5xl font-extrabold text-white mb-12 text-center">Videos We Have Edited</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($service['videos'] as $video)
                    <figure class="reveal rounded-2xl overflow-hidden border border-slate-800 bg-slate-900/70 shadow-lg">
                        <div class="aspect-video bg-slate-900">
                            @if (! empty($video['url']))
                                <iframe src="{{ $video['url'] }}" title="{{ $video['title'] }}" class="w-full h-full" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe>
                            @else
                                <video src="{{ asset($video['file']) }}" class="w-full h-full" controls preload="metadata"></video>
                            @endif
                        </div>
                        <figcaption class="p-4 font-semibold text-white">{{ $video['title'] }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    @if ($slug === 'video-editing')
        <div class="relative text-center py-12 px-6">
            <a href="{{ route('video-portfolio') }}" class="inline-block px-8 py-4 rounded-xl border border-cyan-400/60 text-cyan-300 font-bold hover:bg-cyan-400 hover:text-slate-950 transition">See Our Video Editing Portfolio</a>
        </div>
    @endif

    <!-- How it works -->
    <section class="cd-photo cd-wide relative max-w-7xl mx-auto px-6 py-24">
        @include('partials.section-bg', ['photo' => 'process', 'tone' => 'dark'])
        <h2 class="cd-panel cd-fit reveal text-3xl md:text-5xl font-extrabold text-white mb-12 text-center">How It Works</h2>
        <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['Free strategy call', 'We learn your business, your tools and what you want to hand off.'],
                ['Task plan', 'We agree the tasks, hours and how we report progress.'],
                ['Assistant assigned', 'Your assistant gets secure access to the tools needed.'],
                ['Ongoing check-ins', 'Regular updates and reviews as your business grows.'],
            ] as $i => [$title, $text])
                <li class="reveal rounded-3xl p-8 border border-slate-800 bg-slate-900/60 hover:border-blue-500/50 transition" style="--reveal-delay:{{ $i * 120 }}ms">
                    <span class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500 text-white font-bold flex items-center justify-center mb-5 shadow-lg shadow-blue-600/30">{{ $i + 1 }}</span>
                    <h3 class="font-bold text-white mb-2">{{ $title }}</h3>
                    <p class="text-sm text-slate-400">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <!-- Other services -->
    <section class="cd-photo cd-wide relative max-w-7xl mx-auto px-6 py-24">
        @include('partials.section-bg', ['photo' => 'team', 'tone' => 'dark'])
        <h2 class="cd-panel cd-fit text-2xl md:text-3xl font-extrabold text-white mb-8 text-center">Other Services</h2>
        <div class="flex flex-wrap justify-center gap-2">
            @foreach (config('real-estate-services') as $otherSlug => $other)
                @continue($otherSlug === $slug)
                <a href="{{ route('services.show', $otherSlug) }}" class="px-4 py-2 rounded-full border border-slate-700 bg-slate-900/70 text-slate-300 text-sm font-semibold hover:border-cyan-400 hover:text-white transition">{{ $other['title'] }}</a>
            @endforeach
        </div>
    </section>

    <!-- CTA -->
    <section class="cd-photo cd-wide relative max-w-5xl mx-auto px-6 py-24">
        @include('partials.section-bg', ['photo' => 'start', 'tone' => 'dark'])
        <div class="reveal rounded-3xl bg-gradient-to-r from-blue-600 to-cyan-500 p-10 md:p-14 text-center text-white shadow-2xl shadow-blue-900/50">
            <h2 class="text-3xl md:text-4xl font-extrabold mb-4">Ready to Hand Off {{ $service['title'] }}?</h2>
            <p class="text-blue-50 text-lg mb-8">Book a free strategy call and get a clear plan for your business.</p>
            <a href="{{ route('contact') }}" class="inline-block px-8 py-4 rounded-xl bg-white text-blue-700 font-bold hover:bg-blue-50 transition">Book a Free Strategy Call</a>
        </div>
    </section>
</div>

<script type="application/ld+json">
{!! json_encode([
    '@@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $seoName,
    'description' => $service['description'],
    'serviceType' => $service['title'],
    'audience' => ['@type' => 'Audience', 'audienceType' => 'Real estate agents'],
    'provider' => ['@type' => 'Organization', 'name' => config('company.legal_name'), 'telephone' => config('company.phone.tel'), 'url' => url('/')],
    'areaServed' => 'US',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection
