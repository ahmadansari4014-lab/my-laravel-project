@extends('layouts.app')

@section('title', $post['title'])
@section('meta_description', $post['excerpt'])

@section('content')
    <script type="application/ld+json">{!! json_encode(['@@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $post['title'], 'description' => $post['excerpt'], 'datePublished' => $post['date'], 'image' => asset($post['image']), 'author' => ['@type' => 'Organization', 'name' => config('company.legal_name')], 'publisher' => ['@type' => 'Organization', 'name' => config('company.legal_name')]], JSON_UNESCAPED_SLASHES) !!}</script>
    <style>
        /* Building blocks for post bodies in config/blog.php */
        .post-lead { font-size: 1.3rem; line-height: 1.6; font-weight: 600; color: #0f172a; }
        .post-tip { padding: 1.1rem 1.4rem; border-left: 5px solid #06b6d4; border-radius: 1rem; background: #ecfeff; color: #0f172a; }
        .post-tip strong { display: block; color: #1d4ed8; }
        .post-msg { width: fit-content; max-width: 34rem; padding: .9rem 1.25rem; border-radius: 1.4rem 1.4rem 1.4rem .35rem; background: #2563eb; color: #fff; }
    </style>
    <section class="relative bg-slate-950 overflow-hidden">
        <img src="{{ asset($post['image']) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/70 to-slate-950"></div>
        <div class="relative max-w-3xl mx-auto px-6 py-20 md:py-28 text-center">
            <a href="{{ route('blog') }}" class="text-cyan-300 text-sm font-bold">&larr; All articles</a>
            <div class="mt-6 text-xs font-bold uppercase tracking-widest text-cyan-400">{{ $post['tag'] }} &middot; {{ \Illuminate\Support\Carbon::parse($post['date'])->format('F j, Y') }}</div>
            <h1 class="mt-3 text-3xl sm:text-5xl font-extrabold text-white tracking-tight">{{ $post['title'] }}</h1>
        </div>
    </section>
    <div class="cd-photo px-6 py-16">
    @include('partials.section-bg', ['photo' => 'desk'])
    <article class="cd-panel max-w-3xl mx-auto text-lg text-slate-700 leading-relaxed space-y-5 [&_h2]:text-2xl [&_h2]:font-extrabold [&_h2]:text-slate-900 [&_h2]:pt-4 [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-2 [&_a]:text-blue-600 [&_a]:font-bold [&_a]:underline">
        {!! $post['body'] !!}
    </article>
    </div>
    @include('partials.cta-band')
@endsection
