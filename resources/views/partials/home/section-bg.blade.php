{{--
    Background picture for a homepage section. Put it first inside the section and
    give the section the class "cd-photo". Needs $photo (file name in
    public/Images/bg/home). Optional $tone: 'light' (default) or 'dark', matching the text.
    The picture stays in view while the section scrolls, so tall phone sections are not over-zoomed.
--}}
@once
<style>
    /* "clip" instead of "hidden" so position: sticky works inside the page */
    html, body { overflow-x: clip; }
    .cd-photo { position: relative; isolation: isolate; }
    .cd-photo-bg { position: absolute; inset: 0; z-index: -1; pointer-events: none; }
    .cd-photo-bg img { position: sticky; top: 0; display: block; width: 100%; height: 100vh; max-height: 100%; object-fit: cover; }
    .cd-photo-bg::after { content: ''; position: absolute; inset: 0; }
    .cd-photo-light::after { background: linear-gradient(90deg, rgba(248, 250, 252, .5), rgba(248, 250, 252, .7) 14%, rgba(248, 250, 252, .7) 86%, rgba(248, 250, 252, .5)); }
    .cd-photo-dark::after { background: linear-gradient(rgba(2, 6, 23, .82), rgba(8, 20, 48, .74), rgba(2, 6, 23, .82)); }
    /* Slightly darker small text so it stays readable over a light picture */
    .cd-photo-light ~ * p.text-blue-600, .cd-photo-light ~ * a.text-blue-600 { color: #1e40af; }
    .cd-photo-light ~ * p.text-slate-400 { color: #475569; }
</style>
@endonce
<div class="cd-photo-bg cd-photo-{{ $tone ?? 'light' }}" aria-hidden="true">
    <img src="{{ asset('Images/bg/home/'.$photo.'.webp') }}" alt="" loading="lazy" decoding="async">
</div>
