@extends('layouts.app')

@section('title', 'Real Estate Virtual Assistant Cost and Pricing')
@section('meta_description', 'Simple monthly plans for real estate virtual assistants: part-time, full-time and per-file transaction coordination. Month-to-month, cancel with 14 days notice. Cloud Dextra LLC.')

@php
    $comparison = config('site.pricing.comparison');
    $faqs = [
        ['q' => 'Is there a long-term contract?', 'a' => 'No. Every plan is month-to-month. You can change your hours or cancel with 14 days\' notice.'],
        ['q' => 'How fast can my assistant start?', 'a' => 'After your free strategy call we send a task plan within 48 hours. Once you approve it, onboarding and tool access usually take 3 to 5 business days.'],
        ['q' => 'Will I always work with the same person?', 'a' => 'Yes. You get one dedicated assistant who learns your workflows, plus an account manager who checks quality and covers if your assistant is away.'],
        ['q' => 'Can I mix tasks inside one plan?', 'a' => 'Yes. Your hours can cover any mix of admin, CRM, lead follow-up, listings, marketing and bookkeeping. We agree the priorities in your task plan.'],
    ];
@endphp

@section('content')
    @include('partials.page-hero', [
        'image' => 'Images/bg/pricing.jpg',
        'eyebrow' => 'Pricing',
        'title' => 'Simple Plans. No Long Contracts.',
        'text' => 'Choose the hours you need. Every plan includes a dedicated assistant and an account manager, and you can change or cancel with 14 days\' notice.',
    ])

    <section class="cd-photo bg-slate-50 py-20">
        @include('partials.section-bg', ['photo' => 'plans'])
        <div class="max-w-6xl mx-auto px-6">
            @include('partials.pricing-plans')

            @if ($comparison)
                <div class="mt-12 rounded-3xl bg-white border border-slate-200 p-8 grid grid-cols-1 md:grid-cols-2 gap-6 text-center">
                    <div>
                        <div class="text-sm font-semibold text-slate-500">US in-house assistant, per year</div>
                        <div class="text-3xl font-extrabold text-slate-900">{{ $comparison['in_house'] }}</div>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-slate-500">Cloud Dextra full-time, per year</div>
                        <div class="text-3xl font-extrabold text-blue-600">{{ $comparison['clouddextra'] }}</div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="cd-photo bg-white py-20 border-t border-slate-100">
        @include('partials.section-bg', ['photo' => 'tools'])
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="cd-panel cd-fit text-3xl font-extrabold text-slate-900 mb-10 text-center tracking-tight">Included in Every Plan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['One dedicated assistant', 'The same person every day, trained on your tools and your way of working.'],
                    ['Account manager', 'Checks quality, sends updates and covers if your assistant is away.'],
                    ['Secure access', 'Password managers and least-privilege access. You can remove access at any time.'],
                    ['US business hours', 'Your assistant is online when you and your clients are.'],
                ] as [$h, $p])
                    <div class="rounded-2xl bg-white border border-slate-200 p-6">
                        <h3 class="font-bold text-slate-900 mb-2">{{ $h }}</h3>
                        <p class="text-sm text-slate-600">{{ $p }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section x-data="{ open: null }" class="cd-photo bg-slate-50 py-20 border-t border-slate-100">
        @include('partials.section-bg', ['photo' => 'faq'])
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="cd-panel cd-fit text-3xl font-extrabold text-slate-900 mb-10 text-center tracking-tight">Pricing Questions</h2>
            <div class="space-y-4">
                @foreach ($faqs as $i => $faq)
                    <div class="bg-white border border-slate-200 rounded-2xl">
                        <button type="button" @click="open = (open === {{ $i }} ? null : {{ $i }})" class="w-full flex items-center justify-between p-6 text-left" :aria-expanded="open === {{ $i }}">
                            <span class="text-lg font-bold text-slate-900">{{ $faq['q'] }}</span>
                            <svg class="w-6 h-6 text-cyan-500 shrink-0 transition-transform" :class="{ 'rotate-180': open === {{ $i }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open === {{ $i }}" x-cloak class="px-6 pb-6 text-slate-600 leading-relaxed">{{ $faq['a'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.savings-calculator')

    @include('partials.cta-band')
@endsection
