{{-- State limits on calls made by unlicensed assistants. Sources are on each state page (config/states.php). --}}
<section id="state-rules" class="cd-photo relative border-t border-slate-800/80 py-24" style="scroll-margin-top: 5rem">
    @include('partials.section-bg', ['photo' => 'plans', 'tone' => 'dark'])
    <div class="max-w-7xl mx-auto px-6">
        <div class="cd-panel text-center max-w-3xl mx-auto mb-10 reveal">
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4">Can We Cold Call in Your State?</h2>
            <p class="text-slate-400 text-lg">Our assistants do not hold a real estate license, and some states only let license holders call to find new clients. This is how we work in the states we know best.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ([
                ['Not available', ['texas', 'arizona', 'north-carolina', 'georgia'], 'These states need a license for calls that look for new clients, so you make the calls. Your assistant prepares the list, logs your notes and books the follow-ups.'],
                ['General interest only', ['california'], 'Your assistant may make a first call to check for general interest. Any talk about a property, price or terms goes to you.'],
                ['We ask your broker first', ['florida', 'new-york'], 'Prospecting calls are not on the official list of permitted tasks. We start only after your broker agrees.'],
            ] as [$label, $states, $text])
                <div class="reveal rounded-2xl border border-slate-800 bg-slate-900/70 p-6" style="--reveal-delay:{{ $loop->index * 80 }}ms">
                    <h3 class="text-lg font-bold text-white mb-4">{{ $label }}</h3>
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach ($states as $state)
                            <a href="{{ url('/real-estate-virtual-assistant/' . $state) }}" class="px-4 py-2 rounded-full border border-slate-700 bg-slate-900/70 text-cyan-300 text-sm font-semibold hover:border-cyan-400 hover:text-white transition">{{ Str::headline($state) }}</a>
                        @endforeach
                    </div>
                    <p class="text-slate-400 leading-relaxed">{{ $text }}</p>
                </div>
            @endforeach
        </div>
        <p class="cd-panel reveal text-slate-400 text-center text-sm max-w-3xl mx-auto" style="margin-top: 2.5rem">In another state? We check the rules with you before any call is made. Tap a state to see its rules and the source. This is general information, not legal advice.</p>
    </div>
</section>
