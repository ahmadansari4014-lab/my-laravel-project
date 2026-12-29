{{-- What happens after you contact us --}}
<div class="cd-contact-steps max-w-6xl mx-auto px-6 -mt-12 mb-20 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ([
            ['You send the form', 'Tell us your business and the tasks you want off your plate. It takes 2 minutes.'],
            ['We reply in 1 business day', 'Your account manager sets up a free 30-minute strategy call at a time that suits you.'],
            ['You get a written plan', 'Within 48 hours of the call: the tasks we take over, how, and the hours you need.'],
        ] as [$title, $text])
            <div class="reveal rounded-3xl bg-white border border-slate-200 shadow-xl p-8" style="--reveal-delay:{{ $loop->index * 90 }}ms">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 text-white font-bold flex items-center justify-center mb-4">{{ $loop->iteration }}</div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $title }}</h3>
                <p class="text-slate-600 leading-relaxed">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</div>
