{{-- Time and cost calculator. All figures are estimates. --}}
<section class="{{ isset($photo) ? 'cd-photo ' : '' }}bg-slate-950 py-24">
    @isset($photo)@include('partials.home.section-bg', ['tone' => 'dark'])@endisset
    <div class="max-w-5xl mx-auto px-6" x-data="{ hours: 15, rate: 100, wage: 20 }">
        <div class="reveal text-center max-w-3xl mx-auto mb-10">
            <p class="text-sm font-bold text-cyan-400 uppercase tracking-widest mb-3">Savings calculator</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-4">What Is Your Admin Time Really Costing You?</h2>
            <p class="text-slate-300">Move the sliders to see an estimate.</p>
        </div>
        <div class="reveal grid grid-cols-1 lg:grid-cols-2 gap-8 rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-10">
            <div class="space-y-8">
                <label class="block">
                    <span class="flex justify-between text-white font-bold mb-3">Hours of admin you do each week <span class="text-cyan-300" x-text="hours + ' hrs'">15 hrs</span></span>
                    <input type="range" min="2" max="40" step="1" x-model.number="hours" class="w-full accent-cyan-400">
                </label>
                <label class="block">
                    <span class="flex justify-between text-white font-bold mb-3">What one hour of your time is worth <span class="text-cyan-300" x-text="'$' + rate">$100</span></span>
                    <input type="range" min="25" max="500" step="25" x-model.number="rate" class="w-full accent-cyan-400">
                </label>
                <label class="block">
                    <span class="flex justify-between text-white font-bold mb-3">Hourly wage of a local assistant <span class="text-cyan-300" x-text="'$' + wage">$20</span></span>
                    <input type="range" min="15" max="40" step="1" x-model.number="wage" class="w-full accent-cyan-400">
                </label>
            </div>
            <div class="space-y-4">
                <div class="rounded-2xl bg-slate-800 p-6">
                    <div class="text-sm text-slate-400">Time you get back each month</div>
                    <div class="text-3xl font-extrabold text-white" x-text="Math.round(hours * 4.33) + ' hours'">65 hours</div>
                </div>
                <div class="rounded-2xl bg-slate-800 p-6">
                    <div class="text-sm text-slate-400">Value of that time to your business</div>
                    <div class="text-3xl font-extrabold text-cyan-300" x-text="'$' + Math.round(hours * 4.33 * rate).toLocaleString() + ' / month'">$6,495 / month</div>
                </div>
                <div class="rounded-2xl bg-slate-800 p-6">
                    <div class="text-sm text-slate-400">Estimated cost of a local hire for the same hours</div>
                    <div class="text-3xl font-extrabold text-white" x-text="'$' + Math.round(hours * 4.33 * wage * 1.3).toLocaleString() + ' / month'">$1,689 / month</div>
                    <div class="text-xs text-slate-500 mt-1">Wage plus about 30% for payroll taxes, benefits and equipment.</div>
                </div>
                <a href="{{ route('contact') }}?offer=free-trial" class="block text-center rounded-full bg-cyan-400 text-slate-900 font-bold px-6 py-3.5 hover:bg-cyan-300 transition-colors">Compare With Your Free Quote</a>
                <p class="text-xs text-slate-500">These are rough estimates for planning only, not a quote. Real costs vary by location and role.</p>
            </div>
        </div>
    </div>
</section>
