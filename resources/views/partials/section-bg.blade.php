{{--
    Background picture for a page section. Put it first inside the section and give the
    section the class "cd-photo". Needs $photo (file name in public/Images/bg/sections).
    Optional $tone: 'light' (default) or 'dark', matching the section's text colour.
    Text that is not in a card needs a parent with "cd-panel" so it stays readable.
    Add "cd-wide" to the section when it is narrower than the screen.
    The picture stays in view while the section scrolls, so tall phone sections are not over-zoomed.
--}}
@once
<style>
    /* "clip" instead of "hidden" so position: sticky works inside the page */
    html, body { overflow-x: clip; }
    .cd-photo { position: relative; isolation: isolate; }
    .cd-photo-bg { position: absolute; inset: 0; z-index: -1; pointer-events: none; }
    .cd-wide > .cd-photo-bg { left: 50%; right: auto; width: 100vw; margin-left: -50vw; }
    .cd-photo-bg img { position: sticky; top: 0; display: block; width: 100%; max-width: none; height: 100vh; max-height: 100%; object-fit: cover; }
    .cd-photo-bg::after { content: ''; position: absolute; inset: 0; }
    .cd-photo-light::after { background: rgba(239, 246, 255, .3); }
    .cd-photo-dark::after { background: linear-gradient(rgba(2, 6, 23, .62), rgba(8, 24, 62, .5), rgba(2, 6, 23, .62)); }

    .cd-panel { padding: 1.5rem; border-radius: 1.5rem; -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); }
    @media (min-width: 768px) { .cd-panel { padding: 1.75rem 2.25rem; } }
    .cd-fit { width: -moz-fit-content; width: fit-content; margin-left: auto; margin-right: auto; }
    .cd-photo-light ~ .cd-panel, .cd-photo-light ~ * .cd-panel { background: rgba(255, 255, 255, .93); box-shadow: 0 10px 30px rgba(15, 23, 42, .12); }
    .cd-photo-dark ~ .cd-panel, .cd-photo-dark ~ * .cd-panel { background: rgba(2, 6, 23, .62); }
    .cd-photo-light ~ * p.text-slate-400 { color: #475569; }
    .cd-photo-dark ~ * .text-slate-400 { color: #cbd5e1; }
    .cd-photo-dark ~ * .bg-white\/10 { background-color: rgba(2, 6, 23, .62); }
</style>
@endonce
<div class="cd-photo-bg cd-photo-{{ $tone ?? 'light' }}" aria-hidden="true">
    <img src="{{ asset('Images/bg/sections/'.$photo.'.webp') }}" alt="" loading="lazy" decoding="async">
</div>
