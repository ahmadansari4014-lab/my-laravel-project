{{-- Sample brand kit + 30-day content planner (generic example, no client details) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div class="rounded-3xl bg-white shadow-2xl p-5 border border-slate-200">
        <div class="text-[11px] font-bold uppercase tracking-widest text-slate-400 mb-3">Brand kit &middot; Sample</div>
        <div class="rounded-2xl bg-slate-900 text-center py-5 mb-4">
            <div class="text-white font-extrabold tracking-[0.3em] text-lg">YOUR NAME</div>
            <div class="text-cyan-300 text-[10px] tracking-[0.5em]">REAL ESTATE</div>
        </div>
        <div class="text-xs font-bold text-slate-500 mb-2">Color palette</div>
        <div class="flex gap-2 mb-4">
            @foreach (['#0f172a', '#2563eb', '#22d3ee', '#f59e0b', '#f8fafc'] as $c)
                <span class="w-8 h-8 rounded-lg border border-slate-200" style="background: {{ $c }}"></span>
            @endforeach
        </div>
        <div class="text-xs font-bold text-slate-500 mb-1">Fonts</div>
        <div class="text-xl font-extrabold text-slate-900 leading-tight">Heading</div>
        <div class="text-sm font-semibold text-slate-700">Subheading</div>
        <div class="text-xs text-slate-500">Body text for posts and flyers</div>
        <div class="mt-4 grid grid-cols-3 gap-2 text-[10px] font-bold text-center text-slate-600">
            <span class="rounded-lg bg-slate-100 py-2">Logo set</span><span class="rounded-lg bg-slate-100 py-2">Business card</span><span class="rounded-lg bg-slate-100 py-2">Post templates</span>
        </div>
    </div>
    <div class="rounded-3xl bg-white shadow-2xl p-5 border border-slate-200 sm:translate-y-8">
        <div class="text-[11px] font-bold uppercase tracking-widest text-slate-400 mb-3">Content planner &middot; Week 1</div>
        <div class="space-y-2">
            @foreach ([['Mon', 'Fun fact', 'bg-blue-600'], ['Tue', 'Reel: client question', 'bg-cyan-500'], ['Wed', 'Now listed', 'bg-amber-500'], ['Thu', 'Tips and tricks', 'bg-blue-600'], ['Fri', 'Reel: market quote', 'bg-cyan-500'], ['Sat', 'Client testimonial', 'bg-slate-900']] as [$d, $t, $bg])
                <div class="flex items-center gap-3 rounded-xl border border-slate-100 bg-slate-50 px-3 py-2">
                    <span class="w-10 text-center text-[11px] font-bold text-white rounded-md py-1 {{ $bg }}">{{ $d }}</span>
                    <span class="text-sm font-semibold text-slate-700">{{ $t }}</span>
                </div>
            @endforeach
        </div>
        <div class="mt-3 text-[11px] text-slate-400">Weeks 2 to 4: market report, myth buster, just sold, "did you know?"</div>
    </div>
</div>
