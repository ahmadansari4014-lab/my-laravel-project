{{-- Animated glow and floating chips for page heroes. Pass $chips = [['icon','label'], ...] --}}
<div class="absolute inset-0 z-[1] pointer-events-none" aria-hidden="true">
    <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-blue-600/30 blur-3xl animate-pulse"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-cyan-400/20 blur-3xl animate-pulse"></div>
    @foreach (($chips ?? []) as $i => [$icon, $label])
        <div class="hidden lg:flex absolute items-center gap-2 rounded-2xl border border-slate-600/70 bg-slate-800/80 backdrop-blur px-4 py-3 shadow-2xl text-sm font-bold text-white {{ $i % 2 ? 'cd-float-alt' : 'cd-float' }}"
             style="{{ ['top:18%;left:5%', 'top:24%;right:5%', 'bottom:16%;left:9%', 'bottom:20%;right:8%'][$i % 4] }}">
            <span class="w-8 h-8 rounded-full bg-cyan-400 text-slate-900 flex items-center justify-center">{{ $icon }}</span>{{ $label }}
        </div>
    @endforeach
</div>
