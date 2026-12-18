@extends('layouts.app')

@section('title', 'Free 30-Day Social Media Plan for Realtors')
@section('meta_description', 'Download a free 30-day social media content plan for real estate agents: daily post ideas for listings, tips, market updates and testimonials.')

@section('content')
    <section class="relative bg-slate-950 overflow-hidden">
        <img src="{{ asset('Images/bg/grow.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/70 to-slate-950"></div>
        <div class="relative max-w-6xl mx-auto px-6 py-20 md:py-28 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-cyan-300 font-bold tracking-widest uppercase text-xs sm:text-sm mb-6 inline-block border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 rounded-full">Free download</span>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mb-6">The 30-Day Social Media Plan for Realtors</h1>
                <p class="text-lg text-slate-300 leading-relaxed mb-6">A ready-made month of post ideas, the same structure we use for our clients' content planners. Never wonder what to post again.</p>
                <ul class="space-y-2 text-slate-200 font-medium">
                    @foreach (['4 weekly plans with a post for every day', 'Listings, tips, market updates and testimonials', 'Reel and video ideas that get attention', 'A simple checklist to stay consistent'] as $item)
                        <li class="flex gap-2"><span class="text-cyan-400 font-bold">✓</span>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-3xl bg-white p-8 shadow-2xl">
                @if (session('success') || session('error'))
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-3">Your plan is ready</h2>
                    <p class="text-slate-600 mb-6">Thanks! Download it below. We will also send you a few tips by email.</p>
                    <a href="{{ asset('downloads/30-day-social-media-plan-for-realtors.pdf') }}" download class="block text-center rounded-full bg-blue-600 text-white font-bold px-6 py-3.5 hover:bg-blue-700">Download the PDF</a>
                @else
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-2">Get the free plan</h2>
                    <p class="text-slate-600 mb-6">Enter your name and email to download it now.</p>
                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="service" value="Free 30-day social media plan download">
                        <input type="hidden" name="message" value="Downloaded the free 30-day social media plan for realtors.">
                        <input name="name" required placeholder="Full name" class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none">
                        <input name="email" type="email" required placeholder="Email address" class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none">
                        <button type="submit" class="w-full rounded-full bg-cyan-400 text-slate-900 font-bold px-6 py-4 hover:bg-cyan-300 transition-colors">Send Me the Plan</button>
                        <p class="text-xs text-slate-500">No spam. Unsubscribe any time. See our <a href="{{ route('privacy') }}" class="underline">Privacy Policy</a>.</p>
                    </form>
                @endif
            </div>
        </div>
    </section>
    @include('partials.cta-band', ['title' => 'Want Us to Post for You?', 'text' => 'Every new client gets a brand kit, a full 30-day content planner, a 1-week free trial and a free cinematic listing video.'])
@endsection
