{{-- One video: a YouTube/Vimeo/Drive link or an MP4 in public/. Needs $video (url or file, title). --}}
@php($embed = \App\Support\VideoEmbed::url($video['url'] ?? null))
@php($poster = \App\Support\VideoEmbed::thumbnail($video['url'] ?? null))
@if ($embed)
    {{-- The preview image shows until the player has loaded on top of it. --}}
    <div class="w-full h-full bg-slate-800 bg-cover bg-center" @if ($poster) style="background-image: url('{{ $poster }}')" @endif>
        <iframe src="{{ $embed }}" title="{{ $video['title'] ?? 'Video' }}" class="w-full h-full" loading="lazy" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe>
    </div>
@elseif (! empty($video['file']))
    <video src="{{ asset($video['file']) }}" @if (! empty($video['poster'])) poster="{{ asset($video['poster']) }}" @endif class="w-full h-full object-cover" controls preload="none" playsinline></video>
@endif
