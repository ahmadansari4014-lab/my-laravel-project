{{-- How we grow social media and rank websites --}}
<div class="cd-photo bg-white py-24 border-t border-slate-100">
    @include('partials.section-bg', ['photo' => 'growth'])
    <div class="max-w-6xl mx-auto px-6">
        <div class="cd-panel reveal text-center max-w-3xl mx-auto mb-12">
            <p class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-3">Digital growth</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">How We Grow Your Social Media and Rank Your Website</h2>
            <p class="text-slate-600 leading-relaxed">A clear monthly process, so buyers and sellers in your area keep finding you online.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @foreach ([
                ['Social media growth', 'social-media-management', [
                    ['Review', 'We study your brand, your market and the local accounts that already do well.'],
                    ['Plan', 'A monthly content calendar of listings, Reels, market updates and tips, approved by you.'],
                    ['Create and post', 'Branded graphics, edited videos and captions, scheduled on Instagram, Facebook and LinkedIn.'],
                    ['Engage and measure', 'We reply to comments and messages and report reach, followers and leads every month.'],
                ]],
                ['Website and Google ranking', 'seo', [
                    ['Audit', 'We check your site speed, pages, Google Business Profile and current rankings against competitors.'],
                    ['Target', 'We choose the city and neighborhood searches local buyers and sellers actually use.'],
                    ['Improve', 'On-page fixes, neighborhood and blog content, local citations and weekly Google posts.'],
                    ['Report', 'A monthly ranking report. SEO takes time and depends on many factors, so we show progress honestly.'],
                ]],
            ] as [$title, $slug, $steps])
                <div style="--reveal-delay:{{ ($loop->index ?? 0) * 90 }}ms" class="reveal rounded-3xl bg-slate-900 p-8 sm:p-10 border border-slate-800">
                    <h3 class="text-2xl font-extrabold text-white mb-6">{{ $title }}</h3>
                    <ol class="space-y-5 mb-8">
                        @foreach ($steps as [$step, $text])
                            <li class="flex items-start gap-4">
                                <span class="w-9 h-9 shrink-0 rounded-full bg-cyan-400 text-slate-900 font-bold flex items-center justify-center">{{ $loop->iteration }}</span>
                                <div>
                                    <div class="font-bold text-white">{{ $step }}</div>
                                    <p class="text-slate-300 leading-relaxed">{{ $text }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <a href="{{ route('services.show', $slug) }}" class="text-cyan-400 font-bold hover:text-cyan-300">See the full service &rarr;</a>
                </div>
            @endforeach
        </div>
    </div>
</div>
