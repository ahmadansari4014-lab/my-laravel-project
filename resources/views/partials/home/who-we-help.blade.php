{{-- Who we help --}}
<div class="cd-photo bg-white py-20">
    @include('partials.section-bg', ['photo' => 'who-we-help'])
    <div class="max-w-6xl mx-auto px-6">
        <div class="cd-panel reveal text-center max-w-3xl mx-auto mb-12">
            <p class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-3">Who we help</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Built for Busy Real Estate Professionals</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['Solo agents', 'Stop doing admin at night. Your assistant handles follow-up, your CRM and listing paperwork so you can stay with clients.', 'solo-agents'],
                ['Real estate teams', 'Keep every agent\'s leads moving. One assistant routes leads, books showings and keeps the pipeline clean for the whole team.', 'real-estate-teams'],
                ['Brokerages', 'Give your agents shared back-office support for transactions, listings and marketing without adding local headcount.', 'brokerages'],
                ['Small businesses', 'Hand off your inbox, calendar, QuickBooks and social media to a trained assistant who works your US hours.', null],
            ] as [$title, $text, $slug])
                <div style="--reveal-delay:{{ ($loop->index ?? 0) * 90 }}ms" class="cd-home-who reveal rounded-3xl border border-slate-200 bg-slate-50 p-8 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                    <div class="w-12 h-12 rounded-2xl bg-slate-900 text-cyan-300 font-bold flex items-center justify-center mb-5">{{ $loop->iteration }}</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $title }}</h3>
                    <p class="text-slate-600 leading-relaxed">{{ $text }}</p>
                    @if ($slug)<a href="{{ route('for', $slug) }}" class="inline-block mt-4 font-bold text-blue-700 hover:underline">How we help {{ strtolower($title) }}</a>@endif
                </div>
            @endforeach
        </div>
    </div>
</div>
