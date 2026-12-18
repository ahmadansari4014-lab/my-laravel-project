{{-- Shared dark hero for simple pages. Needs $eyebrow, $title, $text. --}}
<section class="relative bg-slate-950 overflow-hidden">
    @isset($image)<img src="{{ asset($image) }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-50"><div class="absolute inset-0 bg-gradient-to-b from-slate-950/70 via-slate-950/60 to-slate-950"></div>@endisset
    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
        <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[500px] rounded-full bg-blue-600/25 blur-[140px]"></div>
    </div>
    <div class="relative max-w-4xl mx-auto px-6 py-20 md:py-28 text-center">
        <span class="text-cyan-300 font-bold tracking-widest uppercase text-xs sm:text-sm mb-6 inline-block border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 rounded-full">{{ $eyebrow }}</span>
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white mb-6 tracking-tight">{{ $title }}</h1>
        <p class="text-base sm:text-xl text-slate-300 max-w-3xl mx-auto leading-relaxed">{{ $text }}</p>
    </div>
</section>
