{{-- Links to the pages that hold the detail --}}
<div class="cd-photo bg-slate-900 py-20">
    @include('partials.section-bg', ['photo' => 'growth', 'tone' => 'dark'])
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="cd-panel cd-fit text-3xl font-extrabold text-white mb-8 text-center tracking-tight">See More</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([
                ['Plans and savings calculator', 'pricing'],
                ['How we grow your social media and website', 'how-we-grow'],
                ['A day with your assistant', 'inside'],
                ['Who works on your account', 'about'],
            ] as [$label, $name])
                <a href="{{ route($name) }}" class="rounded-2xl border border-slate-700 bg-slate-900/70 p-6 font-bold text-white hover:border-cyan-400 hover:text-cyan-300 transition-colors">{{ $label }} &rarr;</a>
            @endforeach
        </div>
    </div>
</div>
