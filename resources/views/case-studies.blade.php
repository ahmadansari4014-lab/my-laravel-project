@extends('layouts.app')

@section('title', 'Case Studies: Real Estate Virtual Assistant Results')
@section('meta_description', 'How Cloud Dextra assistants cleaned up a real estate team CRM and cut lead response time from 5 hours to 18 minutes, plus results from other clients.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'Images/bg/case-studies.jpg',
        'eyebrow' => 'Case Studies',
        'title' => 'Real Results, Measured in Time Saved',
        'text' => 'What changed when real estate teams and business owners handed their back-office work to a Cloud Dextra assistant.',
    ])

    <section class="cd-photo bg-white py-20">
        @include('partials.section-bg', ['photo' => 'results'])
        <div class="max-w-5xl mx-auto px-6">
            <article class="rounded-3xl bg-white border border-slate-200 overflow-hidden">
                <div class="bg-slate-900 text-white p-8 md:p-12">
                    <span class="text-xs font-bold text-cyan-300 uppercase tracking-widest">CRM and lead follow-up</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold mt-3 mb-4 tracking-tight">A Local Real Estate Team Cut Lead Response From 5 Hours to 18 Minutes</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-8">
                        <div><div class="text-3xl font-extrabold">5 hrs <span class="text-cyan-400">→</span> 18 min</div><div class="text-sm text-slate-400">Average lead response time</div></div>
                        <div><div class="text-3xl font-extrabold">6,500</div><div class="text-sm text-slate-400">CRM contacts cleaned and organized</div></div>
                        <div><div class="text-3xl font-extrabold">42</div><div class="text-sm text-slate-400">Dormant leads reactivated</div></div>
                    </div>
                </div>
                <div class="p-8 md:p-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-slate-700">
                    <div>
                        <h3 class="font-bold text-slate-900 mb-2">The problem</h3>
                        <p>The team had 6,500 unorganized contacts in its CRM. New leads waited about five hours for a first reply, and older leads were never followed up.</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 mb-2">What we did</h3>
                        <p>Our assistant cleaned and de-duplicated the database, set up routing rules so every new lead reached the right person, and ran a daily follow-up routine.</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 mb-2">The result</h3>
                        <p>Average lead response dropped to 18 minutes, and 42 leads that had gone quiet came back into the pipeline.</p>
                    </div>
                </div>
            </article>

            @foreach (config('case-studies') as $cs)
                <article class="reveal mt-12 rounded-3xl bg-white border border-slate-200 shadow-sm p-8 md:p-12">
                    <div class="text-xs font-bold uppercase tracking-widest text-blue-600 mb-2">{{ $cs['label'] }}</div>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 mb-2">{{ $cs['title'] }}</h2>
                    @if (! empty($cs['client']))<div class="text-sm text-slate-500 mb-6">{{ $cs['client'] }}</div>@endif
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        @foreach ($cs['metrics'] as [$num, $what])
                            <div class="rounded-2xl bg-slate-900 p-5"><div class="text-2xl font-extrabold text-white">{{ $num }}</div><div class="text-xs text-slate-400">{{ $what }}</div></div>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-slate-600">
                        <div><h3 class="font-bold text-slate-900 mb-2">The problem</h3><p>{{ $cs['problem'] }}</p></div>
                        <div><h3 class="font-bold text-slate-900 mb-2">What we did</h3><p>{{ $cs['did'] }}</p></div>
                        <div><h3 class="font-bold text-slate-900 mb-2">The result</h3><p>{{ $cs['result'] }}</p></div>
                    </div>
                </article>
            @endforeach

            <h2 class="cd-panel cd-fit text-2xl font-extrabold text-slate-900 mt-16 mb-6">More Client Results</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach (array_filter(config('testimonials'), fn ($t) => ! empty($t['result'])) as $t)
                    @include('partials.testimonial-card', ['t' => $t])
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.cta-band', ['title' => 'Want Results Like These?'])
@endsection
