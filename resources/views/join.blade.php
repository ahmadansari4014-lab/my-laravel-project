@extends('layouts.app')
@section('title', 'Join Our Team as a Real Estate Virtual Assistant')
@section('meta_description', 'Apply to work with Cloud Dextra as a remote real estate virtual assistant. Tell us about your experience and the work you do best.')
@section('content')
    @php($field = 'w-full px-5 py-4 rounded-xl border border-slate-300 bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition')

    <section class="relative bg-slate-950 overflow-hidden">
        <img src="{{ asset('Images/bg/sections/team.webp') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/80 to-slate-950/40"></div>
        <div class="relative max-w-7xl mx-auto px-6 py-20 md:py-32">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white tracking-tight mb-6">Join our team</h1>
            <p class="text-lg md:text-xl text-slate-200 max-w-xl leading-relaxed mb-8">Help US real estate agents with their leads, listings, paperwork and marketing. The work is remote, and you get to know one client's business well.</p>
            <a href="#apply" class="inline-block px-8 py-4 rounded-full bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold transition">Apply now</a>
        </div>
    </section>

    <section id="apply" class="cd-photo bg-slate-100 py-16 md:py-24 scroll-mt-20">
        @include('partials.section-bg', ['photo' => 'tools'])
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">
            <div class="cd-panel lg:col-span-2">
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 mb-6">What we look for</h2>
                <ul class="list-disc pl-5 space-y-3 text-lg text-slate-700 leading-relaxed">
                    <li>Clear written and spoken English</li>
                    <li>Care with details such as dates, names and numbers</li>
                    <li>A quiet place to work and a reliable internet connection</li>
                    <li>Experience with a CRM, listings, design or video helps, but tell us what you do best</li>
                </ul>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-10 mb-3">Working hours</h2>
                <p class="text-slate-600 leading-relaxed">You would work US business hours, Monday to Friday. Depending on where you live, that can mean evenings or nights.</p>
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-10 mb-3">What happens next</h2>
                <p class="text-slate-600 leading-relaxed">We read your application and contact you by email if there is a role that fits. We never ask applicants for money.</p>
            </div>
            <form action="{{ route('join.send') }}#apply" method="POST" class="lg:col-span-3 bg-white rounded-3xl shadow-xl p-6 md:p-10 space-y-6">
                @csrf
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">Your application</h2>
                @if (session('success'))<p role="status" class="rounded-xl bg-green-100 text-green-800 px-5 py-4 font-semibold">{{ session('success') }}</p>@endif
                @if ($errors->any())<p role="alert" class="rounded-xl bg-red-100 text-red-800 px-5 py-4 font-semibold">Please check the fields marked below.</p>@endif
                <div class="hidden" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ([
                        ['name', 'Full name', 'text', true, 'name'],
                        ['email', 'Email', 'email', true, 'email'],
                        ['phone', 'Phone or WhatsApp (optional)', 'tel', false, 'tel'],
                        ['location', 'City and country', 'text', true, 'off'],
                    ] as [$name, $label, $kind, $required, $auto])
                        <div>
                            <label for="join_{{ $name }}" class="block font-bold text-slate-700 mb-2">{{ $label }}</label>
                            <input id="join_{{ $name }}" type="{{ $kind }}" name="{{ $name }}" value="{{ old($name) }}" autocomplete="{{ $auto }}" @required($required) class="{{ $field }}">
                            @error($name)<p class="text-red-700 text-sm font-semibold mt-1">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                    <div>
                        <label for="join_role" class="block font-bold text-slate-700 mb-2">Work you do best</label>
                        <select id="join_role" name="role" required class="{{ $field }}">
                            <option value="">Choose one</option>
                            @foreach ($roles as $role)<option @selected(old('role') === $role)>{{ $role }}</option>@endforeach
                        </select>
                        @error('role')<p class="text-red-700 text-sm font-semibold mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="join_experience" class="block font-bold text-slate-700 mb-2">Experience</label>
                        <select id="join_experience" name="experience" required class="{{ $field }}">
                            <option value="">Choose one</option>
                            @foreach ($experience as $e)<option @selected(old('experience') === $e)>{{ $e }}</option>@endforeach
                        </select>
                        @error('experience')<p class="text-red-700 text-sm font-semibold mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="join_link" class="block font-bold text-slate-700 mb-2">Link to your CV, LinkedIn or portfolio (optional)</label>
                    <input id="join_link" type="url" name="link" value="{{ old('link') }}" placeholder="https://" class="{{ $field }}">
                    @error('link')<p class="text-red-700 text-sm font-semibold mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="join_about" class="block font-bold text-slate-700 mb-2">Tell us about work you are proud of</label>
                    <textarea id="join_about" name="about" rows="5" required maxlength="3000" class="{{ $field }}">{{ old('about') }}</textarea>
                    @error('about')<p class="text-red-700 text-sm font-semibold mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="w-full bg-slate-900 hover:bg-blue-700 text-white font-bold py-5 rounded-xl transition">Send my application</button>
                <p class="text-sm text-slate-600">We use these details only to consider you for work. See our <a href="{{ route('privacy') }}" class="underline text-blue-700">privacy policy</a>.</p>
            </form>
        </div>
    </section>
@endsection
