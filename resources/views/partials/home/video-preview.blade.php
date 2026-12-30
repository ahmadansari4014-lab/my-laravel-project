{{-- Video portfolio preview --}}
@php($previewVideos = array_slice(config('video-portfolio.videos', []), 0, 3))
@if ($previewVideos)
<div class="cd-photo bg-slate-950 py-24">
    @include('partials.section-bg', ['photo' => 'video', 'tone' => 'dark'])
    <div class="max-w-6xl mx-auto px-6">
        <div class="cd-panel flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <p class="text-sm font-bold text-cyan-400 uppercase tracking-widest mb-3">Video editing</p>
                <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-4">Listing Videos That Stop the Scroll</h2>
                <p class="text-slate-300 leading-relaxed">Cinematic listing videos, walkthrough tours and Reels, edited by our team and ready to post.</p>
            </div>
            <a href="{{ route('video-portfolio') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-full border border-cyan-400 text-cyan-300 font-bold hover:bg-cyan-400 hover:text-slate-900 transition-colors shrink-0">See All Videos</a>
        </div>
        <div class="cd-home-swipe grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-4xl mx-auto">
            @foreach ($previewVideos as $video)
                <article class="rounded-2xl overflow-hidden border border-slate-800 bg-slate-900">
                    <div class="{{ ! empty($video['vertical']) ? 'aspect-[9/16]' : 'aspect-video' }} bg-slate-800">
                        @include('partials.video-player', ['video' => $video])
                    </div>
                    <div class="p-4 text-white font-bold">{{ $video['title'] }}</div>
                </article>
            @endforeach
        </div>
    </div>
</div>
@endif
