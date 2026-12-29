@extends('layouts.app')

@section('title', 'Contact Us and Book a Free Strategy Call')

@php
    $serviceOptions = array_merge(['1-week free trial', 'Free cinematic listing video'], array_column(config('real-estate-services'), 'title'), ['Bookkeeping & QuickBooks', 'Something else']);
    $hours = config('site.office_hours');
@endphp

@section('content')
<div class="relative">

    <!-- Cinematic Hero Section -->
    <div style="--hero-top: 2.25rem" class="cd-hero-tight relative w-full py-20 sm:py-32 md:py-48 flex items-center justify-center overflow-hidden mb-0 group">
        <div class="absolute inset-0">
            <img src="{{ asset('Images/bg/contact.jpg') }}" class="w-full h-full object-cover transition-transform duration-[20s] group-hover:scale-110" alt="">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-950/85 via-blue-950/60 to-slate-950/90"></div>
        </div>
        
        @include('partials.hero-glow', ['chips' => [['✉','Reply in 1 business day'], ['☎','Talk to a real person'], ['✓','No contract to talk'], ['⚡','Plan within 48 hours']]])
        <div class="relative z-10 w-full max-w-5xl mx-auto px-6 text-center">
            <h1 class="reveal text-4xl sm:text-5xl md:text-7xl font-extrabold text-white mb-6 tracking-tight drop-shadow-lg">
                Book a Free <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Strategy Call</span>
            </h1>
            <p style="--reveal-delay:120ms" class="reveal text-base sm:text-xl text-slate-300 max-w-3xl mx-auto font-light leading-relaxed">
                Tell us where your time goes. We will show you what to hand off first and how many hours you need.
            </p>
        </div>
    </div>

    <style>
        /* Phones: the form comes first, the three steps follow it */
        @media (max-width: 767px) {
            .cd-contact-flow { display: flex !important; flex-direction: column; }
            .cd-contact-flow > .cd-contact-form { width: 100%; margin-top: -3rem; position: relative; z-index: 10; }
            .cd-contact-flow > .cd-contact-steps { order: 1; width: 100%; margin-top: 2rem; margin-bottom: 0; }
        }
    </style>
    <div class="cd-photo cd-contact-flow pb-24" style="display: flow-root">
    @include('partials.section-bg', ['photo' => 'headset'])
    @include('partials.contact-next-steps')

    <!-- Contact Container -->
    <div class="cd-contact-form max-w-6xl mx-auto px-6">
        <div class="bg-white rounded-3xl sm:rounded-[3rem] shadow-2xl overflow-hidden border border-slate-100 flex flex-col lg:flex-row">
            
            <!-- Form Section -->
            <div class="w-full lg:w-3/5 p-10 md:p-16">
                <!-- NEW: Updated Heading & Subtext -->
                @if (config('site.booking_url'))
                    <div id="book" class="mb-12 rounded-2xl bg-slate-900 p-8 text-white">
                        <h2 class="reveal text-2xl font-extrabold mb-2">Pick a time that suits you</h2>
                        <p class="text-slate-300 mb-6">Choose a slot for a free 15-minute call. You will get a calendar invite right away.</p>
                        @if (str_contains(config('site.booking_url'), 'calendly.com'))
                            <div class="calendly-inline-widget rounded-xl overflow-hidden bg-white" data-url="{{ config('site.booking_url') }}?hide_gdpr_banner=1&primary_color=22d3ee" style="min-width:280px;height:680px;"></div>
                            <script async src="https://assets.calendly.com/assets/external/widget.js"></script>
                            <a href="{{ config('site.booking_url') }}" target="_blank" rel="noopener" class="inline-block mt-4 text-sm font-bold text-cyan-300 underline">See available times in a new tab</a>
                        @else
                            <a href="{{ config('site.booking_url') }}" target="_blank" rel="noopener" class="inline-block rounded-full bg-cyan-400 px-7 py-3 font-bold text-slate-950 hover:bg-cyan-300">See available times</a>
                        @endif
                    </div>
                @endif
                <h2 id="{{ config('site.booking_url') ? 'message' : 'book' }}" class="text-3xl font-extrabold text-slate-900 mb-2">{{ config('site.booking_url') ? 'Or Send Us a Message' : 'Request Your Free Strategy Call' }}</h2>
                <p class="text-slate-600 mb-10">Tell us about your business and the tasks you want off your plate. An account manager will reply within one business day to set up your call.</p>
                
                <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Success Message Alert -->
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Error Message Alert -->
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <span class="block sm:inline font-bold">Request saved successfully.</span>
                            <span class="block sm:inline text-sm">{{ session('error') }}</span>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                            @error('name') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Work Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                            @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="contact_phone" class="block text-sm font-bold text-slate-700 mb-2">Phone (Optional)</label>
                        <input type="tel" id="contact_phone" name="phone" value="{{ old('phone') }}" placeholder="+1 (555) 000-0000" class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                        @error('phone') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                        <div class="mt-3">
                            @include('partials.sms-consent', ['id' => 'sms_consent_contact'])
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Service Interest</label>
                        <select name="service" required class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition bg-white">
                            @foreach ($serviceOptions as $option)
                                <option value="{{ $option }}" {{ old('service', ['free-trial' => '1-week free trial', 'free-video' => 'Free cinematic listing video'][request('offer')] ?? null) == $option ? 'selected' : '' }}>{{ $option }}</option>
                            @endforeach
                        </select>
                        @error('service') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Project Details</label>
                        <textarea name="message" rows="4" required class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">{{ old('message', request('offer') === 'referral' ? 'I was referred by: ' : '') }}</textarea>
                        @error('message') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- NEW: Updated Button Text -->
                    <button type="submit" class="w-full bg-slate-900 text-white font-bold py-5 rounded-xl hover:bg-blue-600 transition shadow-lg hover:shadow-blue-500/30 transform hover:-translate-y-1">
                        Send My Request
                    </button>
                </form>
            </div>

            <!-- Contact Info Section -->
            <div class="w-full lg:w-2/5 bg-slate-50 p-10 md:p-16 border-l border-slate-100 flex flex-col justify-center">
                <div class="space-y-10">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-6">Let's Talk</h3>
                        <p class="text-slate-600 mb-8">Prefer to talk now? Call our US number or message our Islamabad team on WhatsApp.</p>
                        
                        <!-- Direct Gmail Link -->
                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=info@clouddextra.com" target="_blank" class="flex items-center gap-4 text-blue-600 hover:text-blue-800 transition-colors font-bold text-lg mb-6 group">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md group-hover:bg-blue-600 group-hover:text-white transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            info@clouddextra.com
                        </a>

                        <!-- US Phone -->
                        <a href="tel:{{ config('company.phone.tel') }}" class="flex items-center gap-4 text-blue-600 hover:text-blue-800 transition-colors font-bold text-lg mb-6 group">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md group-hover:bg-blue-600 group-hover:text-white transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            {{ config('company.phone.display') }}
                        </a>

                        <!-- WhatsApp -->
                        <a href="{{ config('company.whatsapp.link') }}" target="_blank" rel="noopener" class="flex items-center gap-4 text-blue-600 hover:text-blue-800 transition-colors font-bold text-lg group">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md group-hover:bg-blue-600 group-hover:text-white transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            </div>
                            <span>{{ config('company.whatsapp.display') }}<span class="block text-sm font-medium text-slate-500">WhatsApp, our Islamabad team</span></span>
                        </a>
                    </div>

                    <div class="border-t border-slate-200 pt-10">
                        <h4 class="font-bold text-slate-900 mb-4">Business Address</h4>
                        <address class="not-italic text-slate-600">
                            {{ config('company.legal_name') }}<br>
                            {{ config('company.address.street') }}, {{ config('company.address.suite') }}<br>
                            {{ config('company.address.city') }}, {{ config('company.address.state') }} {{ config('company.address.zip') }}
                        </address>
                    </div>

                    <div class="border-t border-slate-200 pt-10">
                        <h4 class="font-bold text-slate-900 mb-4">Office Hours</h4>
                        <p class="text-slate-600">{{ $hours['days'] }}: {{ $hours['time'] }}@if ($hours['timezone']) {{ $hours['timezone'] }}@endif</p>
                        <p class="text-slate-600">{{ $hours['weekend'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection