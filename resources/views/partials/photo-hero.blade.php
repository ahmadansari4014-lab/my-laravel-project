{{-- Left-aligned hero over a photo. Needs $photo, $title, $text. Optional $note, $second = [label, url]. --}}
<section class="relative bg-slate-950 overflow-hidden">
    <img src="{{ asset($photo) }}" alt="" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/80 to-slate-950/40"></div>
    <div class="relative max-w-7xl mx-auto px-6 py-20 md:py-36">
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white tracking-tight mb-6 max-w-3xl">{{ $title }}</h1>
        <p class="text-lg md:text-xl text-slate-200 max-w-xl leading-relaxed mb-8">{{ $text }}</p>
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ config('site.booking_url') ?: route('contact') }}" class="px-8 py-4 rounded-full bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-center transition">Start Your 1-Week Free Trial</a>
            @isset($second)
                <a href="{{ $second[1] }}" class="px-8 py-4 rounded-full border border-slate-400 text-white font-bold text-center hover:border-cyan-400 hover:text-cyan-300 transition">{{ $second[0] }}</a>
            @endisset
        </div>
        @isset($note)<p class="mt-6 text-slate-300 max-w-xl">{{ $note }}</p>@endisset
    </div>
</section>
