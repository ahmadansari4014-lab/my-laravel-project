{{-- A day with your assistant --}}
<div class="cd-photo bg-white py-24 border-t border-slate-100">
    @include('partials.section-bg', ['photo' => 'day'])
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="cd-panel">
            <p class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-3">A day with your assistant</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-5">Here Is What Gets Done While You Sell</h2>
            <p class="text-base md:text-lg text-slate-600 leading-relaxed mb-8">Your assistant works your US business day, inside your own CRM, inbox and calendar. This is a typical day for an agent client. We build yours around the tasks you hand off.</p>
            <a href="{{ config('site.booking_url') ?: route('contact') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-blue-600 text-white font-bold hover:bg-blue-700 transition-colors">Plan My Assistant's Day</a>
        </div>
        <div style="--reveal-delay:{{ ($loop->index ?? 0) * 90 }}ms" class="reveal rounded-3xl bg-slate-900 p-6 sm:p-8 shadow-2xl border border-slate-800">
            <div class="flex items-center justify-between mb-6">
                <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest">Today's task log</span>
                <span class="text-xs text-slate-400">Your time zone</span>
            </div>
            <ol class="space-y-4">
                @foreach ([
                    ['8:00 AM', 'Replied to 6 overnight web leads', 'CRM'],
                    ['9:30 AM', 'Booked 3 showings and sent confirmations', 'Calendar'],
                    ['11:00 AM', 'Updated a new listing and ordered photos', 'MLS'],
                    ['1:00 PM', 'Chased lender and title for an inspection date', 'Transaction'],
                    ['3:00 PM', 'Scheduled this week\'s Just Listed posts', 'Social'],
                    ['5:00 PM', 'Sent your daily report and tomorrow\'s plan', 'Report'],
                ] as [$time, $task, $tag])
                    <li class="flex items-start gap-4">
                        <span class="w-20 shrink-0 text-sm font-bold text-cyan-300">{{ $time }}</span>
                        <span class="flex-1 text-slate-200">{{ $task }}</span>
                        <span class="hidden sm:inline-block shrink-0 text-xs font-bold text-slate-900 bg-cyan-400 rounded-full px-3 py-1">{{ $tag }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</div>
