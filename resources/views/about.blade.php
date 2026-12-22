@extends('layouts.app')

@section('title', 'About Us: Real Estate Virtual Assistants')
@section('meta_description', 'Meet Cloud Dextra LLC, a New Mexico company that gives real estate agents a dedicated, trained virtual assistant and an account manager, working remotely during US business hours.')

@section('content')
    @php
        $bookUrl = config('site.booking_url') ?: route('contact');
        $services = config('real-estate-services');
        $founder = config('site.founder');
        $team = config('site.team');
        // Service slugs come from config/real-estate-services.php.
        $groups = [
            ['Win and keep clients', 'New leads get a quick reply, and past clients keep hearing from you.', ['lead-capture', 'cold-calling', 'crm-management']],
            ['Run the back office', 'Listings, paperwork and deadlines stay on track from contract to close.', ['mls-listing-management', 'transaction-coordination', 'backend-operations']],
            ['Get found and remembered', 'Your brand shows up on social, on Google and in the inbox.', ['social-media-management', 'video-editing', 'email-marketing', 'website-management', 'seo', 'google-business-profile']],
        ];
        $promises = [
            ['The same person every day', 'You work with one dedicated assistant who learns your business, not a rotating pool.'],
            ['Someone checks the work', 'Your account manager checks quality and covers when your assistant is away.'],
            ['You always know what got done', 'A written task plan within 48 hours, then a report every week.'],
            ['Your logins stay yours', 'Access goes through password managers, and you can remove it in one click.'],
            ['You are free to leave', 'Plans are month-to-month. Change or cancel with 14 days\' notice.'],
            ['Try it before you pay', 'Every new client starts with a 1-week free trial.'],
        ];
        $specialists = [
            ['Website specialists', 'Agent websites, listing pages and lead forms.'],
            ['Marketing specialists', 'Social media, newsletters, local SEO and Google.'],
            ['Video editors', 'Cinematic listing videos, tours and Reels.'],
            ['Bookkeepers', 'QuickBooks, invoicing and monthly reports.'],
        ];
        // The two real estate clients. Quotes live in config/testimonials.php.
        $reviews = collect(config('testimonials'))->whereIn('name', ['Shane Paiz', 'Jason Burtch']);
        $h2 = 'text-3xl md:text-5xl font-extrabold tracking-tight';
    @endphp

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-slate-950">
        <img src="{{ asset('Images/bg/about.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/80 via-slate-900/60 to-slate-900"></div>
        <div class="relative z-10 max-w-5xl mx-auto px-6 py-20 md:py-36 text-center">
            <h1 class="reveal text-4xl sm:text-5xl md:text-7xl font-extrabold text-white mb-6 tracking-tight">
                The Team Behind <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Busy Real Estate Agents</span>
            </h1>
            <p class="text-base sm:text-xl text-slate-200 max-w-3xl mx-auto leading-relaxed mb-8">
                Cloud Dextra gives you a dedicated, trained virtual assistant and an account manager, so the calls, CRM, paperwork and marketing get done while you are with clients.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ $bookUrl }}" @if (config('site.booking_url')) target="_blank" rel="noopener" @endif class="w-full sm:w-auto px-8 py-4 rounded-full bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold transition">Start Your 1-Week Free Trial</a>
                <a href="{{ route('inside') }}" class="w-full sm:w-auto px-8 py-4 rounded-full border border-slate-400 text-white font-bold hover:border-cyan-400 hover:text-cyan-300 transition">See How Your VA Works</a>
            </div>
        </div>
    </section>

    {{-- Facts and story --}}
    <section class="cd-photo pb-24" style="display: flow-root">
        @include('partials.section-bg', ['photo' => 'office'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="relative z-20 -mt-12 mb-16 bg-slate-900 border border-slate-700 rounded-3xl p-6 sm:p-10 shadow-2xl grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8 text-center">
                @foreach (config('site.stats') as $stat)
                    <div>
                        <div class="text-2xl sm:text-3xl md:text-4xl font-black text-white mb-2 leading-tight">{{ $stat['value'] }}</div>
                        <p class="text-slate-300 text-sm font-semibold">{{ $stat['label'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <img src="{{ asset('Images/bg/sections/meetings.webp') }}" alt="" class="w-full h-72 md:h-96 object-cover rounded-3xl shadow-2xl">
                <div class="cd-panel">
                    <h2 class="{{ $h2 }} text-slate-900 mb-6">Our Story</h2>
                    <p class="text-lg text-slate-600 leading-relaxed mb-4">We started Cloud Dextra because good agents were spending their best hours on work that does not earn them money: CRM updates, transaction paperwork, listing input and slow lead follow-up.</p>
                    <p class="text-lg text-slate-600 leading-relaxed mb-6">So we built a team that takes that work over. Our mission is simple: give every agent the support of a full back office, without the cost of building one.</p>
                    <p class="text-xl font-bold text-blue-700">You handle your clients. We handle everything behind them.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- What we do --}}
    <section class="cd-photo bg-slate-900 py-20 md:py-24">
        @include('partials.section-bg', ['photo' => 'desk', 'tone' => 'dark'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel max-w-3xl mb-10">
                <h2 class="reveal {{ $h2 }} text-white mb-4">What We Do</h2>
                <p class="text-lg text-slate-300 leading-relaxed">{{ count($services) }} real estate services, handled by one team. Tap any service to see what is included.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($groups as [$title, $text, $slugs])
                    <div class="rounded-3xl bg-white p-8">
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">{{ $title }}</h3>
                        <p class="text-slate-600 leading-relaxed mb-6">{{ $text }}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($slugs as $slug)
                                <a href="{{ route('services.show', $slug) }}" class="px-3 py-1.5 rounded-full bg-blue-100 hover:bg-blue-200 text-blue-900 text-sm font-semibold transition">{{ $services[$slug]['title'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- What clients can count on --}}
    <section class="cd-photo bg-white py-20 md:py-24">
        @include('partials.section-bg', ['photo' => 'consult'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel">
                <h2 class="reveal {{ $h2 }} text-slate-900 mb-10">What You Can Count On</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($promises as [$title, $text])
                        <div class="border-t border-slate-300 pt-6">
                            <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $title }}</h3>
                            <p class="text-slate-600 leading-relaxed">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Team. The founder note and team photos appear once config/site.php has them. --}}
    <section class="cd-photo bg-slate-900 py-20 md:py-24">
        @include('partials.section-bg', ['photo' => 'team', 'tone' => 'dark'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel max-w-3xl mb-10">
                <h2 class="reveal {{ $h2 }} text-white mb-4">Who Works on Your Account</h2>
                <p class="text-lg text-slate-300 leading-relaxed">Two people who know your business, with specialists behind them when you need more.</p>
            </div>
            @if ($founder['name'])
                <div class="mb-6 rounded-3xl bg-slate-900 border border-slate-700 p-8 flex flex-col md:flex-row gap-8 items-center">
                    @if ($founder['photo'])
                        <img src="{{ asset($founder['photo']) }}" alt="{{ $founder['name'] }}" class="w-40 h-40 rounded-full object-cover shrink-0">
                    @endif
                    <div>
                        <blockquote class="text-lg text-slate-200 leading-relaxed mb-4">"{{ $founder['note'] }}"</blockquote>
                        <div class="font-bold text-white">{{ $founder['name'] }}</div>
                        <div class="text-sm text-slate-300">{{ $founder['role'] }}, {{ config('company.legal_name') }}</div>
                    </div>
                </div>
            @endif
            @if (count($team))
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    @foreach ($team as $member)
                        <div class="rounded-3xl bg-white p-6 text-center">
                            <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" class="w-full aspect-square object-cover rounded-2xl mb-4">
                            <div class="font-bold text-slate-900 text-lg">{{ $member['name'] }}</div>
                            <div class="text-slate-600">{{ $member['role'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="rounded-3xl bg-white p-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-3">Your dedicated assistant</h3>
                    <p class="text-lg text-slate-600 leading-relaxed">The same trained person every day, working remotely inside your own CRM, inbox and calendar during your US business hours.</p>
                </div>
                <div class="rounded-3xl bg-blue-700 p-8">
                    <h3 class="text-2xl font-bold text-white mb-3">Your account manager</h3>
                    <p class="text-lg text-blue-100 leading-relaxed">Your point of contact. Checks quality, sends your weekly report and changes priorities when you ask.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($specialists as [$title, $text])
                    <div class="rounded-2xl bg-slate-900 border border-slate-700 p-6">
                        <h3 class="text-xl font-bold text-white mb-2">{{ $title }}</h3>
                        <p class="text-slate-300 leading-relaxed">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Clients --}}
    @if ($reviews->isNotEmpty())
        <section class="cd-photo bg-white py-20 md:py-24">
            @include('partials.section-bg', ['photo' => 'reviews'])
            <div class="max-w-7xl mx-auto px-6">
                <div class="cd-panel flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
                    <h2 class="reveal {{ $h2 }} text-slate-900">What Agents Say</h2>
                    <a href="{{ route('reviews') }}" class="text-blue-600 font-bold hover:text-blue-800 shrink-0">Read all reviews &rarr;</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($reviews as $t)
                        @include('partials.testimonial-card', ['t' => $t])
                    @endforeach
                </div>
                <div class="cd-panel mt-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <p class="text-slate-600 leading-relaxed"><strong class="text-slate-900">{{ config('company.legal_name') }}</strong> is registered in New Mexico: {{ config('company.address.street') }}, {{ config('company.address.suite') }}, {{ config('company.address.city') }}, {{ config('company.address.state') }} {{ config('company.address.zip') }}. Our assistants work remotely.</p>
                    <a href="{{ route('security') }}" class="text-blue-600 font-bold hover:text-blue-800 shrink-0">How we protect your data &rarr;</a>
                </div>
            </div>
        </section>
    @endif

    @include('partials.cta-band', [
        'title' => 'Let Us Take the Busywork Off Your Desk',
        'text' => 'Try a dedicated assistant free for 1 week, plus a free cinematic listing video. Or call us and we will map the tasks to hand off first.',
    ])
@endsection
