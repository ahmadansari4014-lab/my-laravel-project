@extends('layouts.app')

@php
    $vp = config('video-portfolio');
    $isPlayable = fn ($v) => is_array($v) && (\App\Support\VideoEmbed::url($v['url'] ?? null) || ! empty($v['file']));
    $showreel = $isPlayable($vp['showreel'] ?? null) ? $vp['showreel'] : null;
    $videos = array_values(array_filter($vp['videos'] ?? [], $isPlayable));
    $wide = array_values(array_filter($videos, fn ($v) => empty($v['vertical'])));
    $tall = array_values(array_filter($videos, fn ($v) => ! empty($v['vertical'])));
    $beforeAfter = $vp['before_after'] ?? null;
    $hasBeforeAfter = $beforeAfter && $isPlayable(['url' => $beforeAfter['before'] ?? null]) && $isPlayable(['url' => $beforeAfter['after'] ?? null]);
    $usedCats = array_unique(array_column($videos, 'category'));
    $categories = array_filter($vp['categories'], fn ($key) => in_array($key, $usedCats, true), ARRAY_FILTER_USE_KEY);
    $hasWork = (bool) $videos;
    $contact = route('contact');
@endphp

@section('title', 'Real Estate Video Editing Portfolio: Listing Videos & Reels')
@section('meta_description', 'Cinematic real estate listing videos, Reels and agent videos edited by ' . config('company.legal_name') . ' for US realtors, plus any other kind of video editing. Watch our work.')

