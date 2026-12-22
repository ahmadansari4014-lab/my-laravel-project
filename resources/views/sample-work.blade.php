@extends('layouts.app')
@section('title', 'Sample Work: Reports, CRM, Social and Listings')
@section('meta_description', 'See example work from a real estate virtual assistant: a weekly report, a CRM clean-up, a social media calendar and an MLS listing sheet. All details are made up.')
@section('content')
    @php
        $h2 = 'text-3xl sm:text-4xl font-extrabold tracking-tight';
        $numbers = [['New leads', '18'], ['Leads contacted', '18'], ['Appointments booked', '5'], ['Hours worked', '40']];
        $report = [
            ['Leads and CRM', '18 new leads answered and logged. 42 older leads followed up. 5 appointments booked, all on your calendar.'],
            ['Listings', '1 new listing prepared for your approval. Price updated on 1 listing. Feedback collected from 6 showings.'],
            ['Closings', '2 files under contract. Appraisal booked on the first. Waiting for the lender\'s letter on the second.'],
            ['Marketing', '5 posts published, 1 listing video edited and next week\'s posts ready to approve.'],
        ];
        $before = [
            ['jordan sample', 'No stage', 'No phone', 'No next step'],
            ['Jordan Sample', 'New', '(555) 010-0142', 'No next step'],
            ['J. Sample (zillow)', 'New', '(555) 010-0142', 'No next step'],
        ];
        $cleanup = [['Contacts checked', '1,240'], ['Duplicates merged', '186'], ['Missing details found', '94'], ['Leads given a next step', '312']];
        $calendar = [
            ['Mon', 'Market update', 'Reel', 'Three numbers local buyers should know this month'],
            ['Tue', 'Just listed', 'Carousel', 'Eight photos, best room first, link to book a tour'],
            ['Wed', 'Buyer tip', 'Post', 'What to bring to your first lender meeting'],
            ['Thu', 'Behind the scenes', 'Story', 'Getting a home ready for photo day'],
            ['Fri', 'Open house', 'Post and story', 'Time, address and one reason to stop by'],
        ];
        $listing = [['List price', '$465,000'], ['Bedrooms', '4'], ['Bathrooms', '2 full, 1 half'], ['Living area', '2,310 sq ft'], ['Lot', '0.24 acre'], ['Year built', '1998'], ['Garage', '2 cars'], ['Showings', 'By appointment, 2 hours\' notice']];
        $checks = ['Square footage matches the tax record', 'Photos in order, front of the home first', 'Disclosures attached', 'Description checked for fair housing wording', 'Sent to agent for approval'];
    @endphp

    @include('partials.photo-hero', ['photo' => 'Images/bg/sections/results.webp', 'title' => 'See the work before you hire', 'text' => 'Four examples of what your assistant sends you: a weekly report, a CRM clean-up, a social media calendar and a listing sheet.', 'second' => ['Jump to the report', '#report'], 'note' => 'These are examples. The names, homes and numbers are made up and do not show any client\'s results.'])

    <nav aria-label="Samples" class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap gap-x-8 gap-y-2 font-semibold text-blue-700">
            <a href="#report" class="hover:underline">Weekly report</a><a href="#crm" class="hover:underline">CRM clean-up</a><a href="#social" class="hover:underline">Social calendar</a><a href="#listing" class="hover:underline">Listing sheet</a>
        </div>
    </nav>

    <section id="report" class="cd-photo bg-slate-100 py-16 md:py-24 scroll-mt-20">
        @include('partials.section-bg', ['photo' => 'day'])
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <div class="cd-panel">
                <h2 class="{{ $h2 }} text-slate-900 mb-4">Weekly report</h2>
                <p class="text-lg text-slate-600 leading-relaxed">It arrives every week and takes two minutes to read. It starts with what needs you, so nothing waits on a decision you did not know about.</p>
            </div>
            <article class="lg:col-span-2 bg-white rounded-2xl shadow-xl overflow-hidden">
                <header class="bg-slate-900 text-white px-6 md:px-8 py-5 flex flex-wrap justify-between gap-2"><span class="text-xl font-bold">Your week in review</span><span class="text-cyan-300 font-semibold">Example</span></header>
                <div class="p-6 md:p-8">
                    <div class="rounded-xl bg-blue-50 p-5 mb-6">
                        <h3 class="font-bold text-slate-900 mb-1">Needs you</h3>
                        <p class="text-slate-700">Approve the Maple Example Lane listing by Tuesday. Call Jordan Sample, who is ready to tour this weekend.</p>
                    </div>
                    <dl class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                        @foreach ($numbers as [$label, $n])<div class="flex flex-col-reverse justify-end"><dt class="text-slate-600">{{ $label }}</dt><dd class="text-4xl font-extrabold tracking-tight text-blue-700">{{ $n }}</dd></div>@endforeach
                    </dl>
                    @foreach ($report as [$title, $text])
                        <div class="border-t border-slate-200 py-4 md:flex gap-8"><h3 class="font-bold text-slate-900 md:w-40 shrink-0">{{ $title }}</h3><p class="text-slate-600 leading-relaxed">{{ $text }}</p></div>
                    @endforeach
                </div>
            </article>
        </div>
    </section>

    <section id="crm" class="cd-photo bg-slate-950 py-16 md:py-24 scroll-mt-20">
        @include('partials.section-bg', ['photo' => 'crm', 'tone' => 'dark'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel max-w-3xl mb-8">
                <h2 class="{{ $h2 }} text-white mb-4">CRM clean-up</h2>
                <p class="text-lg text-slate-300 leading-relaxed">Three messy records for one person become a single contact with a stage, a source and a next step.</p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-2xl p-6 md:p-8">
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Before</h3>
                    @foreach ($before as [$name, $stage, $phone, $next])
                        <div class="border-t border-slate-200 py-4 grid grid-cols-2 gap-x-4 text-slate-600"><span class="font-bold text-slate-900">{{ $name }}</span><span>{{ $stage }}</span><span>{{ $phone }}</span><span>{{ $next }}</span></div>
                    @endforeach
                </div>
                <div class="bg-white rounded-2xl p-6 md:p-8">
                    <h3 class="text-xl font-bold text-slate-900 mb-4">After</h3>
                    <dl class="text-slate-600">
                        @foreach ([['Name', 'Jordan Sample'], ['Phone', '(555) 010-0142'], ['Stage', 'Active buyer'], ['Source', 'Zillow'], ['Tags', 'First home, pre-approved'], ['Next step', 'Call Thursday, 10:00 AM']] as [$k, $v])
                            <div class="border-t border-slate-200 py-2.5 flex justify-between gap-4"><dt>{{ $k }}</dt><dd class="font-bold text-slate-900 text-right">{{ $v }}</dd></div>
                        @endforeach
                    </dl>
                </div>
            </div>
            <dl class="cd-panel grid grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($cleanup as [$label, $n])<div class="flex flex-col-reverse justify-end"><dt class="text-slate-300">{{ $label }}</dt><dd class="text-3xl md:text-4xl font-extrabold tracking-tight text-white">{{ $n }}</dd></div>@endforeach
            </dl>
        </div>
    </section>

    <section id="social" class="cd-photo bg-white py-16 md:py-24 scroll-mt-20">
        @include('partials.section-bg', ['photo' => 'social'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel">
                <h2 class="{{ $h2 }} text-slate-900 mb-4">Social media calendar</h2>
                <p class="text-lg text-slate-600 leading-relaxed max-w-3xl mb-8">One week from a monthly plan. You approve it before anything goes out.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    @foreach ($calendar as [$day, $title, $format, $idea])
                        <div class="rounded-2xl bg-slate-900 p-5 text-white">
                            <div class="text-cyan-300 font-bold mb-6">{{ $day }}</div>
                            <h3 class="text-lg font-bold">{{ $title }}</h3>
                            <p class="text-slate-300 mb-3">{{ $format }}</p>
                            <p class="text-slate-200 leading-relaxed">{{ $idea }}</p>
                        </div>
                    @endforeach
                </div>
                <p class="mt-8 text-slate-700">Want one for your own market? <a href="{{ route('free-plan') }}" class="font-semibold text-blue-700 underline">Get a free 30-day plan</a></p>
            </div>
        </div>
    </section>

    <section id="listing" class="cd-photo bg-slate-100 py-16 md:py-24 scroll-mt-20">
        @include('partials.section-bg', ['photo' => 'services'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel max-w-3xl mb-8">
                <h2 class="{{ $h2 }} text-slate-900 mb-4">MLS listing sheet</h2>
                <p class="text-lg text-slate-600 leading-relaxed">You send the details once. Your assistant prepares the entry, and nothing goes live until you approve it.</p>
            </div>
            <article class="bg-white rounded-2xl shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-2">
                <div>
                    <img src="{{ asset('Images/bg/sections/listing.webp') }}" alt="Example home with a front porch and lawn" loading="lazy" class="w-full h-72 object-cover">
                    <div class="p-6 md:p-8">
                        <h3 class="text-2xl font-extrabold text-slate-900 mb-1">100 Maple Example Lane</h3>
                        <p class="font-semibold text-blue-700 mb-4">Example listing, not for sale</p>
                        <p class="text-slate-600 leading-relaxed">A wide front porch sets the tone for this four-bedroom home on a quarter-acre lot. The kitchen opens to the family room, with an island, gas range and walk-in pantry. Upstairs, the main bedroom has two closets and a bathroom with a separate shower. The backyard is fenced, with a covered patio. Roof replaced in 2021.</p>
                    </div>
                </div>
                <div class="p-6 md:p-8 lg:border-l border-slate-200">
                    <dl class="mb-8">
                        @foreach ($listing as [$k, $v])<div class="border-b border-slate-200 py-2.5 flex justify-between gap-4"><dt class="text-slate-600">{{ $k }}</dt><dd class="font-bold text-slate-900 text-right">{{ $v }}</dd></div>@endforeach
                    </dl>
                    <h3 class="font-bold text-slate-900 mb-3">Checked before it reaches you</h3>
                    <ul class="space-y-2">
                        @foreach ($checks as $c)<li class="flex gap-3 text-slate-700"><svg class="w-5 h-5 mt-0.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>{{ $c }}</li>@endforeach
                    </ul>
                </div>
            </article>
        </div>
    </section>

    @include('partials.cta-band', ['title' => 'See It With Your Own Tasks', 'text' => 'Try an assistant free for 1 week, and judge the work on your own leads, listings and files.'])
@endsection
