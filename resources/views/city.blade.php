@extends('layouts.app')
@section('title', 'Real Estate Virtual Assistant for '.$city['city'].' Agents')
@section('meta_description', $city['intro'])
@section('content')
    @php($h2 = 'text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight')

    @include('partials.photo-hero', [
        'photo' => $city['photo'],
        'title' => 'Real Estate Virtual Assistant for '.$city['city'].' Agents',
        'text' => $city['intro'],
        'second' => ['See sample work', route('sample-work')],
        'note' => 'We work remotely and do not have an office in '.$city['city'].'.',
    ])

    <section class="cd-photo bg-white py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'plans'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel">
                <h2 class="{{ $h2 }} text-slate-900 mb-4">{{ $city['dates_title'] }}</h2>
                <p class="text-lg text-slate-600 leading-relaxed max-w-3xl mb-8">{{ $city['dates_text'] }}</p>
                @foreach ($city['dates'] as [$when, $title, $rule, $help])
                    <div class="grid grid-cols-1 lg:grid-cols-4 gap-3 lg:gap-8 py-7 border-t border-slate-300">
                        <div class="text-2xl md:text-3xl font-bold tracking-tight text-blue-700">{{ $when }}</div>
                        <div class="lg:col-span-2">
                            <h3 class="text-xl font-bold text-slate-900 mb-1">{{ $title }}</h3>
                            <p class="text-lg text-slate-600 leading-relaxed">{{ $rule }}</p>
                        </div>
                        <div class="text-slate-800 leading-relaxed"><span class="block font-bold text-slate-900">Your assistant</span>{{ $help }}</div>
                    </div>
                @endforeach
                <p class="text-sm text-slate-600 border-t border-slate-300 pt-5">Source: <a href="{{ $city['source'][1] }}" target="_blank" rel="noopener" class="text-blue-700 underline">{{ $city['source'][0] }}</a>. General information, not legal advice. Forms change, and your signed contract and your broker always come first.</p>
            </div>
        </div>
    </section>

    <section class="cd-photo bg-slate-950 py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'inbox', 'tone' => 'dark'])
        <div class="max-w-7xl mx-auto px-6">
        <div class="cd-panel grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16">
            <div>
                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white mb-4">{{ $city['local_title'] }}</h2>
                <p class="text-lg text-slate-300 leading-relaxed">{{ $city['local'] }}</p>
            </div>
            <dl>
                @foreach ([
                    ['Working hours', '9:00 AM to 6:00 PM, '.$city['zone']],
                    ['Local MLS', $city['mls']],
                    ['Your CRM', 'Follow Up Boss, kvCORE, BoldTrail, HubSpot or your own'],
                    ['Commitment', 'Month to month, after a 1-week free trial'],
                ] as [$label, $value])
                    <div class="py-4 {{ $loop->first ? '' : 'border-t border-slate-600' }}">
                        <dt class="text-slate-300">{{ $label }}</dt>
                        <dd class="text-xl font-bold text-white">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
        </div>
    </section>

    <section class="cd-photo bg-slate-100 py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'listing'])
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <div class="cd-panel">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 mb-4">What else you can hand off</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach (config('real-estate-services') as $slug => $service)
                        <a href="{{ route('services.show', $slug) }}" class="px-3 py-1.5 rounded-full bg-blue-100 hover:bg-blue-200 text-blue-900 text-sm font-semibold transition">{{ $service['title'] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="cd-panel">
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 mb-3">{{ $city['faq'][0] }}</h2>
                <p class="text-lg text-slate-600 leading-relaxed mb-6">{{ $city['faq'][1] }}</p>
                <p class="text-slate-600 border-t border-slate-300 pt-5">Working somewhere else? We support agents across the US, including
                    @foreach (array_diff_key(config('cities'), [$slugName => 1]) as $other => $o)<a href="{{ route('city', $other) }}" class="font-semibold text-blue-700 underline">{{ $o['city'] }}</a>{{ $loop->last ? '.' : ($loop->remaining === 1 ? ' and ' : ', ') }}@endforeach
                </p>
            </div>
        </div>
    </section>

    @include('partials.cta-band', ['title' => 'Try an Assistant on Your Next '.$city['city'].' Deal', 'text' => 'Your first week is free, and every new client also gets a free cinematic listing video.'])
@endsection
