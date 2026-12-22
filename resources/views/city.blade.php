@extends('layouts.app')
@section('title', $city['title'] ?? 'Real Estate Virtual Assistant for '.$city['city'].' Agents')
@section('meta_description', $city['intro'])
@section('content')
    <script type="application/ld+json">{!! json_encode(['@@context' => 'https://schema.org', '@type' => 'Service', 'name' => 'Real Estate Virtual Assistant for '.$city['city'].' Agents', 'serviceType' => 'Real estate virtual assistant', 'description' => $city['intro'], 'url' => url()->current(), 'areaServed' => ['@type' => config("states.$slugName") ? 'State' : 'City', 'name' => $city['city']], 'provider' => ['@type' => 'Organization', 'name' => config('company.legal_name'), 'url' => url('/')]], JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode(['@@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $city['city'], 'item' => url()->current()],
    ]], JSON_UNESCAPED_SLASHES) !!}</script>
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

    @isset($city['rules'])
    <section class="cd-photo bg-slate-100 py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'desk'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel">
                <h2 class="{{ $h2 }} text-slate-900 mb-4">What an assistant can do in {{ $city['city'] }}</h2>
                <p class="text-lg text-slate-600 leading-relaxed max-w-3xl mb-8">{{ $city['rules']['text'] }}</p>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 py-7 border-t border-slate-300">
                    @foreach (['Your assistant can' => 'can', 'Stays with a license holder' => 'licensed'] as $heading => $key)
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $heading }}</h3>
                            <ul style="padding-left: 1.25rem" class="list-disc space-y-2 text-lg text-slate-600 leading-relaxed">
                                @foreach ($city['rules'][$key] as $item)<li>{{ $item }}</li>@endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
                <p class="text-sm text-slate-600 border-t border-slate-300 pt-5">Source: <a href="{{ $city['rules']['source'][1] }}" target="_blank" rel="noopener" class="text-blue-700 underline">{{ $city['rules']['source'][0] }}</a>. General information, not legal advice. Your broker decides what your assistant may do. @if (in_array($slugName, ['texas', 'florida', 'california']))<a href="{{ route('blog.show', 'what-can-an-unlicensed-real-estate-assistant-do') }}" class="text-blue-700 underline">Compare Texas, Florida and California</a>.@endif</p>
            </div>
        </div>
    </section>
    @endisset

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
                    @foreach (array_diff_key(config('real-estate-services'), array_flip($city['hide_services'] ?? [])) as $slug => $service)
                        <a href="{{ route('services.show', $slug) }}" class="px-3 py-1.5 rounded-full bg-blue-100 hover:bg-blue-200 text-blue-900 text-sm font-semibold transition">{{ $service['title'] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="cd-panel">
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 mb-3">{{ $city['faq'][0] }}</h2>
                <p class="text-lg text-slate-600 leading-relaxed mb-6">{{ $city['faq'][1] }}</p>
                <p class="text-slate-600 border-t border-slate-300 pt-5">Working somewhere else? We support agents across the US, including
                    @foreach (array_diff_key(config('states') + config('cities'), [$slugName => 1]) as $other => $o)<a href="{{ route('city', $other) }}" class="font-semibold text-blue-700 underline">{{ $o['city'] }}</a>{{ $loop->last ? '.' : ($loop->remaining === 1 ? ' and ' : ', ') }}@endforeach
                </p>
            </div>
        </div>
    </section>

    @include('partials.cta-band', ['title' => 'Try an Assistant on Your Next '.$city['city'].' Deal', 'text' => 'Your first week is free, and every new client also gets a free cinematic listing video.'])
@endsection
