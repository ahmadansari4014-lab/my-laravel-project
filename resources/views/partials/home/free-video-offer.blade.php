{{-- Free cinematic video for every new client --}}
<div class="cd-photo relative bg-slate-900 py-24" style="overflow: clip">
    @include('partials.section-bg', ['photo' => 'free-video', 'tone' => 'dark'])
    <div class="absolute -top-32 right-0 w-[28rem] h-[28rem] rounded-full bg-cyan-400/20 blur-3xl animate-pulse" aria-hidden="true"></div>
    <div class="relative max-w-6xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="reveal cd-panel">
            <p class="text-sm font-bold text-cyan-400 uppercase tracking-widest mb-3">Free for every new client</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-5">Get a Free Cinematic Listing Video</h2>
            <p class="text-slate-300 text-lg leading-relaxed mb-6">Send us footage of one listing. Our editors turn it into a cinematic video with smooth motion, music, color and captions, ready for Reels, TikTok and YouTube. It is yours to keep, free, so you can see our quality before you pay anything.</p>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-8 text-slate-200 font-medium">
                @foreach (['Cinematic shots and transitions', 'Music and color grading', 'Captions and your branding', 'Sized for every platform'] as $item)
                    <li class="flex items-center gap-2"><span class="w-6 h-6 rounded-full bg-cyan-400 text-slate-900 text-sm font-bold flex items-center justify-center shrink-0">✓</span>{{ $item }}</li>
                @endforeach
            </ul>
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('contact') }}?offer=free-video" class="inline-flex items-center justify-center px-7 py-3.5 rounded-full bg-cyan-400 text-slate-900 font-bold hover:bg-cyan-300 transition-colors">Claim My Free Video</a>
                <a href="{{ route('video-portfolio') }}" class="inline-flex items-center justify-center px-7 py-3.5 rounded-full border border-slate-600 text-white font-bold hover:border-cyan-400 transition-colors">Watch Our Work</a>
            </div>
        </div>
        <div class="relative grid grid-cols-3 gap-3 sm:gap-4" aria-hidden="true">
            @foreach (['s1', 's4', 's7', 's6', 's8', 's2'] as $frame)
                <div class="aspect-[9/16] rounded-2xl overflow-hidden border border-slate-700 shadow-xl {{ $loop->index % 3 === 1 ? 'translate-y-6 cd-float' : 'cd-float-alt' }}">
                    <img src="{{ asset('Images/samples/' . $frame . '.jpg') }}" alt="" loading="lazy" class="w-full h-full object-cover hover:scale-110 transition-transform duration-700">
                </div>
            @endforeach
        </div>
    </div>
</div>
