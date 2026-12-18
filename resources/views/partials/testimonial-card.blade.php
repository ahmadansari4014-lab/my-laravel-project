{{-- One testimonial from config/testimonials.php --}}
<figure class="bg-slate-50 border border-slate-200 rounded-3xl p-8 flex flex-col justify-between">
    <div>
        <div class="flex text-amber-400 gap-1 mb-5" aria-label="5 out of 5 stars">
            @for ($i = 0; $i < 5; $i++)
                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            @endfor
        </div>
        <blockquote class="text-slate-700 text-base md:text-lg leading-relaxed mb-6">"{{ $t['quote'] }}"</blockquote>
        @if (! empty($t['result']))
            <p class="text-lg font-extrabold text-blue-600 mb-6">{{ $t['result'] }}</p>
        @endif
    </div>
    <figcaption class="flex items-center gap-4 pt-6 border-t border-slate-200">
        @if (! empty($t['logo']))
            <img src="{{ asset($t['logo']) }}" class="shrink-0 object-contain" style="height:3.5rem;width:auto" alt="{{ $t['company'] ?? $t['name'] }} logo">
        @elseif (! empty($t['photo']))
            <img src="{{ asset($t['photo']) }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-slate-200" alt="{{ $t['name'] }}">
        @else
            <span class="w-12 h-12 rounded-full bg-slate-900 text-cyan-300 font-bold flex items-center justify-center" aria-hidden="true">{{ mb_substr($t['name'], 0, 1) }}</span>
        @endif
        <div>
            <div class="font-bold text-slate-900">{{ $t['name'] }}</div>
            @if (! empty($t['company']))
                <div class="text-sm text-slate-500">{{ $t['company'] }}</div>
            @endif
        </div>
    </figcaption>
</figure>
