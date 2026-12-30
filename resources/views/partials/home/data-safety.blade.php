{{-- Data safety, short version of the Trust and Security page --}}
<div class="cd-photo bg-white py-24 border-t border-slate-100">
    @include('partials.section-bg', ['photo' => 'team'])
    <div class="max-w-6xl mx-auto px-6">
        <div class="reveal rounded-3xl bg-slate-50 border border-slate-200 p-6 sm:p-10">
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
