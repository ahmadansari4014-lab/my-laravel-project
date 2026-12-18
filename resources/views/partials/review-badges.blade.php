{{-- Links to public review profiles from config/site.php. Shows nothing until one is added. --}}
@if (count(config('site.review_profiles')))
    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
        @foreach (config('site.review_profiles') as $profile)
            <a href="{{ $profile['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-700 hover:border-cyan-400">
                <span class="text-amber-500" aria-hidden="true">★</span>
                <span><strong>{{ $profile['rating'] ?? '' }}</strong> {{ $profile['name'] }}@isset($profile['count']) ({{ $profile['count'] }})@endisset</span>
            </a>
        @endforeach
    </div>
@endif
