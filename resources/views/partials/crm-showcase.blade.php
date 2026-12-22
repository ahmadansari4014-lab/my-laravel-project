{{-- Interactive CRM showcase. Sample data only. --}}
<section class="{{ isset($photo) ? 'cd-photo ' : '' }}relative bg-slate-950 py-24 overflow-hidden"@isset($photo) style="overflow: clip"@endisset>
    @isset($photo)@include('partials.home.section-bg', ['tone' => 'dark'])@endisset
    <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[900px] h-[500px] rounded-full bg-blue-600/20 blur-[140px]" aria-hidden="true"></div>
    <div class="relative max-w-6xl mx-auto px-6">
        <div class="reveal text-center max-w-3xl mx-auto mb-10">
            <p class="text-sm font-bold text-cyan-400 uppercase tracking-widest mb-3">CRM management</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight mb-5">Thousands of Leads. Nurtured Every Day.</h2>
            <p class="text-slate-300 text-lg leading-relaxed">Your CRM is full of people who could buy or sell this year. We clean it, follow up, send your newsletters and book the appointments. Click through to see how.</p>
            <div class="mt-6 flex flex-wrap justify-center gap-2">
                @foreach (['BoldTrail', 'kvCORE', 'Follow Up Boss', 'HubSpot', '+ any other CRM'] as $crm)
                    <span class="rounded-full border border-slate-700 bg-slate-900 px-4 py-1.5 text-sm font-bold {{ $loop->last ? 'text-cyan-300 border-cyan-400/40' : 'text-slate-200' }}">{{ $crm }}</span>
                @endforeach
            </div>
        </div>

        <div x-data="{ tab: 'pipeline', done: [] }" class="reveal rounded-3xl border border-slate-700 bg-slate-900 shadow-2xl shadow-blue-900/30 overflow-hidden">
            {{-- window bar --}}
            <div class="flex items-center gap-2 px-5 py-3 border-b border-slate-800 bg-slate-950/60">
                <span class="w-3 h-3 rounded-full bg-red-400"></span><span class="w-3 h-3 rounded-full bg-amber-400"></span><span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                <span class="ml-3 text-xs font-semibold text-slate-400">Your CRM &middot; managed by Cloud Dextra</span>
                <span class="ml-auto text-[10px] font-bold uppercase tracking-widest text-slate-500 border border-slate-700 rounded-full px-2 py-0.5">Sample data</span>
            </div>
            {{-- stats --}}
            <div class="grid grid-cols-2 md:grid-cols-4 border-b border-slate-800">
                @foreach ([['Contacts organized', 'Every lead tagged'], ['New leads', 'Replied the same day'], ['Nurture plans', 'Running automatically'], ['Appointments', 'Booked on your calendar']] as [$k, $v])
                    <div class="p-5 {{ $loop->last ? '' : 'md:border-r' }} border-slate-800">
                        <div class="text-white font-extrabold">{{ $k }}</div>
                        <div class="text-xs text-cyan-300 font-semibold">{{ $v }}</div>
                    </div>
                @endforeach
            </div>
            {{-- tabs --}}
            <div class="flex overflow-x-auto border-b border-slate-800 text-sm font-bold">
                @foreach (['pipeline' => 'Lead pipeline', 'nurture' => 'Nurture plan', 'newsletters' => 'Newsletters', 'tasks' => "Today's tasks"] as $key => $label)
                    <button type="button" @click="tab = '{{ $key }}'" :class="tab === '{{ $key }}' ? 'text-white border-cyan-400 bg-slate-800/60' : 'text-slate-400 border-transparent hover:text-white'" class="whitespace-nowrap px-5 py-4 border-b-2 transition-colors">{{ $label }}</button>
                @endforeach
            </div>

            <div class="p-5 sm:p-8">
                {{-- Pipeline --}}
                <div x-show="tab === 'pipeline'" x-transition.opacity>
                    <div class="overflow-x-auto pb-2">
                        <div class="grid grid-cols-6 gap-3 min-w-[900px]">
                            @foreach ([
                                ['New', 'bg-blue-500', [['J. Parker', 'Buyer · Website'], ['M. Lopez', 'Seller · Zillow'], ['A. Chen', 'Buyer · Facebook']]],
                                ['Contacted', 'bg-cyan-500', [['R. Patel', 'Buyer · Open house'], ['S. Kim', 'Seller · Referral']]],
                                ['Nurturing', 'bg-indigo-500', [['T. Brown', 'Buyer · 6 to 12 months'], ['L. Davis', 'Past client'], ['K. Moore', 'Sphere']]],
                                ['Appointment', 'bg-amber-500', [['D. Wilson', 'Listing appointment'], ['E. Garcia', 'Buyer consult']]],
                                ['Under contract', 'bg-emerald-500', [['N. Taylor', 'Closing in 21 days']]],
                                ['Closed', 'bg-slate-500', [['C. White', 'Review requested']]],
                            ] as [$stage, $color, $cards])
                                <div class="rounded-2xl bg-slate-950/60 border border-slate-800 p-3">
                                    <div class="flex items-center gap-2 mb-3"><span class="w-2 h-2 rounded-full {{ $color }}"></span><span class="text-xs font-bold text-slate-200">{{ $stage }}</span><span class="ml-auto text-[10px] text-slate-500">{{ count($cards) }}</span></div>
                                    <div class="space-y-2">
                                        @foreach ($cards as [$n, $d])
                                            <div class="rounded-xl bg-slate-800 border border-slate-700 p-3 hover:border-cyan-400 transition-colors">
                                                <div class="text-sm font-bold text-white">{{ $n }}</div>
                                                <div class="text-[11px] text-slate-400">{{ $d }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <p class="mt-5 text-sm text-slate-400">Every lead gets a stage, a source and a next step. Nobody sits in "New" for long.</p>
                </div>

                {{-- Nurture plan --}}
                <div x-show="tab === 'nurture'" x-transition.opacity style="display:none">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <ol class="relative border-l-2 border-slate-700 ml-3 space-y-5">
                            @foreach ([['Minute 0', 'Instant text and email reply to every new lead'], ['Day 1', 'Phone call to qualify: timeline, budget, area'], ['Day 2', 'Listing alerts set up for their search'], ['Day 7', 'Check-in text with new homes that match'], ['Day 14', 'Local market report by email'], ['Every month', 'Monthly newsletter'], ['Every 90 days', 'Home value update for past clients and owners']] as [$when, $what])
                                <li class="ml-6">
                                    <span class="absolute -left-[9px] mt-1.5 w-4 h-4 rounded-full bg-cyan-400 border-4 border-slate-900"></span>
                                    <div class="text-xs font-bold uppercase tracking-widest text-cyan-300">{{ $when }}</div>
                                    <div class="text-white font-semibold">{{ $what }}</div>
                                </li>
                            @endforeach
                        </ol>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 content-start">
                            @foreach ([['Hot leads', 'Ready in 0 to 3 months', 'Call and text every few days until an appointment is set.'], ['Warm leads', '3 to 12 months', 'Weekly listings, monthly newsletter and a call every month.'], ['Cold leads', '12+ months or no reply', 'Long-term email drip so you stay top of mind.'], ['Past clients and sphere', 'Your best source of referrals', 'Birthdays, home anniversaries, home value updates.']] as [$seg, $time, $plan])
                                <div class="rounded-2xl bg-slate-800 border border-slate-700 p-4">
                                    <div class="font-bold text-white">{{ $seg }}</div>
                                    <div class="text-xs font-semibold text-cyan-300 mb-2">{{ $time }}</div>
                                    <p class="text-sm text-slate-400">{{ $plan }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Newsletters --}}
                <div x-show="tab === 'newsletters'" x-transition.opacity style="display:none">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                        <div class="space-y-4">
                            @foreach ([['Weekly newsletter', 'Every Tuesday', 'New listings, a just-sold home and one quick buyer or seller tip.'], ['Monthly market report', 'First week of the month', 'Prices, days on market and inventory in your area, with your comments.'], ['Seasonal and holiday emails', 'A few times a year', 'Friendly touches that keep past clients and your sphere warm.']] as [$t, $w, $d])
                                <div class="rounded-2xl bg-slate-800 border border-slate-700 p-5">
                                    <div class="flex items-center justify-between gap-3"><span class="font-bold text-white">{{ $t }}</span><span class="text-xs font-bold text-slate-900 bg-cyan-400 rounded-full px-3 py-1 whitespace-nowrap">{{ $w }}</span></div>
                                    <p class="text-sm text-slate-400 mt-2">{{ $d }}</p>
                                </div>
                            @endforeach
                            <p class="text-sm text-slate-400">We write, design and send them from your CRM, in your brand, and track opens and replies.</p>
                        </div>
                        <div class="rounded-2xl bg-white overflow-hidden shadow-2xl">
                            <div class="bg-slate-900 text-center py-4"><div class="text-white font-extrabold tracking-[0.3em]">YOUR NAME</div><div class="text-cyan-300 text-[10px] tracking-[0.5em]">REAL ESTATE</div></div>
                            <img src="{{ asset('Images/bg/grow.jpg') }}?v=3" alt="" class="w-full h-36 object-cover" loading="lazy">
                            <div class="p-5">
                                <div class="text-xs font-bold uppercase tracking-widest text-blue-600 mb-1">This month in your market</div>
                                <div class="text-lg font-extrabold text-slate-900 mb-2">3 Things Buyers Should Know Before Spring</div>
                                <p class="text-sm text-slate-600 mb-4">A short, useful read with new listings, recent sales and one tip, so your name is the first one they think of.</p>
                                <span class="inline-block rounded-full bg-blue-600 text-white text-sm font-bold px-5 py-2">See new listings</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tasks --}}
                <div x-show="tab === 'tasks'" x-transition.opacity style="display:none">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach (['Reply to 4 new web leads', 'Call 10 warm leads from last month', 'Move 2 leads to Appointment', 'Update notes after yesterday\'s showings', 'Merge duplicate contacts', 'Schedule Tuesday\'s newsletter', 'Send home value updates to past clients', 'Prepare the weekly pipeline report'] as $i => $task)
                            <button type="button" @click="done.includes({{ $i }}) ? done = done.filter(x => x !== {{ $i }}) : done.push({{ $i }})" class="flex items-center gap-3 rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-left hover:border-cyan-400 transition-colors">
                                <span class="w-6 h-6 shrink-0 rounded-md border-2 flex items-center justify-center text-sm font-bold" :class="done.includes({{ $i }}) ? 'bg-cyan-400 border-cyan-400 text-slate-900' : 'border-slate-500 text-transparent'">✓</span>
                                <span class="text-sm font-semibold" :class="done.includes({{ $i }}) ? 'text-slate-500 line-through' : 'text-slate-200'">{{ $task }}</span>
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-5 text-sm text-slate-400">Tap a task to tick it off. This is what your assistant works through every business day.</p>
                </div>
            </div>
        </div>

        <div class="reveal mt-10 text-center">
            <a href="{{ route('services.show', 'crm-management') }}" class="inline-flex items-center justify-center px-7 py-3.5 rounded-full bg-cyan-400 text-slate-900 font-bold hover:bg-cyan-300 transition-colors">See CRM Management</a>
        </div>
    </div>
</section>
