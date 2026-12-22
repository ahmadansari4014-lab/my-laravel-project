{{-- Who works on your account + data safety --}}
<div class="cd-photo bg-white py-24 border-t border-slate-100">
    @include('partials.section-bg', ['photo' => 'team'])
    <div class="max-w-6xl mx-auto px-6">
        <div class="cd-panel reveal text-center max-w-3xl mx-auto mb-12">
            <p class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-3">Our team</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">Who Works on Your Account</h2>
            <p class="text-slate-600 leading-relaxed">Cloud Dextra LLC is a US company registered in New Mexico. Your assistant works from our Islamabad office during your US business hours.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-20">
            @foreach ([
                ['Your dedicated assistant', 'The same trained person every day, working inside your CRM, inbox and calendar.'],
                ['Your account manager', 'Checks quality, sends your weekly report and covers when your assistant is away.'],
                ['Specialists on call', 'Web, SEO, social media, video editing and bookkeeping help whenever you need it.'],
            ] as [$title, $text])
                <div style="--reveal-delay:{{ ($loop->index ?? 0) * 90 }}ms" class="reveal rounded-3xl bg-slate-900 p-8 border border-slate-800">
                    <h3 class="text-xl font-bold text-white mb-3">{{ $title }}</h3>
                    <p class="text-slate-300 leading-relaxed">{{ $text }}</p>
                </div>
            @endforeach
        </div>
        <div style="--reveal-delay:{{ ($loop->index ?? 0) * 90 }}ms" class="reveal rounded-3xl bg-slate-50 border border-slate-200 p-6 sm:p-10">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Your Logins and Client Data Stay Safe</h2>
                <a href="{{ route('security') }}" class="text-blue-600 font-bold hover:text-blue-800 shrink-0">How we protect your data &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['No shared passwords', 'Access through password managers you can revoke in one click.'],
                    ['Only the access needed', 'Your assistant sees only the tools and records for your tasks.'],
                    ['NDA on every account', 'Our team works under NDAs, and we will sign yours too.'],
                    ['US texting and calling rules', 'Opt-in only texting, STOP honored, Do Not Call checks.'],
                ] as [$title, $text])
                    <div>
                        <div class="flex items-center gap-2 font-bold text-slate-900 mb-2"><svg class="w-5 h-5 text-cyan-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>{{ $title }}</div>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
