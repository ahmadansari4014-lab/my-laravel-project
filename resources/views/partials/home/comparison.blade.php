{{-- Cloud Dextra vs hiring locally vs freelancer --}}
<div class="cd-photo bg-slate-50 py-24 border-t border-slate-100">
    @include('partials.section-bg', ['photo' => 'compare'])
    <div class="max-w-5xl mx-auto px-6">
        <div class="cd-panel reveal text-center max-w-3xl mx-auto mb-12">
            <p class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-3">Compare your options</p>
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Cloud Dextra vs. Hiring Locally vs. a Freelancer</h2>
        </div>
        @php($rows = [
            ['Ready to start', '3 to 5 business days', 'Weeks of hiring', 'Varies'],
            ['Contract', 'Month-to-month, 14 days\' notice', 'Employment contract', 'Per project'],
            ['Same person every day', 'Yes', 'Yes', 'Not guaranteed'],
            ['Backup when they are away', 'Account manager covers', 'You find cover', 'No'],
            ['Quality checks and weekly report', 'Included', 'You manage it', 'Rarely'],
            ['Payroll, taxes and equipment', 'Handled by us', 'Your cost', 'Your risk'],
            ['Trained on real estate tools', 'BoldTrail, SkySlope, MLS', 'Depends on the hire', 'Depends'],
        ])
        <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full min-w-[640px] text-left">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="p-5 text-sm font-bold text-slate-500"></th>
                        <th class="p-5 text-sm font-extrabold text-white bg-slate-900">Cloud Dextra</th>
                        <th class="p-5 text-sm font-bold text-slate-700">Local hire</th>
                        <th class="p-5 text-sm font-bold text-slate-700">Freelancer</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as [$label, $us, $local, $free])
                        <tr class="border-b border-slate-100 last:border-0">
                            <td class="p-5 font-bold text-slate-900">{{ $label }}</td>
                            <td class="p-5 font-bold text-blue-700 bg-blue-50">{{ $us }}</td>
                            <td class="p-5 text-slate-600">{{ $local }}</td>
                            <td class="p-5 text-slate-600">{{ $free }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
