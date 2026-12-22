@extends('layouts.app')
@section('title', 'Inside Cloud Dextra: How Your VA Works')
@section('meta_description', 'See how a Cloud Dextra real estate virtual assistant works: the tools on the desk, an example day in your US time zone, and how your account manager keeps the work on track.')
@section('content')
    @php
        $bookUrl = config('site.booking_url') ?: route('contact');
        $services = config('real-estate-services');
        $office = config('site.office');
        $desk = [
            ['Your CRM, open all day', 'BoldTrail, kvCORE, Follow Up Boss, HubSpot or whatever you already use.'],
            ['Calendar and inbox', 'Appointments, showings and priority email, checked through the day.'],
            ['Calls and texts', 'Leads hear back during your US business hours.'],
            ['Password manager', 'You share access through tools such as 1Password or LastPass, never raw passwords, and can revoke it in one click.'],
            ['Your task list', 'Calls, listings, paperwork, marketing and more, following the written task plan we send you.'],
        ];
        // Where each number sits on the drawing (left %, top %).
        $pins = [[10, 12], [90, 12], [80.5, 75], [69, 80], [8, 83]];
        // Example day. The last item lists service slugs from config/real-estate-services.php.
        $day = [
            ['9:00', 'AM', 'Inbox and calendar', 'Sorts overnight email, confirms showings and appointments, and files documents.', ['backend-operations']],
            ['9:45', 'AM', 'New leads get a reply', 'Answers web, social and Google leads, books the ones who are ready and re-engages older leads.', ['lead-capture', 'crm-management']],
            ['10:30', 'AM', 'Prospecting calls', 'Calls expired, FSBO and past-client lists after Do Not Call checks, and books appointments on your calendar.', ['cold-calling']],
            ['12:00', 'PM', 'Listings kept up to date', 'Enters new listings, writes descriptions, schedules photographers and collects showing feedback.', ['mls-listing-management']],
            ['1:30', 'PM', 'Deals moving to closing', 'Tracks every deadline, collects signatures and coordinates with the lender, title and the other agent.', ['transaction-coordination']],
            ['2:45', 'PM', 'Posts and videos', 'Designs Just Listed and Open House graphics, edits listing tours and Reels, and schedules posts.', ['social-media-management', 'video-editing']],
            ['4:00', 'PM', 'Email, website and Google', 'Prepares newsletters, updates your website, and works on local search and your Google profile.', ['email-marketing', 'website-management', 'seo', 'google-business-profile']],
            ['5:15', 'PM', 'CRM clean-up', 'Logs the day\'s notes, moves leads to the right stage and records the work for your weekly report.', ['crm-management']],
        ];
        $roles = [
            ['You', 'Set the priorities and approve anything that goes out in your name.', 'bg-blue-100 text-slate-900', 'text-slate-700'],
            ['Your account manager', 'Checks quality, keeps the plan on track and is your point of contact.', 'bg-blue-700 text-white', 'text-blue-100'],
            ['Your assistant', 'The same person every day, working inside your own CRM and tools.', 'bg-slate-900 text-white', 'text-slate-300'],
        ];
        $receive = [
            ['Within 48 hours', 'A written task plan', 'What we take over, in what order, before work begins.'],
            ['Every week', 'A progress report', 'What was done and the time it saved you.'],
            ['From day one', 'One person to contact', 'Your account manager answers questions and changes priorities.'],
            ['When someone is away', 'Cover for your work', 'Your account manager covers when needed, so tasks keep moving.'],
        ];
        $h2 = 'text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight';
    @endphp

    {{-- Hero --}}
    <section class="relative bg-slate-950 overflow-hidden">
        <img src="{{ asset($office['hero'] ?: 'Images/bg/home.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/80 to-slate-950/40"></div>
        <div class="relative max-w-7xl mx-auto px-6 py-20 md:py-36">
            <h1 class="text-4xl sm:text-6xl md:text-7xl font-extrabold text-white tracking-tight mb-6">Inside Cloud Dextra</h1>
            <p class="text-lg md:text-xl text-slate-200 max-w-xl leading-relaxed mb-8">Our assistants work together from one office in Islamabad, during your US business hours. See the desk, the day and the people behind the work.</p>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ $bookUrl }}" @if (config('site.booking_url')) target="_blank" rel="noopener" @endif class="px-8 py-4 rounded-full bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-center transition">Start Your 1-Week Free Trial</a>
                <a href="#day" class="px-8 py-4 rounded-full border border-slate-400 text-white font-bold text-center hover:border-cyan-400 hover:text-cyan-300 transition">See a VA's day</a>
            </div>
        </div>
    </section>

    {{-- Real office and team photos. Hidden until config/site.php has them. --}}
    @if (count($office['gallery']))
        <section class="cd-photo bg-white py-16 md:py-24">
            @include('partials.section-bg', ['photo' => 'office'])
            <div class="max-w-7xl mx-auto px-6">
                <h2 class="reveal {{ $h2 }} text-slate-900 mb-4">One office, one team</h2>
                <p class="text-lg text-slate-600 max-w-2xl leading-relaxed mb-10">Not scattered home desks. Working side by side makes it easier to train, check quality and keep your data secure.</p>
                <div class="grid grid-cols-1 sm:grid-cols-6 gap-4">
                    @foreach ($office['gallery'] as $photo)
                        {{-- Rows alternate wide + narrow, then two equal; a last photo alone fills its row. --}}
                        @php($span = $loop->last && $loop->index % 2 === 0 ? 'sm:col-span-6' : ['sm:col-span-4', 'sm:col-span-2', 'sm:col-span-3', 'sm:col-span-3'][$loop->index % 4])
                        <figure class="relative overflow-hidden rounded-2xl bg-slate-900 h-72 md:h-96 {{ $span }}">
                            <img src="{{ asset($photo['photo']) }}" alt="{{ $photo['caption'] }}" loading="lazy" class="w-full h-full object-cover">
                            <figcaption class="absolute inset-x-0 bottom-0 px-5 pb-4 pt-14 bg-gradient-to-t from-slate-950/90 to-transparent text-white font-semibold">{{ $photo['caption'] }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- The desk --}}
    <section class="cd-photo bg-slate-950 py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'laptop', 'tone' => 'dark'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel max-w-3xl mb-10">
            <h2 class="reveal {{ $h2 }} text-white mb-4">What is on your VA's desk</h2>
            <p class="text-lg text-slate-300 leading-relaxed">Everything needed to run your back office, and nothing they should not have access to.</p>
            </div>
            <div class="relative rounded-2xl overflow-hidden mb-10">
                @include('partials.va-desk-illustration')
                @foreach ($pins as $i => [$left, $top])
                    <span aria-hidden="true" style="left: {{ $left }}%; top: {{ $top }}%" class="absolute -translate-x-1/2 -translate-y-1/2 flex items-center justify-center w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-cyan-400 text-slate-950 text-sm font-bold ring-4 ring-slate-950/50">{{ $i + 1 }}</span>
                @endforeach
            </div>
            <ol class="cd-panel grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($desk as [$title, $text])
                    <li class="flex gap-4">
                        <span aria-hidden="true" class="shrink-0 flex items-center justify-center w-8 h-8 rounded-full bg-cyan-400 text-slate-950 text-sm font-bold">{{ $loop->iteration }}</span>
                        <div>
                            <h3 class="text-xl font-bold text-white mb-1">{{ $title }}</h3>
                            <p class="text-slate-300 leading-relaxed">{{ $text }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Example day --}}
    <section id="day" class="cd-photo bg-slate-100 py-16 md:py-24 scroll-mt-20">
        @include('partials.section-bg', ['photo' => 'floor'])
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-16">
            <div>
                <div class="cd-panel lg:sticky lg:top-32">
                    <h2 class="reveal {{ $h2 }} text-slate-900 mb-4">A day in the life of your VA</h2>
                    <p class="text-lg text-slate-600 leading-relaxed">One example day in your time zone, covering all {{ count($services) }} real estate services we offer. Your own plan decides the real mix.</p>
                    @if ($office['day'])
                        <img src="{{ asset($office['day']) }}" alt="A Cloud Dextra assistant at work" loading="lazy" class="mt-8 w-full h-80 object-cover rounded-2xl">
                    @endif
                </div>
            </div>
            <ol class="cd-panel lg:col-span-2">
                @foreach ($day as [$time, $half, $title, $text, $slugs])
                    <li class="flex flex-col sm:flex-row gap-2 sm:gap-8 py-6 border-t border-slate-300">
                        <div class="sm:w-32 shrink-0 text-3xl font-bold tracking-tight text-blue-700">{{ $time }} <span class="text-sm tracking-normal text-slate-600">{{ $half }}</span></div>
                        <div>
                            <h3 class="text-xl md:text-2xl font-bold text-slate-900 mb-2">{{ $title }}</h3>
                            <p class="text-slate-600 text-lg leading-relaxed mb-3">{{ $text }}</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($slugs as $slug)
                                    <a href="{{ route('services.show', $slug) }}" class="px-3 py-1.5 rounded-full bg-blue-100 hover:bg-blue-200 text-blue-900 text-sm font-semibold transition">{{ $services[$slug]['title'] }}</a>
                                @endforeach
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- How we manage --}}
    <section class="cd-photo bg-white py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'consult'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel max-w-3xl mb-10">
            <h2 class="reveal {{ $h2 }} text-slate-900 mb-4">How we manage your VA</h2>
            <p class="text-lg text-slate-600 leading-relaxed">You get a dedicated assistant, and an account manager who makes sure the work is right.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-14">
                @foreach ($roles as [$title, $text, $card, $sub])
                    <div class="rounded-2xl p-7 {{ $card }}">
                        <h3 class="text-2xl font-bold mb-3">{{ $title }}</h3>
                        <p class="text-lg leading-relaxed {{ $sub }}">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
            <div class="cd-panel">
            <h3 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight mb-8">What you receive</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
                @foreach ($receive as [$when, $title, $text])
                    <div class="border-t-4 border-blue-600 pt-5">
                        <div class="font-semibold text-blue-700 mb-1">{{ $when }}</div>
                        <h4 class="text-xl font-bold text-slate-900 mb-2">{{ $title }}</h4>
                        <p class="text-slate-600 leading-relaxed">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
            <p class="text-lg text-slate-700 leading-relaxed">Every account is covered by an NDA, and your assistant only gets the access your tasks need. <a href="{{ route('security') }}" class="font-semibold text-blue-700 underline hover:text-blue-900">Read about trust and security</a></p>
            </div>
        </div>
    </section>

    @include('partials.cta-band', ['title' => 'Put a VA to Work for a Week, Free', 'text' => 'Every new client also gets a free cinematic listing video. Or book a free strategy call and we will map the tasks to hand off first.'])
@endsection
