@extends('layouts.app')
@section('title', 'Real Estate Virtual Assistants in All 50 States')
@section('meta_description', 'Remote virtual assistants for real estate agents in all 50 states. One dedicated person, working in your time zone and around your state\'s rules. Free first week.')
@section('content')
    <script type="application/ld+json">{!! json_encode(['@@context' => 'https://schema.org', '@type' => 'Service', 'name' => 'Real Estate Virtual Assistants in All 50 States', 'serviceType' => 'Real estate virtual assistant', 'url' => url()->current(), 'areaServed' => ['@type' => 'Country', 'name' => 'United States'], 'provider' => ['@type' => 'Organization', 'name' => config('company.legal_name'), 'url' => url('/')]], JSON_UNESCAPED_SLASHES) !!}</script>
    @php($h2 = 'text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight')

    @include('partials.photo-hero', [
        'photo' => 'Images/bg/cities/usa.webp',
        'title' => 'Real Estate Virtual Assistants in All 50 States',
        'text' => 'One dedicated assistant for your listings, CRM, paperwork and marketing. They work your hours, and around the rules of your state.',
        'second' => ['Find your state', '#states'],
        'note' => 'We work remotely, so you get the same service in Miami, Boise or anywhere else.',
    ])

    <section class="cd-photo bg-white py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'day'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel">
                <h2 class="{{ $h2 }} text-slate-900 mb-4">Your workday, in your time zone</h2>
                <p class="text-lg text-slate-600 leading-relaxed max-w-3xl mb-8">Your assistant is online from 9:00 AM to 6:00 PM where you are. Clients and lenders reach someone while your office is open.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 border-t border-slate-300 py-7">
                    @foreach ([
                        ['Eastern', 'New York, Florida, Georgia, North Carolina and more'],
                        ['Central', 'Texas, Illinois, Tennessee, Minnesota and more'],
                        ['Mountain', 'Colorado, Utah, Arizona, Idaho and more'],
                        ['Pacific', 'California, Washington, Oregon, Nevada and more'],
                    ] as [$zone, $places])
                        <div>
                            <h3 class="text-2xl font-bold tracking-tight text-blue-700 mb-1">{{ $zone }}</h3>
                            <p class="text-slate-600 leading-relaxed">{{ $places }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="text-slate-600 border-t border-slate-300 pt-5">In Alaska or Hawaii? Tell us your hours and we will plan around them.</p>
            </div>
        </div>
    </section>

    <section id="states" class="bg-slate-950 py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="{{ $h2 }} text-white mb-4">See the rules for your state</h2>
            <p class="text-lg text-slate-300 leading-relaxed max-w-3xl mb-10">Contract dates and assistant rules change at the state line. These guides show what your assistant tracks, and what stays with you.</p>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach (config('states') as $slug => $state)
                    <a href="{{ route('city', $slug) }}" class="group relative block h-48 rounded-2xl overflow-hidden">
                        <img src="{{ asset($state['photo']) }}" alt="" loading="lazy" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition">
                        <span class="absolute inset-0" style="background: linear-gradient(to top, rgba(2, 6, 23, .9), rgba(2, 6, 23, .1) 65%)"></span>
                        <span class="absolute bottom-4 left-4 text-xl font-bold text-white">{{ $state['city'] }}</span>
                    </a>
                @endforeach
                <a href="{{ route('contact') }}" class="flex flex-col justify-center h-48 rounded-2xl bg-blue-600 hover:bg-blue-500 text-white p-6 transition">
                    <span class="text-xl font-bold mb-1">Another state?</span>
                    <span>We work there too. Ask us about yours.</span>
                </a>
            </div>
            <p class="text-slate-300 mt-8">City guides:
                @foreach (config('cities') as $slug => $c)<a href="{{ route('city', $slug) }}" class="font-semibold text-cyan-300 underline">{{ $c['city'] }}</a>{{ $loop->last ? '.' : ($loop->remaining === 1 ? ' and ' : ', ') }}@endforeach
            </p>
        </div>
    </section>

    <section class="cd-photo bg-slate-100 py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'plans'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel">
                <h2 class="{{ $h2 }} text-slate-900 mb-4">How we start in your state</h2>
                <p class="text-lg text-slate-600 leading-relaxed max-w-3xl mb-8">The first week is free, so you can see the work before you decide.</p>
                <ol>
                @foreach ([
                    ['Agree the limits', 'You and your broker tell us what an unlicensed assistant may do in your state. We write it down as two lists: what we do, and what we pass to you.'],
                    ['Load your forms and dates', 'We build your checklist from the contract and disclosure forms you use, and you approve it before we start.'],
                    ['Take over the daily work', 'Your assistant starts with the tasks that interrupt you most, then adds more as you get comfortable.'],
                ] as [$title, $text])
                    <li class="grid grid-cols-1 lg:grid-cols-4 gap-3 lg:gap-8 py-7 border-t border-slate-300">
                        <h3 class="text-2xl font-bold tracking-tight text-blue-700">{{ $loop->iteration }}. {{ $title }}</h3>
                        <p class="lg:col-span-2 text-lg text-slate-600 leading-relaxed">{{ $text }}</p>
                    </li>
                @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section class="cd-photo bg-slate-100 py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'listing'])
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <div class="cd-panel">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 mb-4">What you can hand off</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach (array_diff_key(config('real-estate-services'), ['cold-calling' => 1]) as $slug => $service)
                        <a href="{{ route('services.show', $slug) }}" class="px-3 py-1.5 rounded-full bg-blue-100 hover:bg-blue-200 text-blue-900 text-sm font-semibold transition">{{ $service['title'] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="cd-panel">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 mb-6">Common questions</h2>
                @foreach ([
                    ['Does my assistant need a license in my state?', 'Not for admin work. Showing homes, negotiating and giving advice stay with you. Some states also limit calls to find new clients, so we check with your broker first.'],
                    ['Can one assistant cover two states?', 'Yes, if you are licensed in both. Your assistant keeps a separate checklist for each state, so forms and dates never get mixed.'],
                    ['Do you have an office near me?', 'No. Our team works remotely, in US business hours.'],
                ] as [$q, $a])
                    <h3 class="text-xl font-bold text-slate-900 mb-2 border-t border-slate-300 pt-5">{{ $q }}</h3>
                    <p class="text-slate-600 leading-relaxed mb-6">{{ $a }}</p>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.cta-band', ['title' => 'Try an Assistant in Your State', 'text' => 'Your first week is free, and every new client also gets a free cinematic listing video.'])
@endsection
