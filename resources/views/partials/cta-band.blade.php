{{-- Closing call to action used at the bottom of pages. --}}
@php($bookUrl = config('site.booking_url') ?: route('contact'))
<section class="cd-photo bg-slate-900">
    @include('partials.section-bg', ['photo' => 'start', 'tone' => 'dark'])
    <div class="max-w-4xl mx-auto px-6 py-20">
        <div class="cd-panel text-center">
        <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-4 tracking-tight">{{ $title ?? 'Get Your Time Back This Month' }}</h2>
        <p class="text-slate-300 text-lg mb-8">{{ $text ?? 'Try a dedicated assistant free for 1 week, plus a free cinematic listing video. Or book a free strategy call. We will map the tasks to hand off first and the hours you need.' }}</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ $bookUrl }}" @if (config('site.booking_url')) target="_blank" rel="noopener" @endif class="w-full sm:w-auto px-8 py-4 rounded-full bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold transition">Start Your 1-Week Free Trial</a>
            <a href="tel:{{ config('company.phone.tel') }}" class="w-full sm:w-auto px-8 py-4 rounded-full border border-slate-600 text-white font-bold hover:border-cyan-400 hover:text-cyan-300 transition">Call {{ config('company.phone.display') }}</a>
        </div>
    </div>
    </div>
</section>
