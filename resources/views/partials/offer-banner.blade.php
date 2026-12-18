{{-- Site-wide offer bar: 1-week free trial + free cinematic video --}}
<div x-data="{ show: localStorage.getItem('cdBannerClosed') !== '1' }" x-show="show" class="relative z-50 bg-gradient-to-r from-blue-700 via-blue-600 to-cyan-500 text-white">
    <div class="max-w-7xl mx-auto px-10 py-2.5 text-center text-sm font-semibold">
        🎁 New clients get a <strong>1-week free trial</strong> and a <strong>free cinematic listing video</strong>.
        <a href="{{ route('contact') }}?offer=free-trial" class="underline underline-offset-4 font-bold hover:text-slate-900 ml-1">Claim your offer &rarr;</a>
    </div>
    <button type="button" @click="show = false; localStorage.setItem('cdBannerClosed', '1')" class="absolute right-3 top-1/2 -translate-y-1/2 text-white/80 hover:text-white text-lg leading-none" aria-label="Close offer bar">&times;</button>
</div>
