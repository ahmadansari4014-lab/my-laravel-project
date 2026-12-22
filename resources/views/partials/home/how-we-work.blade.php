{{-- How we work with you: discussions, onboarding, communication --}}
<div class="cd-photo bg-slate-50 py-24 border-t border-slate-100">
    @include('partials.section-bg', ['photo' => 'meetings'])
    <div class="max-w-6xl mx-auto px-6">
        <div class="cd-panel reveal text-center max-w-3xl mx-auto mb-12">
            <p class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-3">Working together</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">How We Talk, Plan and Report</h2>
            <p class="text-slate-600 leading-relaxed">From the first call to the weekly report, you always know who is working on your business and what got done.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ([
                ['Free strategy call', 'A 30-minute call about your business, your tools and where your time goes. No pressure and no contract.'],
                ['Written task plan in 48 hours', 'We send a plan listing every task we will take over, how it will be done and the hours it needs.'],
                ['Onboarding in 3 to 5 days', 'Secure tool access through a password manager, a walkthrough of your workflows and written checklists you approve.'],
                ['Daily updates', 'Your assistant sends an end-of-day recap by email or WhatsApp, and you can message them during your business hours.'],
                ['Weekly report', 'Your account manager reports what was done, what is next and anything that needs your decision.'],
                ['Regular check-ins', 'We review the plan with you, adjust hours and add services such as marketing or video as you grow.'],
            ] as [$title, $text])
                <div style="--reveal-delay:{{ ($loop->index ?? 0) * 90 }}ms" class="reveal rounded-3xl bg-white border border-slate-200 p-8 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                    <div class="w-10 h-10 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center mb-5">{{ $loop->iteration }}</div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $title }}</h3>
                    <p class="text-slate-600 leading-relaxed">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
