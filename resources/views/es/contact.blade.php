@extends('layouts.app')

@section('lang', 'es')
@section('title', 'Contacto: Reserve una Llamada Estratégica Gratis')
@section('meta_description', 'Cuéntenos sobre su negocio inmobiliario. Le respondemos en 1 día hábil con una llamada gratis y un plan por escrito.')

@section('content')
    @include('partials.page-hero', ['image' => 'Images/bg/contact.jpg', 'eyebrow' => 'Contacto', 'title' => 'Reserve una Llamada Estratégica Gratis', 'text' => 'Cuéntenos en qué se le va el tiempo. Le mostraremos qué delegar primero y cuántas horas necesita.'])
    <section class="cd-photo cd-wide max-w-3xl mx-auto px-6 py-16">
        @include('partials.section-bg', ['photo' => 'headset'])
        <div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-8 md:p-12">
            @if (session('success') || session('error'))
                <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 font-semibold">¡Gracias! Recibimos su mensaje y le responderemos en 1 día hábil.</div>
            @endif
            <form action="{{ route('contact.send') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="message" value="(Formulario en español)">
                <div><label class="block text-sm font-bold text-slate-700 mb-2">Nombre completo</label><input name="name" required class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none"></div>
                <div><label class="block text-sm font-bold text-slate-700 mb-2">Correo electrónico</label><input name="email" type="email" required class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none"></div>
                <div><label class="block text-sm font-bold text-slate-700 mb-2">Teléfono (opcional)</label><input name="phone" class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none"></div>
                <div><label class="block text-sm font-bold text-slate-700 mb-2">¿Qué le interesa?</label>
                    <select name="service" class="w-full px-5 py-4 rounded-xl border border-slate-200 focus:border-blue-500 outline-none">
                        @foreach (['free-trial' => 'Prueba gratis de 1 semana', 'free-video' => 'Video cinematográfico gratis', 'crm' => 'Gestión de CRM y seguimiento', 'social' => 'Redes sociales', 'seo' => 'SEO y perfil de Google', 'video' => 'Edición de video', 'listings' => 'Listados y transacciones', 'other' => 'Otro'] as $k => $label)
                            <option value="{{ $label }} (ES)" {{ request('offer') === $k ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full rounded-full bg-cyan-400 text-slate-900 font-bold px-6 py-4 hover:bg-cyan-300 transition-colors">Enviar Solicitud</button>
                <p class="text-xs text-slate-500">Al enviar acepta nuestra <a href="{{ route('privacy') }}" class="underline">Política de Privacidad</a>.</p>
            </form>
            <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                <a href="tel:{{ config('company.phone.tel') }}" class="rounded-2xl bg-slate-50 p-4 font-bold text-slate-900 hover:bg-slate-100">☎ {{ config('company.phone.display') }}</a>
                <a href="{{ config('company.whatsapp.link') }}" target="_blank" rel="noopener" class="rounded-2xl bg-slate-50 p-4 font-bold text-slate-900 hover:bg-slate-100">WhatsApp</a>
                <a href="mailto:info@clouddextra.com" class="rounded-2xl bg-slate-50 p-4 font-bold text-slate-900 hover:bg-slate-100">✉ info@clouddextra.com</a>
            </div>
        </div>
    </section>
@endsection
