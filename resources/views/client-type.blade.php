@extends('layouts.app')
@section('title', $type['title'])
@section('meta_description', $type['meta'])
@section('content')
    @php
        $services = config('real-estate-services');
        $h2 = 'text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight';
    @endphp

    @include('partials.photo-hero', ['photo' => $type['photo'], 'title' => $type['title'], 'text' => $type['intro'], 'second' => ['See sample work', route('sample-work')]])

    <section class="cd-photo bg-white py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'desk'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel">
                <h2 class="{{ $h2 }} text-slate-900 mb-8">{{ $type['problem_title'] }}</h2>
                @foreach ($type['handoffs'] as [$problem, $answer])
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 md:gap-12 py-6 border-t border-slate-300">
                        <h3 class="text-xl md:text-2xl font-bold text-slate-900">{{ $problem }}</h3>
                        <p class="text-lg text-slate-600 leading-relaxed">{{ $answer }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cd-photo bg-slate-950 py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'process', 'tone' => 'dark'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel">
                <h2 class="{{ $h2 }} text-white mb-10">{{ $type['plan_title'] }}</h2>
                <ol class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($type['plan'] as [$when, $title, $text])
                        <li class="border-t-4 border-cyan-400 pt-5">
                            <div class="font-semibold text-cyan-300 mb-1">{{ $when }}</div>
                            <h3 class="text-xl font-bold text-white mb-2">{{ $title }}</h3>
                            <p class="text-slate-300 leading-relaxed">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section class="cd-photo bg-slate-100 py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'consult'])
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <div class="cd-panel">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 mb-6">Services that fit best</h2>
                <ul>
                    @foreach ($type['services'] as $slug)
                        <li class="border-t border-slate-300">
                            <a href="{{ route('services.show', $slug) }}" class="group block py-4">
                                <span class="block text-lg font-bold text-blue-700 group-hover:underline">{{ $services[$slug]['title'] }}</span>
                                <span class="block text-slate-600">{{ $services[$slug]['short'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="cd-panel">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 mb-6">Common questions</h2>
                @foreach ($type['faqs'] as [$q, $a])
                    <h3 class="text-xl font-bold text-slate-900 mb-2 border-t border-slate-300 pt-5">{{ $q }}</h3>
                    <p class="text-slate-600 leading-relaxed mb-6">{{ $a }}</p>
                @endforeach
                <h3 class="text-xl font-bold text-slate-900 mb-3 border-t border-slate-300 pt-5">Not quite you?</h3>
                <p class="text-slate-600">See how we work with
                    @foreach (array_diff_key(config('client-types'), [$slugName => 1]) as $other => $o)<a href="{{ route('for', $other) }}" class="font-semibold text-blue-700 underline">{{ strtolower($o['name']) }}</a>{{ $loop->last ? '.' : ($loop->remaining === 1 ? ' or ' : ', ') }}@endforeach
                </p>
            </div>
        </div>
    </section>

    @include('partials.cta-band', ['title' => 'Try It Free for a Week', 'text' => 'Start with the tasks that take up most of your day. Every new client also gets a free cinematic listing video.'])
@endsection
