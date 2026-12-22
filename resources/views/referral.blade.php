@extends('layouts.app')
@section('title', 'Refer an Agent')
@section('meta_description', 'Know an agent who needs a virtual assistant? Send them to Cloud Dextra and get a thank-you when they become a client.')
@section('content')
    @php($link = route('contact', ['offer' => 'referral']))
    <section class="relative bg-slate-950 overflow-hidden">
        <img src="{{ asset('Images/bg/sections/reviews.webp') }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/80 to-slate-950/40"></div>
        <div class="relative max-w-7xl mx-auto px-6 py-20 md:py-32">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white tracking-tight mb-6 max-w-3xl">Refer an agent, get {{ $referral['reward'] }}</h1>
            <p class="text-lg md:text-xl text-slate-200 max-w-xl leading-relaxed">Know an agent who is still doing admin at night? Send them our way. They get a 1-week free trial and a free listing video, and you get a thank-you.</p>
        </div>
    </section>
    <section class="cd-photo bg-white py-16 md:py-24">
        @include('partials.section-bg', ['photo' => 'start'])
        <div class="max-w-7xl mx-auto px-6">
            <div class="cd-panel">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 mb-10">How it works</h2>
                <ol class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                    @foreach ([
                        ['Share the link', 'Send it to an agent you know by text, email or in person.'],
                        ['They add your name', 'The form asks who referred them, so we know it was you.'],
                        ['You get your reward', $referral['when']],
                    ] as [$title, $text])
                        <li class="border-t-4 border-blue-600 pt-5"><h3 class="text-xl font-bold text-slate-900 mb-2">{{ $loop->iteration }}. {{ $title }}</h3><p class="text-lg text-slate-600 leading-relaxed">{{ $text }}</p></li>
                    @endforeach
                </ol>
                <div x-data="{ copied: false }" class="rounded-2xl bg-slate-900 p-6 md:p-8 flex flex-col md:flex-row md:items-center gap-4 justify-between">
                    <a href="{{ $link }}" class="text-white text-lg font-semibold break-all underline">{{ $link }}</a>
                    <button type="button" @click="navigator.clipboard.writeText('{{ $link }}').then(() => copied = true)" class="shrink-0 px-7 py-3 rounded-full bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold transition"><span x-text="copied ? 'Copied' : 'Copy link'">Copy link</span></button>
                </div>
            </div>
        </div>
    </section>
@endsection
