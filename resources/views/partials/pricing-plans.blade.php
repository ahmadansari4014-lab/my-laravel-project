{{-- Pricing plans from config/site.php. A plan with no price shows "Custom quote". --}}
<div class="mb-8 flex justify-center"><span class="inline-flex items-center gap-2 rounded-full bg-cyan-400/15 border border-cyan-400/40 px-5 py-2 text-sm font-bold text-blue-700">🎁 Every plan starts with a 1-week free trial and a free cinematic listing video</span></div>
@php($bookUrl = config('site.booking_url') ?: route('contact'))
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach (config('site.pricing.plans') as $plan)
        <div class="relative rounded-3xl p-8 flex flex-col {{ $plan['featured'] ? 'bg-slate-900 text-white border-2 border-cyan-400 shadow-2xl shadow-cyan-500/10' : 'bg-white text-slate-900 border border-slate-200' }}">
            @if ($plan['featured'])
                <span class="absolute -top-3 left-8 rounded-full bg-cyan-400 px-3 py-1 text-xs font-bold text-slate-950">Most popular</span>
            @endif
            <h3 class="text-xl font-bold mb-1">{{ $plan['name'] }}</h3>
            <p class="text-sm {{ $plan['featured'] ? 'text-slate-300' : 'text-slate-500' }} mb-6">{{ $plan['hours'] }}</p>
            <div class="mb-6">
                @if ($plan['price'])
                    <span class="text-4xl font-extrabold {{ $plan['featured'] ? 'text-cyan-300' : 'text-blue-600' }}">{{ $plan['price'] }}</span>
                    <span class="text-sm {{ $plan['featured'] ? 'text-slate-300' : 'text-slate-500' }}">{{ $plan['unit'] }}</span>
                @else
                    <span class="text-2xl font-extrabold {{ $plan['featured'] ? 'text-cyan-300' : 'text-blue-600' }}">Custom quote</span>
                    <span class="block text-sm {{ $plan['featured'] ? 'text-slate-300' : 'text-slate-500' }}">Priced on your free strategy call</span>
                @endif
            </div>
            <ul class="space-y-3 mb-8 flex-grow">
                @foreach ($plan['includes'] as $item)
                    <li class="flex items-start gap-2 text-sm {{ $plan['featured'] ? 'text-slate-200' : 'text-slate-700' }}">
                        <svg class="w-5 h-5 text-cyan-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
            <a href="{{ $bookUrl }}" @if (config('site.booking_url')) target="_blank" rel="noopener" @endif class="block text-center rounded-full px-6 py-3 font-bold transition {{ $plan['featured'] ? 'bg-cyan-400 text-slate-950 hover:bg-cyan-300' : 'bg-slate-900 text-white hover:bg-blue-600' }}">
                Book a Free Strategy Call
            </a>
        </div>
    @endforeach
</div>
