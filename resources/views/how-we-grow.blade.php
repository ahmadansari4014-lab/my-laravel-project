@extends('layouts.app')

@section('title', 'How We Grow Our Clients | Cloud Dextra')
@section('meta_description', 'The step-by-step system Cloud Dextra uses to grow real estate agents: lead follow-up, social media, SEO, Google Business Profile, listings and video editing.')

@section('content')
    @php($bookUrl = config('site.booking_url') ?: route('contact'))
    @php($pillars = [
        ['id' => 'brand', 'photo' => 'brand', 'stage' => 'Start', 'title' => 'We Build Your Brand Kit and Content Plan', 'mock' => 'brand', 'slug' => 'social-media-management',
         'intro' => 'Before onboarding, every new client gets a brand kit and a full month of social media planned. Everything we make after that looks and sounds like you.',
         'steps' => [['Brand kit', 'Logo versions, color palette, fonts and contrast rules, so every post, flyer and video matches.'], ['Business card and templates', 'Ready-to-use designs for posts, stories and listing graphics in your colors.'], ['30-day content planner', 'A week-by-week plan: fun facts, Reels, new listings, tips, testimonials, market reports and more.'], ['Your approval', 'You review the kit and the plan, and we adjust until you are happy.'], ['Ready to launch', 'Your assistant and designers start the month with everything in place.']]],
        ['id' => 'seo', 'photo' => 'seo', 'stage' => 'Get found', 'title' => 'We Rank Your Website on Google', 'mock' => 'seo', 'slug' => 'seo',
         'intro' => 'When a buyer searches "homes for sale in your city", we want your website to show up. We focus on the local searches people in your market actually type.',
         'steps' => [['SEO audit', 'Speed, pages, broken links and your current rankings, compared with the top local agents.'], ['Keyword plan', 'City, neighborhood and "sell my house" searches, picked for your market.'], ['On-page fixes and content', 'Titles, page text, neighborhood guides and blog posts that answer buyer and seller questions.'], ['Local citations and links', 'Your name, address and phone listed the same way across trusted directories.'], ['Monthly report', 'Rankings, visitors and leads from search. SEO takes months and depends on many factors, so we report honestly.']]],
        ['id' => 'gmb', 'photo' => 'maps', 'stage' => 'Get found', 'title' => 'We Optimize Your Google Business Profile', 'mock' => 'gmb', 'slug' => 'google-business-profile',
         'intro' => 'Your Google profile is often the first thing a local client sees, in Maps and in search. An active, complete profile builds trust before they ever call.',
         'steps' => [['Profile review', 'Categories, service areas, hours, description and photos.'], ['Full optimization', 'Every field completed and matched to your website and listings.'], ['Weekly posts and photos', 'New listings, sold homes, open houses and market updates.'], ['Reviews', 'We help you ask happy clients for reviews and reply to every one.'], ['Monthly insights', 'Calls, website clicks and direction requests from your profile.']]],
        ['id' => 'social', 'photo' => 'social', 'stage' => 'Attract', 'title' => 'We Grow Your Social Media', 'mock' => 'social', 'slug' => 'social-media-management',
         'intro' => 'Buyers and sellers pick the agent they already know. Consistent, on-brand posts keep you top of mind, without you spending your evenings on it.',
         'steps' => [['Brand and market review', 'Your brand, your area and what works for local agents.'], ['Monthly content calendar', 'Listings, Reels, tips and market updates, approved by you first.'], ['Design and scheduling', 'Graphics, captions and hashtags, posted on Instagram, Facebook and LinkedIn.'], ['Engagement', 'Replies to comments and messages, and leads passed to your CRM.'], ['Monthly summary', 'Reach, followers, messages and leads from social.']]],
        ['id' => 'video', 'photo' => 'editing', 'stage' => 'Attract', 'title' => 'We Edit Your Listing Videos', 'mock' => 'video', 'slug' => 'video-editing',
         'intro' => 'Video is what stops the scroll. We turn raw footage into cinematic listing tours and Reels that make sellers want to list with you.',
         'steps' => [['Send your footage', 'Upload phone, camera or drone clips to Google Drive or Dropbox.'], ['Cinematic edit', 'Smooth motion, music, color grading, captions and your branding.'], ['Your review', 'You request changes before anything is final.'], ['Every platform', 'Sized for Reels, TikTok, Shorts, YouTube and your listing pages.'], ['Your first video is free', 'Every new client gets one cinematic listing video at no cost.']]],
        ['id' => 'leads', 'photo' => 'headset', 'stage' => 'Convert', 'title' => 'We Follow Up With Every Lead', 'mock' => 'crm', 'slug' => 'crm-management',
         'intro' => 'Most leads go cold because nobody replies fast. Your assistant works your CRM every day, so every new lead gets an answer and old leads come back.',
         'steps' => [['CRM clean-up', 'Duplicates merged, contacts tagged and every lead in the right stage.'], ['Fast first reply', 'New web, social and Google leads answered during your business hours.'], ['Follow-up plan', 'Calls, texts and emails on a set schedule, plus drip campaigns for long-term leads.'], ['Appointments booked', 'Qualified leads are booked straight onto your calendar.'], ['Weekly pipeline report', 'New leads, follow-ups done and appointments set.']]],
        ['id' => 'listings', 'photo' => 'listing', 'stage' => 'Close', 'title' => 'We Manage Your Listings and Transactions', 'mock' => 'listing', 'slug' => 'mls-listing-management',
         'intro' => 'Once you win the listing, we handle the details from MLS entry to closing day, so you can focus on your clients.',
         'steps' => [['MLS input', 'Listing details, descriptions and photo order, approved by you before it goes live.'], ['Marketing launch', 'Just Listed posts, a listing video and an email to your database.'], ['Showings and feedback', 'Showings scheduled and feedback collected for your sellers.'], ['Contract to close', 'Deadlines tracked, and lender, title and the other agent kept up to date.'], ['After closing', 'A review request and a past-client follow-up plan, so they come back and refer you.']]],
    ])

    {{-- Hero --}}
    <section class="relative bg-slate-950 overflow-hidden">
        <img src="{{ asset('Images/bg/grow.jpg') }}?v=3" alt="" class="absolute inset-0 w-full h-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/80 via-slate-950/80 to-slate-950"></div>
        @include('partials.hero-glow', ['chips' => [['🎨', 'Brand kit'], ['🔍', 'Get found'], ['📣', 'Attract'], ['💬', 'Convert']]])
        <div class="relative z-10 max-w-4xl mx-auto px-6 py-24 md:py-32 text-center">
            <span class="reveal text-cyan-300 font-bold tracking-widest uppercase text-xs sm:text-sm mb-6 inline-block border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 rounded-full">Our growth system</span>
            <h1 class="reveal text-4xl sm:text-5xl md:text-6xl font-extrabold text-white mb-6 tracking-tight">How We Grow <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Our Clients</span></h1>
            <p class="reveal text-lg sm:text-xl text-slate-300 leading-relaxed mb-10" style="--reveal-delay:120ms">One connected system that helps buyers and sellers find you, keeps you in front of them, and turns them into appointments and closings.</p>
            <div class="reveal flex flex-col sm:flex-row gap-4 justify-center" style="--reveal-delay:200ms">
                <a href="{{ route('contact') }}?offer=free-trial" class="px-7 py-3.5 rounded-full bg-cyan-400 text-slate-900 font-bold hover:bg-cyan-300 transition-colors">Start Your 1-Week Free Trial</a>
                <a href="#system" class="px-7 py-3.5 rounded-full border border-slate-600 text-white font-bold hover:border-cyan-400 transition-colors">See the System</a>
            </div>
        </div>
    </section>

    {{-- The system at a glance --}}
    <section id="system" class="cd-photo bg-white py-20">
        @include('partials.section-bg', ['photo' => 'process'])
        <div class="max-w-6xl mx-auto px-6">
            <div class="cd-panel reveal text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">The System at a Glance</h2>
                <p class="text-slate-600 leading-relaxed">Each part feeds the next. Click a step to jump to the details.</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                @foreach ($pillars as $p)
                    <a href="#{{ $p['id'] }}" class="reveal group rounded-3xl border border-slate-200 bg-slate-50 p-5 text-center hover:bg-slate-900 hover:border-slate-900 transition-all duration-300" style="--reveal-delay:{{ $loop->index * 70 }}ms">
                        <div class="w-10 h-10 mx-auto rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 text-white font-bold flex items-center justify-center mb-3">{{ $loop->iteration }}</div>
                        <div class="text-xs font-bold uppercase tracking-widest text-blue-600 group-hover:text-cyan-300 mb-1">{{ $p['stage'] }}</div>
                        <div class="font-bold text-slate-900 group-hover:text-white leading-snug">{{ \Illuminate\Support\Str::after($p['title'], 'We ') }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pillars --}}
    @foreach ($pillars as $p)
        <section id="{{ $p['id'] }}" class="cd-photo scroll-mt-24 py-20 md:py-24 {{ $loop->even ? 'bg-slate-50' : 'bg-slate-900' }}">
            @include('partials.section-bg', ['photo' => $p['photo'], 'tone' => $loop->even ? 'light' : 'dark'])
            <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="cd-panel reveal {{ $loop->even ? 'lg:order-2' : '' }}">
                    <p class="text-sm font-bold uppercase tracking-widest mb-3 {{ $loop->even ? 'text-blue-600' : 'text-cyan-400' }}">Step {{ $loop->iteration }} &middot; {{ $p['stage'] }}</p>
                    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight mb-5 {{ $loop->even ? 'text-slate-900' : 'text-white' }}">{{ $p['title'] }}</h2>
                    <p class="text-lg leading-relaxed mb-8 {{ $loop->even ? 'text-slate-600' : 'text-slate-300' }}">{{ $p['intro'] }}</p>
                    <ol class="space-y-4 mb-8">
                        @foreach ($p['steps'] as [$step, $text])
                            <li class="flex items-start gap-4">
                                <span class="w-8 h-8 shrink-0 rounded-full bg-cyan-400 text-slate-900 text-sm font-bold flex items-center justify-center">{{ $loop->iteration }}</span>
                                <div>
                                    <div class="font-bold {{ $loop->parent->even ? 'text-slate-900' : 'text-white' }}">{{ $step }}</div>
                                    <p class="{{ $loop->parent->even ? 'text-slate-600' : 'text-slate-400' }}">{{ $text }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <a href="{{ route('services.show', $p['slug']) }}" class="font-bold {{ $loop->even ? 'text-blue-600 hover:text-blue-800' : 'text-cyan-400 hover:text-cyan-300' }}">See the full service &rarr;</a>
                </div>
                <div class="reveal {{ $loop->even ? 'lg:order-1' : '' }}" style="--reveal-delay:150ms">
                    <div class="relative max-w-lg mx-auto">
                        <div class="absolute -inset-6 rounded-full bg-gradient-to-tr from-blue-600/30 to-cyan-400/20 blur-3xl" aria-hidden="true"></div>
                        <div class="relative cd-float">
                            @if ($p['mock'] === 'brand')
                                @include('partials.brand-kit-sample')
                            @else
                                @include('partials.re-mockups', ['type' => $p['mock'], 'size' => 'lg'])
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    @include('partials.crm-showcase')

    {{-- How it all connects --}}
    <section class="cd-photo bg-white py-20">
        @include('partials.section-bg', ['photo' => 'start'])
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="cd-panel cd-fit reveal text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-10">How It All Brings You Leads</h2>
            <div class="reveal flex flex-wrap items-center justify-center gap-3 text-sm sm:text-base font-bold">
                @foreach (['Your brand kit and content plan', 'Google and SEO bring visitors', 'Social and video build trust', 'Your site captures the lead', 'Your assistant follows up fast', 'Appointments on your calendar', 'Listings and closings handled', 'Happy clients refer you'] as $link)
                    <span class="rounded-full bg-slate-900 text-white px-5 py-3">{{ $link }}</span>
                    @unless ($loop->last)<span class="text-cyan-500 text-xl" aria-hidden="true">&rarr;</span>@endunless
                @endforeach
            </div>
            <p class="cd-panel reveal mt-10 text-slate-600 max-w-3xl mx-auto">You get one account manager for the whole system and one weekly report, so you always know what was done and what is next.</p>
        </div>
    </section>

    @include('partials.cta-band', ['title' => 'Want This System Working for You?', 'text' => null])
@endsection
