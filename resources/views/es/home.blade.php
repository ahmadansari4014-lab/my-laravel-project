@extends('layouts.app')

@section('lang', 'es')
@section('title', 'Asistentes Virtuales para Agentes Inmobiliarios en EE. UU.')
@section('meta_description', 'Asistentes virtuales para agentes inmobiliarios: CRM, seguimiento de leads, redes sociales, SEO, listados y edición de video. Prueba gratis de 1 semana.')

@section('content')
    @php($services = [
        ['Gestión de CRM', 'Contactos limpios, cada lead en la etapa correcta y seguimiento diario en BoldTrail, kvCORE, Follow Up Boss o cualquier otro CRM.'],
        ['Seguimiento de leads', 'Respuesta rápida a cada lead nuevo, llamadas, mensajes y citas agendadas en su calendario.'],
        ['Redes sociales', 'Kit de marca, calendario de contenido de 30 días, diseños y publicaciones programadas.'],
        ['Edición de video', 'Videos cinematográficos de propiedades, Reels y tours listos para publicar.'],
        ['SEO y Google', 'Su sitio web y su perfil de Google optimizados para que compradores y vendedores locales lo encuentren.'],
        ['Listados y transacciones', 'Carga en el MLS, citas de visita, seguimiento de plazos desde el contrato hasta el cierre.'],
    ])

    <section class="relative bg-slate-950 overflow-hidden">
        <img src="{{ asset('Images/bg/home.jpg') }}?v=3" alt="" class="absolute inset-0 w-full h-full object-cover opacity-50">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950/80 via-slate-900/70 to-slate-950"></div>
        @include('partials.hero-glow', ['chips' => [['✓', 'Prueba gratis de 1 semana'], ['🎬', 'Video gratis'], ['☎', 'Equipo dedicado'], ['⏱', 'Su horario de EE. UU.']]])
        <div class="relative z-10 max-w-4xl mx-auto px-6 py-24 md:py-32 text-center">
            <span class="reveal text-cyan-300 font-bold tracking-widest uppercase text-xs sm:text-sm mb-6 inline-block border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 rounded-full">Asistentes virtuales para agentes inmobiliarios</span>
            <h1 class="reveal text-4xl sm:text-5xl md:text-6xl font-extrabold text-white mb-6 tracking-tight">Asistentes Virtuales que <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Responden Cada Lead Rápido</span></h1>
            <p class="reveal text-lg sm:text-xl text-slate-300 leading-relaxed mb-10" style="--reveal-delay:120ms">Un asistente dedicado y capacitado para su CRM, seguimiento de leads, redes sociales, listados y trabajo administrativo. Mes a mes, sin contratos largos.</p>
            <div class="reveal flex flex-col sm:flex-row gap-4 justify-center" style="--reveal-delay:200ms">
                <a href="{{ route('es.contact') }}?offer=free-trial" class="px-7 py-3.5 rounded-full bg-cyan-400 text-slate-900 font-bold hover:bg-cyan-300 transition-colors">Empiece su Prueba Gratis de 1 Semana</a>
                <a href="#servicios" class="px-7 py-3.5 rounded-full border border-slate-600 text-white font-bold hover:border-cyan-400 transition-colors">Ver Servicios</a>
            </div>
        </div>
    </section>

    <section class="bg-gradient-to-r from-blue-700 to-cyan-500 py-10">
        <div class="max-w-5xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-6 text-center text-white font-bold">
            <div>🎁 Prueba gratis de 1 semana</div><div>🎬 Un video cinematográfico gratis</div><div>📅 Mes a mes, cancele con 14 días de aviso</div>
        </div>
    </section>

    <section id="servicios" class="cd-photo bg-white py-24 scroll-mt-24">
        @include('partials.section-bg', ['photo' => 'services'])
        <div class="max-w-6xl mx-auto px-6">
            <div class="cd-panel reveal text-center max-w-3xl mx-auto mb-12">
                <p class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-3">Servicios</p>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Lo que Hacemos por Usted</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($services as [$t, $d])
                    <div class="reveal rounded-3xl bg-slate-900 p-8 border border-slate-800" style="--reveal-delay:{{ $loop->index * 80 }}ms">
                        <h3 class="text-xl font-bold text-white mb-3">{{ $t }}</h3>
                        <p class="text-slate-300 leading-relaxed">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cd-photo bg-slate-50 py-24 border-t border-slate-100">
        @include('partials.section-bg', ['photo' => 'growth'])
        <div class="max-w-6xl mx-auto px-6">
            <div class="cd-panel reveal text-center max-w-3xl mx-auto mb-12">
                <p class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-3">Cómo hacemos crecer a nuestros clientes</p>
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Un Sistema Conectado</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([['Comenzar', 'Kit de marca y un plan de contenido de 30 días antes del onboarding.'], ['Ser encontrado', 'SEO local y un perfil de Google activo con publicaciones y reseñas.'], ['Atraer', 'Redes sociales constantes y videos que detienen el scroll.'], ['Convertir y cerrar', 'Seguimiento diario en su CRM, citas agendadas, listados y cierres gestionados.']] as [$t, $d])
                    <div class="reveal rounded-3xl bg-white border border-slate-200 p-8" style="--reveal-delay:{{ $loop->index * 80 }}ms">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 text-white font-bold flex items-center justify-center mb-4">{{ $loop->iteration }}</div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $t }}</h3>
                        <p class="text-slate-600">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cd-photo bg-white py-24 border-t border-slate-100">
        @include('partials.section-bg', ['photo' => 'meetings'])
        <div class="max-w-6xl mx-auto px-6">
            <div class="cd-panel reveal text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Cómo Trabajamos con Usted</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ([['Llamada estratégica gratis', 'Hablamos de su negocio, sus herramientas y en qué se le va el tiempo.'], ['Plan por escrito en 48 horas', 'Las tareas que tomamos, cómo se harán y las horas necesarias.'], ['Inicio en 3 a 5 días', 'Acceso seguro, listas de verificación aprobadas por usted, y reportes cada semana.']] as [$t, $d])
                    <div class="reveal rounded-3xl bg-slate-50 border border-slate-200 p-8">
                        <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $t }}</h3>
                        <p class="text-slate-600">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
            <p class="cd-panel mt-10 text-center text-slate-600">{{ config('company.legal_name') }} es una empresa registrada en Nuevo México, EE. UU. Nuestro equipo trabaja desde nuestra oficina en Islamabad durante su horario de EE. UU.</p>
        </div>
    </section>

    <section class="cd-photo bg-slate-900">
        @include('partials.section-bg', ['photo' => 'start', 'tone' => 'dark'])
        <div class="max-w-4xl mx-auto px-6 py-20">
        <div class="cd-panel text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-4 tracking-tight">¿Listo para Recuperar su Tiempo?</h2>
            <p class="text-slate-300 text-lg mb-8">Pruebe un asistente dedicado gratis por 1 semana, más un video cinematográfico de una propiedad, sin costo.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('es.contact') }}?offer=free-trial" class="w-full sm:w-auto px-8 py-4 rounded-full bg-cyan-400 text-slate-900 font-bold hover:bg-cyan-300">Empiece su Prueba Gratis</a>
                <a href="{{ config('company.whatsapp.link') }}" target="_blank" rel="noopener" class="w-full sm:w-auto px-8 py-4 rounded-full border border-slate-600 text-white font-bold hover:border-cyan-400">Escríbanos por WhatsApp</a>
            </div>
        </div>
        </div>
    </section>
@endsection
