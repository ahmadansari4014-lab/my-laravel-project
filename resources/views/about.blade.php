@extends('layouts.app')

@section('title', 'About Us: US Company, Team in Islamabad')
@section('meta_description', 'Cloud Dextra LLC is a New Mexico company with a trained team of real estate virtual assistants working from our Islamabad office during US business hours.')

@section('content')
<!-- Setup Alpine Data if needed for future interactions -->
<div x-data="{}" class="relative">

    <!-- 1. Cinematic Hero Section -->
    <div class="relative w-full py-20 sm:py-32 md:py-48 flex items-center justify-center overflow-hidden group">
        <div class="absolute inset-0">
            <img src="{{ asset('Images/bg/about.jpg') }}" class="w-full h-full object-cover transition-transform duration-[20s] group-hover:scale-110" alt="Corporate Headquarters">
            <!-- Sleek Dark Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/80 via-slate-900/60 to-slate-900"></div>
        </div>
        
        @include('partials.hero-glow', ['chips' => [['✓','US LLC, New Mexico'], ['★','Same assistant every day'], ['⌂','Office in Islamabad'], ['⏱','Your US business hours']]])
        <div class="relative z-10 w-full max-w-5xl mx-auto px-6 text-center">
            <span class="text-blue-400 font-bold tracking-widest uppercase text-sm mb-6 inline-block border border-blue-400/30 bg-blue-400/10 px-4 py-2 rounded-full backdrop-blur-sm">
                About Cloud Dextra
            </span>
            <h1 class="reveal text-4xl sm:text-5xl md:text-7xl font-extrabold text-white mb-6 tracking-tight drop-shadow-lg">
                A US Company With a <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Trained Team in Islamabad</span>
            </h1>
            <p style="--reveal-delay:120ms" class="reveal text-base sm:text-xl text-slate-300 max-w-3xl mx-auto font-light leading-relaxed">
                {{ config('company.legal_name') }} is registered in New Mexico. Our assistants work from our Islamabad office during US business hours, handling the CRM, follow-up, paperwork and marketing that take agents away from clients.
            </p>
        </div>
    </div>

    <!-- 2. By The Numbers (Data Ribbon) -->
    <div class="cd-photo pb-24" style="display: flow-root">
    @include('partials.section-bg', ['photo' => 'office'])
    <div class="max-w-7xl mx-auto px-6 mb-20 relative z-20 -mt-12">
        <div class="bg-slate-900 border border-slate-700 rounded-3xl p-6 sm:p-10 shadow-2xl grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8 text-center">
            @foreach (config('site.stats') as $stat)
                <div>
                    <div class="text-2xl sm:text-3xl md:text-4xl font-black text-white mb-2 leading-tight">{{ $stat['value'] }}</div>
                    <p class="text-slate-300 text-sm font-semibold">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 3. Our Origins (Image & Text) -->
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            <div class="w-full lg:w-1/2 relative group">
                <!-- Sleek shadow offset -->
                <div class="absolute inset-0 bg-blue-600 rounded-3xl transform translate-x-4 translate-y-4 group-hover:translate-x-6 group-hover:translate-y-6 transition-transform duration-700"></div>
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1000&auto=format&fit=crop" alt="Team Collaboration" class="relative z-10 rounded-3xl shadow-2xl w-full h-[600px] object-cover transition-transform duration-700 group-hover:scale-[1.02] grayscale hover:grayscale-0">
            </div>

            <div class="cd-panel w-full lg:w-1/2">
                <h4 class="text-blue-600 font-bold uppercase tracking-wider mb-2 flex items-center gap-2">
                    <span class="w-6 h-0.5 bg-blue-600"></span> Our Origins
                </h4>
                <h2 class="reveal text-4xl md:text-5xl font-extrabold text-slate-900 mb-6 tracking-tight">Why We Started</h2>
                <p class="text-lg text-slate-600 leading-relaxed mb-6">
                    We started Cloud Dextra because good agents were spending their best hours on work that does not earn them money. 
                </p>
                <p class="text-lg text-slate-600 leading-relaxed mb-8">
                    Real estate agents lose hours every week to BoldTrail updates, transaction paperwork, listing input and slow lead follow-up. We give each client one dedicated, trained assistant who takes that work over, with an account manager checking quality and covering when needed.
                </p>
                <div class="flex gap-4 border-l-4 border-blue-600 pl-6 py-2 bg-slate-50 rounded-r-xl">
                    <p class="text-slate-800 font-medium italic">"You handle your clients. We handle everything behind them."</p>
                </div>
            </div>
        </div>
    </div>

    </div>

    <!-- 4. How We Work (Interactive Cards) -->
    <div class="cd-photo cd-wide max-w-7xl mx-auto px-6 py-24">
        @include('partials.section-bg', ['photo' => 'process'])
        <div class="bg-slate-50 rounded-3xl sm:rounded-[3rem] p-6 sm:p-12 md:p-20 shadow-inner border border-slate-200">
            <div class="text-center mb-16">
                <h2 class="reveal text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-4">How We Work</h2>
                <p class="text-slate-500 text-lg max-w-2xl mx-auto">The same four steps we follow with every new client.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Step 1 -->
                <div class="reveal bg-white p-10 rounded-3xl shadow-sm hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 border border-slate-100 hover:border-blue-300 relative overflow-hidden group cursor-default transform hover:-translate-y-2">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/50 rounded-bl-full -z-0 group-hover:scale-150 transition-transform duration-700"></div>
                    <h1 class="text-7xl font-black text-slate-50 absolute -top-2 -right-2 z-0 group-hover:text-blue-50 transition-colors">01</h1>
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6 relative z-10 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-4 relative z-10 group-hover:text-blue-700">1. Audit</h3>
                    <p class="text-slate-600 relative z-10 leading-relaxed">On your free strategy call, we look at your week and find the repetitive tasks costing you the most time.</p>
                </div>

                <!-- Step 2 -->
                <div class="reveal bg-white p-10 rounded-3xl shadow-sm hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 border border-slate-100 hover:border-blue-300 relative overflow-hidden group cursor-default transform hover:-translate-y-2">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/50 rounded-bl-full -z-0 group-hover:scale-150 transition-transform duration-700"></div>
                    <h1 class="text-7xl font-black text-slate-50 absolute -top-2 -right-2 z-0 group-hover:text-blue-50 transition-colors">02</h1>
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6 relative z-10 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-4 relative z-10 group-hover:text-blue-700">2. Build Plan &amp; Assign Team</h3>
                    <p class="text-slate-600 relative z-10 leading-relaxed">We send a written task plan within 48 hours, then assign your dedicated assistant and account manager, who work inside your own CRM and tools.</p>
                </div>

                <!-- Step 3 -->
                <div class="reveal bg-white p-10 rounded-3xl shadow-sm hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 border border-slate-100 hover:border-blue-300 relative overflow-hidden group cursor-default transform hover:-translate-y-2">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/50 rounded-bl-full -z-0 group-hover:scale-150 transition-transform duration-700"></div>
                    <h1 class="text-7xl font-black text-slate-50 absolute -top-2 -right-2 z-0 group-hover:text-blue-50 transition-colors">03</h1>
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6 relative z-10 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-4 relative z-10 group-hover:text-blue-700">3. Measure</h3>
                    <p class="text-slate-600 relative z-10 leading-relaxed">Every week you get a report on what was done and the time saved, and you can add marketing, website or video help whenever you are ready.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. Elite Operator Structure (Now with Photo Backgrounds) -->
    <div class="cd-photo cd-wide max-w-7xl mx-auto px-6 py-24">
        @include('partials.section-bg', ['photo' => 'team'])
        <div class="cd-panel max-w-3xl mx-auto text-center mb-16">
            <h4 class="text-blue-600 font-bold uppercase tracking-wider mb-2">Our Team</h4>
            <h2 class="reveal text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight">Who Works on Your Account</h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto mt-4">Your dedicated assistant is backed by specialists you can call on as your business grows.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Team 1: Developers -->
            <div class="group relative rounded-3xl hover:shadow-[0_0_30px_rgba(37,99,235,0.3)] hover:-translate-y-2 transition-all duration-500 flex flex-col h-full overflow-hidden border border-slate-700/50 shadow-lg min-h-[300px]">
                <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Developers">
                    <div class="absolute inset-0 bg-slate-900/80 group-hover:bg-slate-900/70 transition-colors duration-500 mix-blend-multiply"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/70 to-transparent opacity-90"></div>
                </div>
                <div class="relative z-10 flex flex-col h-full p-8">
                    <div class="h-2 w-12 bg-blue-500 rounded-full mb-6 group-hover:w-full transition-all duration-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]"></div>
                    <h4 class="text-xl font-bold text-white mb-2 group-hover:text-blue-300 transition-colors">Website Specialists</h4>
                    <p class="text-slate-300 text-sm leading-relaxed flex-grow group-hover:text-white transition-colors">Build and update your agent website, listing pages and lead capture forms, and keep your site fast and secure.</p>
                </div>
            </div>
            
            <!-- Team 2: Account Managers -->
            <div class="group relative rounded-3xl hover:shadow-[0_0_30px_rgba(37,99,235,0.3)] hover:-translate-y-2 transition-all duration-500 flex flex-col h-full overflow-hidden border border-slate-700/50 shadow-lg min-h-[300px]">
                <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1554415707-6e8cfc93fe23?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Account Managers">
                    <div class="absolute inset-0 bg-slate-900/80 group-hover:bg-slate-900/70 transition-colors duration-500 mix-blend-multiply"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/70 to-transparent opacity-90"></div>
                </div>
                <div class="relative z-10 flex flex-col h-full p-8">
                    <div class="h-2 w-12 bg-blue-500 rounded-full mb-6 group-hover:w-full transition-all duration-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]"></div>
                    <h4 class="text-xl font-bold text-white mb-2 group-hover:text-blue-300 transition-colors">Account Managers</h4>
                    <p class="text-slate-300 text-sm leading-relaxed flex-grow group-hover:text-white transition-colors">Your dedicated point of contact. They route priority emails, manage CRM pipelines, and handle your daily task list.</p>
                </div>
            </div>

            <!-- Team 3: Marketing Analysts -->
            <div class="group relative rounded-3xl hover:shadow-[0_0_30px_rgba(37,99,235,0.3)] hover:-translate-y-2 transition-all duration-500 flex flex-col h-full overflow-hidden border border-slate-700/50 shadow-lg min-h-[300px]">
                <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Marketing Analysts">
                    <div class="absolute inset-0 bg-slate-900/80 group-hover:bg-slate-900/70 transition-colors duration-500 mix-blend-multiply"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/70 to-transparent opacity-90"></div>
                </div>
                <div class="relative z-10 flex flex-col h-full p-8">
                    <div class="h-2 w-12 bg-blue-500 rounded-full mb-6 group-hover:w-full transition-all duration-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]"></div>
                    <h4 class="text-xl font-bold text-white mb-2 group-hover:text-blue-300 transition-colors">Marketing Specialists</h4>
                    <p class="text-slate-300 text-sm leading-relaxed flex-grow group-hover:text-white transition-colors">Run your social media, email newsletters, Google Business Profile and local SEO so buyers and sellers keep finding you.</p>
                </div>
            </div>

            <!-- Team 4: Certified Bookkeepers -->
            <div class="group relative rounded-3xl hover:shadow-[0_0_30px_rgba(37,99,235,0.3)] hover:-translate-y-2 transition-all duration-500 flex flex-col h-full overflow-hidden border border-slate-700/50 shadow-lg min-h-[300px]">
                <div class="absolute inset-0 z-0">
                    <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?q=80&w=600&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Bookkeepers">
                    <div class="absolute inset-0 bg-slate-900/80 group-hover:bg-slate-900/70 transition-colors duration-500 mix-blend-multiply"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/70 to-transparent opacity-90"></div>
                </div>
                <div class="relative z-10 flex flex-col h-full p-8">
                    <div class="h-2 w-12 bg-blue-500 rounded-full mb-6 group-hover:w-full transition-all duration-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]"></div>
                    <h4 class="text-xl font-bold text-white mb-2 group-hover:text-blue-300 transition-colors">Bookkeepers</h4>
                    <p class="text-slate-300 text-sm leading-relaxed flex-grow group-hover:text-white transition-colors">Keep your QuickBooks up to date with categorization, invoicing, monthly reconciliation and reports.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 5.5. Team and location -->
    <div class="cd-photo cd-wide max-w-7xl mx-auto px-6 py-24">
        @include('partials.section-bg', ['photo' => 'floor'])
        @if (config('site.founder.name'))
            <div class="reveal max-w-4xl mx-auto mb-16 rounded-3xl bg-slate-900 border border-slate-800 p-8 sm:p-12 flex flex-col md:flex-row gap-8 items-center">
                @if (config('site.founder.photo'))
                    <img src="{{ asset(config('site.founder.photo')) }}" alt="{{ config('site.founder.name') }}" class="w-40 h-40 rounded-full object-cover ring-4 ring-cyan-400/40 shrink-0">
                @endif
                <div>
                    <p class="text-sm font-bold text-cyan-400 uppercase tracking-widest mb-3">A note from our founder</p>
                    <blockquote class="text-lg text-slate-200 leading-relaxed mb-4">"{{ config('site.founder.note') }}"</blockquote>
                    <div class="font-bold text-white">{{ config('site.founder.name') }}</div>
                    <div class="text-sm text-slate-400">{{ config('site.founder.role') }}, {{ config('company.legal_name') }}</div>
                </div>
            </div>
        @endif
        @if (count(config('site.team')))
            <div class="cd-panel cd-fit text-center mb-12">
                <h2 class="reveal text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight">Meet the Team</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
                @foreach (config('site.team') as $member)
                    <div class="text-center">
                        <img src="{{ asset($member['photo']) }}" alt="{{ $member['name'] }}" class="w-full aspect-square object-cover rounded-3xl mb-4 shadow-lg">
                        <div class="font-bold text-slate-900 text-lg">{{ $member['name'] }}</div>
                        <div class="text-slate-500">{{ $member['role'] }}</div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-10">
                <h3 class="text-sm font-bold text-blue-600 uppercase tracking-wider mb-3">Our US company</h3>
                <p class="text-2xl font-extrabold text-slate-900 mb-3">{{ config('company.legal_name') }}</p>
                <p class="text-slate-600 leading-relaxed">Registered in New Mexico. {{ config('company.address.street') }}, {{ config('company.address.suite') }}, {{ config('company.address.city') }}, {{ config('company.address.state') }} {{ config('company.address.zip') }}. Contracts, billing and support are handled by our US company.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-10">
                <h3 class="text-sm font-bold text-blue-600 uppercase tracking-wider mb-3">Where your assistant works</h3>
                <p class="text-2xl font-extrabold text-slate-900 mb-3">Our office in Islamabad, Pakistan</p>
                <p class="text-slate-600 leading-relaxed">Our assistants work together from one office, not from scattered home desks, which lets us control quality and data security. Shifts are set to cover US business hours.</p>
                <a href="{{ route('inside') }}" class="inline-block mt-5 font-bold text-blue-600 hover:text-blue-800">See inside Cloud Dextra &rarr;</a>
            </div>
        </div>
    </div>

    <!-- 6. Technical Arsenal (Dark Mode Stack Showcase) -->
    <div class="cd-photo bg-slate-900 py-24 relative">
        @include('partials.section-bg', ['photo' => 'tools', 'tone' => 'dark'])
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <h2 class="cd-panel cd-fit reveal text-3xl font-bold text-white mb-12 tracking-tight">Tools Our Assistants Work In</h2>
            
            <div class="flex flex-wrap justify-center gap-4 md:gap-6 opacity-80">
                <span class="px-6 py-3 bg-slate-800 border border-slate-700 text-slate-300 rounded-full font-semibold hover:border-blue-400 hover:text-white transition-colors cursor-default">Google Workspace</span>
                <span class="px-6 py-3 bg-slate-800 border border-slate-700 text-slate-300 rounded-full font-semibold hover:border-blue-400 hover:text-white transition-colors cursor-default">WordPress</span>
                <span class="px-6 py-3 bg-slate-800 border border-slate-700 text-slate-300 rounded-full font-semibold hover:border-blue-400 hover:text-white transition-colors cursor-default">BoldTrail CRM</span>
                <span class="px-6 py-3 bg-slate-800 border border-slate-700 text-slate-300 rounded-full font-semibold hover:border-blue-400 hover:text-white transition-colors cursor-default">SkySlope</span>
                <span class="px-6 py-3 bg-slate-800 border border-slate-700 text-slate-300 rounded-full font-semibold hover:border-blue-400 hover:text-white transition-colors cursor-default">QuickBooks</span>
                <span class="px-6 py-3 bg-slate-800 border border-slate-700 text-slate-300 rounded-full font-semibold hover:border-blue-400 hover:text-white transition-colors cursor-default">HubSpot</span>
            </div>
        </div>
    </div>

</div>
@endsection