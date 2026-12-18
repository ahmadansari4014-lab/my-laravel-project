{{--
    Editing-software style preview: one of our real edits plays in the
    program monitor while the playhead moves across a multi-track timeline.
    Clip thumbnails and the preview video live in public/videos/editor.
--}}
@php
    $clips = ['Exterior', 'Pool', 'Lanai', 'Night', 'Living', 'Aerial'];
    $titles = [[0, 14, 'Address title'], [33, 15, 'Beds & baths'], [70, 18, 'Price reveal']];
    $effects = [[9, 13, 'Speed ramp'], [30, 8, 'Zoom'], [46, 12, 'Light leak'], [62, 11, 'Whip pan'], [86, 10, 'Glow']];
    $graphics = [[4, 10, 'Map pin'], [24, 12, 'Icons'], [52, 13, 'Sq. ft'], [80, 14, 'Lower third']];
    $voice = [[2, 26], [36, 22], [66, 28]];
    $sfx = [[15, 3], [32, 3], [49, 3], [65, 3], [82, 3]];
@endphp
<div data-editor-demo aria-label="Video editing timeline example" role="img" class="relative rounded-2xl overflow-hidden border border-slate-700 bg-slate-950 shadow-2xl shadow-blue-950/60 select-none text-[10px] leading-none text-slate-400">
    {{-- Title bar --}}
    <div class="flex items-center gap-1.5 px-3 py-2 bg-slate-900 border-b border-slate-800">
        <span class="w-2 h-2 rounded-full bg-red-400"></span>
        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span class="ml-2 font-semibold text-slate-300 truncate">Listing_Tour_FINAL &middot; 9:16 &middot; 4K</span>
        <span class="ml-auto font-bold uppercase tracking-widest text-cyan-300">Our edit</span>
    </div>

    {{-- Media bin + program monitor --}}
    <div class="flex border-b border-slate-800">
        <div class="hidden sm:flex flex-col gap-2 w-28 p-2 border-r border-slate-800 bg-slate-900/60">
            <span class="font-bold uppercase tracking-widest text-slate-500">Media</span>
            <div class="grid grid-cols-2 gap-1.5">
                @foreach ($clips as $i => $name)
                    <img src="{{ asset('videos/editor/tl-' . $i . '.jpg') }}" alt="" class="w-full aspect-[9/16] object-cover rounded border border-slate-700" loading="lazy">
                @endforeach
            </div>
        </div>
        <div class="flex-1 flex flex-col items-center justify-center gap-2 py-3 bg-black">
            <video class="h-56 md:h-64 aspect-[9/16] object-cover rounded" src="{{ asset('videos/editor/editor-preview.mp4') }}" poster="{{ asset('videos/editor/editor-preview.jpg') }}" muted loop playsinline autoplay preload="auto"></video>
            <div class="flex items-center gap-3 font-mono text-slate-300">
                <span data-timecode class="text-cyan-300">00:00:00:00</span>
                <span class="text-slate-600">/</span>
                <span>00:00:12:00</span>
            </div>
        </div>
    </div>

    {{-- Timeline --}}
    <div class="relative bg-slate-900 px-0 pb-2">
        <div class="flex">
            <div class="w-9 flex-shrink-0"></div>
            <div class="relative flex-1 h-5 border-b border-slate-800 mr-2">
                @for ($s = 0; $s <= 12; $s++)
                    <span class="absolute bottom-0 w-px {{ $s % 2 ? 'h-1.5 bg-slate-700' : 'h-2.5 bg-slate-500' }}" style="left: {{ $s / 12 * 100 }}%"></span>
                    @if ($s % 2 === 0 && $s < 12)<span class="absolute top-0.5 font-mono text-[9px] text-slate-500" style="left: calc({{ $s / 12 * 100 }}% + 3px)">00:{{ str_pad($s, 2, '0', STR_PAD_LEFT) }}</span>@endif
                @endfor
            </div>
        </div>

        <div class="relative">
            @foreach ([
                ['V5', 'titles'], ['V4', 'graphics'], ['V3', 'effects'], ['V2', 'grade'], ['V1', 'video'], ['A1', 'voice'], ['A2', 'music'], ['A3', 'sfx'],
            ] as [$label, $track])
                <div class="flex items-center h-6 border-b border-slate-800/70">
                    <span class="w-9 flex-shrink-0 pl-2 font-bold {{ str_starts_with($label, 'A') ? 'text-emerald-400' : 'text-blue-300' }}">{{ $label }}</span>
                    <div class="relative flex-1 h-5 mr-2">
                        @switch($track)
                            @case('titles')
                                @foreach ($titles as [$left, $width, $name])
                                    <span class="absolute inset-y-0 rounded bg-violet-500/80 border border-violet-300/40 px-1 flex items-center text-white truncate" style="left: {{ $left }}%; width: {{ $width }}%">{{ $name }}</span>
                                @endforeach
                                @break
                            @case('effects')
                                @foreach ($effects as [$left, $width, $name])
                                    <span class="absolute inset-y-0 rounded bg-amber-400/80 border border-amber-200/40 px-1 flex items-center text-slate-950 font-semibold truncate" style="left: {{ $left }}%; width: {{ $width }}%">{{ $name }}</span>
                                @endforeach
                                @break
                            @case('graphics')
                                @foreach ($graphics as [$left, $width, $name])
                                    <span class="absolute inset-y-0 rounded bg-pink-500/75 border border-pink-300/40 px-1 flex items-center text-white truncate" style="left: {{ $left }}%; width: {{ $width }}%">{{ $name }}</span>
                                @endforeach
                                @break
                            @case('voice')
                                @foreach ($voice as [$left, $width])
                                    <span class="absolute inset-y-0 rounded bg-teal-600/50 border border-teal-300/40 flex items-center gap-px px-1 overflow-hidden" style="left: {{ $left }}%; width: {{ $width }}%">
                                        @for ($b = 0; $b < 30; $b++)
                                            <span class="flex-1 bg-teal-200/80 rounded-full" style="height: {{ 15 + abs(sin($b * 1.3 + $left)) * 70 }}%"></span>
                                        @endfor
                                    </span>
                                @endforeach
                                @break
                            @case('grade')
                                <span class="absolute inset-y-0 left-0 right-0 rounded bg-cyan-500/30 border border-cyan-400/50 px-1 flex items-center text-cyan-100">Color grade &middot; LUT + curves</span>
                                @foreach ([8, 25, 41, 58, 75, 91] as $k)
                                    <span class="absolute top-1/2 -translate-y-1/2 w-1.5 h-1.5 rotate-45 bg-cyan-200" style="left: {{ $k }}%"></span>
                                @endforeach
                                @break
                            @case('video')
                                @foreach ($clips as $i => $name)
                                    <span class="absolute inset-y-0 rounded overflow-hidden bg-blue-600 border border-blue-300/50 flex items-center" style="left: calc({{ $i / 6 * 100 }}% + 1px); width: calc({{ 100 / 6 }}% - 2px)">
                                        <img src="{{ asset('videos/editor/tl-' . $i . '.jpg') }}" alt="" class="h-full w-auto" loading="lazy">
                                        <span class="px-1 text-white truncate">{{ $name }}</span>
                                    </span>
                                @endforeach
                                @break
                            @case('music')
                                <span class="absolute inset-y-0 left-0 right-0 rounded bg-emerald-600/40 border border-emerald-400/40 flex items-center gap-px px-1 overflow-hidden">
                                    @for ($b = 0; $b < 96; $b++)
                                        <span class="flex-1 bg-emerald-300/80 rounded-full" style="height: {{ 20 + abs(sin($b * 0.7) * cos($b * 0.23)) * 75 }}%"></span>
                                    @endfor
                                </span>
                                @break
                            @case('sfx')
                                @foreach ($sfx as [$left, $width])
                                    <span class="absolute inset-y-0 rounded bg-emerald-500/70 border border-emerald-300/40 flex items-center justify-center" style="left: {{ $left }}%; width: {{ $width }}%" title="Whoosh"><span class="w-full h-1/2 bg-emerald-200/70 rounded-full mx-0.5"></span></span>
                                @endforeach
                                @break
                        @endswitch
                    </div>
                </div>
            @endforeach

            {{-- Playhead, moved by the script below in step with the video --}}
            <div class="absolute inset-y-0 left-9 right-2 pointer-events-none">
                <div data-playhead class="absolute -top-6 bottom-0 w-px bg-red-500" style="left: 0%">
                    <span class="absolute -top-0 -left-1.5 w-3 h-3 bg-red-500 rounded-sm"></span>
                </div>
            </div>
        </div>
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var still = window.matchMedia('(prefers-reduced-motion: reduce)');
            document.querySelectorAll('[data-editor-demo]').forEach(function (root) {
                var video = root.querySelector('video');
                var head = root.querySelector('[data-playhead]');
                var code = root.querySelector('[data-timecode]');
                var pad = function (n) { return String(n).padStart(2, '0'); };
                var sync = function () { if (still.matches) { video.pause(); } else { video.play().catch(function () {}); } };
                still.addEventListener('change', sync);
                sync();
                (function tick() {
                    var t = video.currentTime || 0;
                    head.style.left = (t / (video.duration || 12) * 100) + '%';
                    code.textContent = '00:00:' + pad(Math.floor(t)) + ':' + pad(Math.floor((t % 1) * 30));
                    requestAnimationFrame(tick);
                })();
            });
        });
    </script>
@endonce