@section('content')
<div class="bg-slate-950 text-slate-300">

    <!-- Hero + showreel -->
    <section class="relative overflow-hidden">
        <img src="{{ asset('Images/bg/video.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-25">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <div class="absolute -top-40 right-0 w-[700px] h-[500px] rounded-full bg-blue-600/25 blur-[140px]"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-6 py-20 md:py-24 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="reveal">
                <span class="text-cyan-300 font-bold tracking-widest uppercase text-xs inline-block border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 rounded-full">Video Editing Portfolio</span>
                <h1 class="text-4xl md:text-6xl font-extrabold text-white mt-6 mb-5 tracking-tight leading-tight">Cinematic Listing Videos That Make Buyers Stop Scrolling</h1>
                <p class="text-lg text-slate-300 leading-relaxed mb-8">Send us your raw footage. We edit cinematic property tours, Reels and agent videos for US realtors, plus any other kind of video you need.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ $contact }}" class="px-8 py-4 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold transition text-center">Get a Free Sample Edit</a>
                    @if ($hasWork)
                        <a href="#work" class="px-8 py-4 rounded-xl border border-slate-600 text-white font-bold hover:border-cyan-400 hover:text-cyan-300 transition text-center">See Our Work</a>
                    @endif
                </div>
                <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-400">
                    @if ($vp['turnaround'])<li>{{ $vp['turnaround'] }} turnaround</li>@endif
                    <li>Revisions included</li>
                    <li>Every size for every platform</li>
                </ul>
            </div>
            <div class="reveal" style="--reveal-delay:150ms">
                @if ($showreel)
                    <div class="aspect-video rounded-2xl overflow-hidden border border-slate-700 bg-slate-900 shadow-2xl shadow-blue-600/25">
                        @include('partials.video-player', ['video' => $showreel])
                    </div>
                @else
                    @include('partials.video-editor-demo')
                @endif
            </div>
        </div>
    </section>

    @if ($videos)
        <!-- Filterable gallery -->
        <section id="work" x-data="{ cat: 'all' }" class="cd-photo bg-slate-900 border-y border-slate-800 py-20 scroll-mt-20">
            @include('partials.section-bg', ['photo' => 'video', 'tone' => 'dark'])
            <div class="max-w-7xl mx-auto px-6">
                <div class="cd-panel max-w-3xl mx-auto mb-10">
                    <h2 class="reveal text-3xl md:text-5xl font-extrabold text-white mb-3 text-center">Our Work</h2>
                    <p class="text-slate-400 text-center">Pick a category. Every video plays right on the page.</p>
                </div>
                @if (count($categories) > 1)
                    <div class="cd-panel cd-fit flex flex-wrap justify-center gap-3 mb-10" role="group" aria-label="Filter videos by category">
                        <button type="button" @click="cat = 'all'" :aria-pressed="cat === 'all'" :class="cat === 'all' ? 'bg-cyan-400 text-slate-950 border-cyan-400' : 'text-slate-300 border-slate-600 hover:border-cyan-400'" class="px-5 py-2.5 rounded-full border text-sm font-bold transition bg-cyan-400 text-slate-950 border-cyan-400">All</button>
                        @foreach ($categories as $key => $label)
                            <button type="button" @click="cat = '{{ $key }}'" :aria-pressed="cat === '{{ $key }}'" :class="cat === '{{ $key }}' ? 'bg-cyan-400 text-slate-950 border-cyan-400' : 'text-slate-300 border-slate-600 hover:border-cyan-400'" class="px-5 py-2.5 rounded-full border text-sm font-bold transition text-slate-300 border-slate-600">{{ $label }}</button>
                        @endforeach
                    </div>
                @endif
                @foreach ([[$wide, 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3', 'aspect-video'], [$tall, 'grid-cols-2 md:grid-cols-3 lg:grid-cols-4', 'aspect-[9/16]']] as [$group, $cols, $ratio])
                    @if ($group)
                        <div class="grid {{ $cols }} gap-4 md:gap-6 mb-6">
                            @foreach ($group as $video)
                                <article x-show="cat === 'all' || cat === '{{ $video['category'] ?? '' }}'" class="rounded-2xl overflow-hidden border border-slate-800 bg-slate-950">
                                    <div class="{{ $ratio }} bg-slate-800">
                                        @include('partials.video-player', ['video' => $video])
                                    </div>
                                    <div class="p-4">
                                        @isset($vp['categories'][$video['category'] ?? ''])
                                            <div class="text-[11px] font-bold uppercase tracking-widest text-blue-400 mb-1">{{ $vp['categories'][$video['category']] }}</div>
                                        @endisset
                                        <h3 class="font-bold text-white text-sm md:text-base">{{ $video['title'] }}</h3>
                                        @if (! empty($video['details']))<p class="text-sm text-slate-400 mt-1">{{ $video['details'] }}</p>@endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </div>
        </section>
    @endif

    @unless ($hasWork)
        <section class="cd-photo bg-slate-900 border-y border-slate-800 py-16">
        @include('partials.section-bg', ['photo' => 'video', 'tone' => 'dark'])
            <div class="max-w-3xl mx-auto px-6 text-center">
                <h2 class="text-2xl md:text-3xl font-extrabold text-white mb-3">Want to See Samples?</h2>
                <p class="text-slate-400 mb-6">We are adding our latest edits here. Ask us and we will send you sample videos that match your market.</p>
                <a href="{{ $contact }}" class="inline-block px-8 py-4 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold transition">Ask for Samples</a>
            </div>
        </section>
    @endunless

    @if ($hasBeforeAfter)
        <!-- Before / after -->
        <section class="cd-photo bg-slate-900 border-y border-slate-800 py-20">
        @include('partials.section-bg', ['photo' => 'free-video', 'tone' => 'dark'])
            <div class="max-w-7xl mx-auto px-6">
                <div class="cd-panel max-w-3xl mx-auto mb-10">
                    <h2 class="reveal text-3xl md:text-5xl font-extrabold text-white mb-3 text-center">Raw Footage vs. Our Edit</h2>
                    <p class="text-slate-400 text-center">The same clip, before and after color grading, stabilizing, music and titles.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <figure>
                        <div class="aspect-video rounded-2xl overflow-hidden bg-slate-800">@include('partials.video-player', ['video' => ['url' => $beforeAfter['before'], 'title' => 'Before: raw footage']])</div>
                        <figcaption class="mt-3 font-bold text-slate-400">Before: raw footage</figcaption>
                    </figure>
                    <figure>
                        <div class="aspect-video rounded-2xl overflow-hidden bg-slate-800">@include('partials.video-player', ['video' => ['url' => $beforeAfter['after'], 'title' => 'After: our edit']])</div>
                        <figcaption class="mt-3 font-bold text-cyan-300">After: Cloud Dextra edit</figcaption>
                    </figure>
                </div>
            </div>
        </section>
    @endif

    <!-- Included + how it works -->
    <section class="cd-photo cd-wide max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 lg:grid-cols-2 gap-12">
        @include('partials.section-bg', ['photo' => 'editing', 'tone' => 'dark'])
        <div class="cd-panel reveal">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-8">What Every Edit Includes</h2>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach (['Color grading', 'Stabilizing shaky clips', 'Licensed music', 'Captions and titles', 'Your logo, intro and outro', 'Smooth transitions', '16:9, 9:16 and 1:1 exports', 'Revisions included'] as $item)
                    <li class="flex items-start gap-3 text-slate-200">
                        <svg aria-hidden="true" class="w-5 h-5 text-cyan-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="cd-panel reveal" style="--reveal-delay:150ms">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-8">How It Works</h2>
            <ol class="space-y-5">
                @foreach ([
                    ['Send your footage', 'Share a Google Drive, Dropbox or WeTransfer link.'],
                    ['Tell us the style', 'Pick a sample from this page or describe what you want.'],
                    ['We edit it', $vp['turnaround'] ? 'Your first draft comes back within ' . $vp['turnaround'] . '.' : 'We send you a first draft to review.'],
                    ['Review and post', 'Ask for changes, then get every size ready to upload.'],
                ] as $i => [$title, $text])
                    <li class="flex gap-4">
                        <span class="w-10 h-10 rounded-full bg-blue-600 text-white font-extrabold flex items-center justify-center flex-shrink-0">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-bold text-white">{{ $title }}</h3>
                            <p class="text-sm text-slate-400 mt-1">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    @if (! empty($vp['testimonial']['quote']))
        <section class="cd-photo cd-wide max-w-4xl mx-auto px-6 py-20">
        @include('partials.section-bg', ['photo' => 'reviews', 'tone' => 'dark'])
            <blockquote class="rounded-2xl border border-slate-700 bg-slate-900 p-8 md:p-10 text-center">
                <p class="text-xl text-white leading-relaxed mb-4">&ldquo;{{ $vp['testimonial']['quote'] }}&rdquo;</p>
                <footer class="text-sm text-slate-400">{{ $vp['testimonial']['name'] }}@if (! empty($vp['testimonial']['company'])), {{ $vp['testimonial']['company'] }}@endif</footer>
            </blockquote>
        </section>
    @endif

    <!-- CTA -->
    <section class="cd-photo bg-blue-600">
        @include('partials.section-bg', ['photo' => 'free-video', 'tone' => 'dark'])
        <div class="max-w-4xl mx-auto px-6 py-16">
        <div class="cd-panel text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-3 tracking-tight">Have Footage Sitting on Your Phone?</h2>
            <p class="text-lg text-blue-100 mb-8">Send one listing's clips and we will edit a free sample so you can see the quality first.</p>
            <a href="{{ $contact }}" class="inline-block px-8 py-4 rounded-xl bg-white hover:bg-slate-100 text-slate-950 font-bold transition">Get My Free Sample Edit</a>
        </div>
        </div>
    </section>
</div>
@endsection
