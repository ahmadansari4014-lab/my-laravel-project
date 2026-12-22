@extends('layouts.app')

@section('title', 'Trust and Security')
@section('meta_description', 'How Cloud Dextra protects your logins, client data and leads: password managers, least-privilege access, NDAs, US calling and texting rules, and a US registered company.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'Images/bg/security.jpg',
        'eyebrow' => 'Trust and Security',
        'title' => 'Your Logins and Client Data, Kept Safe',
        'text' => 'Handing over your CRM and inbox is a big step. Here is exactly how we protect your business.',
    ])

    <section class="cd-photo bg-white py-20">
        @include('partials.section-bg', ['photo' => 'lock'])
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ([
                ['No shared passwords', 'We use password managers such as 1Password or LastPass, so you never send us raw passwords and can revoke access in one click.'],
                ['Only the access we need', 'Your assistant gets access only to the tools and records needed for your tasks. You can remove it at any time.'],
                ['NDA on every account', 'Our team works under strict non-disclosure agreements, and we are happy to sign your NDA too.'],
                ['One dedicated assistant', 'Your data is handled by your assistant and account manager, not a rotating pool of people.'],
                ['US calling and texting rules', 'We only text people who opted in, honor STOP requests, and check numbers against the Do Not Call list before cold calling.'],
                ['A US company you can check', config('company.legal_name') . ' is ' . config('company.entity_description') . ', with an office at ' . config('company.address.street') . ', ' . config('company.address.city') . ', ' . config('company.address.state') . '. Our delivery team works from Islamabad, Pakistan.'],
            ] as [$h, $p])
                <div class="rounded-3xl bg-white border border-slate-200 p-8">
                    <div class="w-11 h-11 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center mb-5" aria-hidden="true">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 mb-2">{{ $h }}</h2>
                    <p class="text-slate-600 leading-relaxed">{{ $p }}</p>
                </div>
            @endforeach
        </div>
        <p class="cd-panel cd-fit mt-10 text-slate-600">
            Read our <a href="{{ route('privacy') }}" class="text-blue-600 font-semibold underline">Privacy Policy</a>
            and <a href="{{ route('sms-terms') }}" class="text-blue-600 font-semibold underline">SMS Terms</a> for full details.
        </p>
    </section>

    @include('partials.cta-band')
@endsection
