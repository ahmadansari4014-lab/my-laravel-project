{{-- Offer popup: shows once per visitor, 8 seconds after landing --}}
<div x-data="{ open: false }"
     x-init="if (localStorage.getItem('cdOfferSeen') !== '1') { setTimeout(() => { if (document.body.hasAttribute('data-quiz-open')) return; open = true; localStorage.setItem('cdOfferSeen', '1') }, 8000) }"
     x-show="open" x-transition.opacity style="display:none"
     class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" @keydown.escape.window="open = false" @click.self="open = false">
    <div class="relative w-full max-w-3xl rounded-3xl overflow-hidden bg-slate-900 border border-slate-700 shadow-2xl grid grid-cols-1 md:grid-cols-2" x-show="open" x-transition.scale.90>
        <button type="button" @click="open = false" class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-slate-900/80 text-white text-xl leading-none hover:bg-slate-700" aria-label="Close">&times;</button>
        <div class="relative h-48 md:h-auto">
            <img src="{{ asset('Images/samples/s2.jpg') }}" alt="Frame from a cinematic listing video we edited" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent md:bg-gradient-to-r"></div>
            <span class="absolute bottom-4 left-4 text-xs font-bold uppercase tracking-widest bg-cyan-400 text-slate-900 rounded-full px-3 py-1">Limited offer</span>
        </div>
        <div class="p-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-4 tracking-tight">Try Cloud Dextra <span class="text-cyan-300">Free for 1 Week</span></h2>
            <ul class="space-y-3 mb-6 text-slate-300">
                <li class="flex gap-2"><span class="text-cyan-400 font-bold">✓</span> A dedicated assistant in your CRM, inbox and calendar for 7 days</li>
                <li class="flex gap-2"><span class="text-cyan-400 font-bold">✓</span> A free cinematic listing video edited from your footage</li>
                <li class="flex gap-2"><span class="text-cyan-400 font-bold">✓</span> No contract. Keep going only if you love it.</li>
            </ul>
            <a href="{{ route('contact') }}?offer=free-trial" class="block w-full text-center px-6 py-3.5 rounded-full bg-cyan-400 text-slate-900 font-bold hover:bg-cyan-300 transition-colors">Start My Free Week</a>
            <button type="button" @click="open = false" class="block w-full text-center mt-3 text-sm text-slate-400 hover:text-white">Maybe later</button>
        </div>
    </div>
</div>
