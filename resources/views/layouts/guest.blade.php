<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($titulo) ? trim($titulo).' — ' : '' }}Simulador Financiero InnovaTecNM</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    {{-- Mismo estilo que la portada del simulador (simulador.blade.php). Mientras `npm run build`
         siga roto, usa solo clases que ya existan en public/build/assets/*.css. --}}
    <body class="bg-gradient-to-br from-indigo-950 via-blue-950 to-slate-900 text-slate-800 antialiased min-h-screen">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-8">

            <!-- IDENTIDAD INSTITUCIONAL (LLEVA AL SIMULADOR) -->
            <a href="{{ route('simulador.index') }}" class="flex items-center gap-3 group" style="user-select: none;" title="Ir al simulador">
                <div class="flex items-center gap-2 bg-white/95 px-2.5 py-1.5 rounded-xl shadow-md border border-indigo-400 group-hover:scale-105 transition">
                    <img
                        src="{{ asset('img/logo_tecnm.png') }}"
                        alt="Logo TecNM"
                        class="h-9 w-auto" style="object-fit: contain;"
                        onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/d/d4/Logo-TecNM-2017.png';"
                    />
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-base sm:text-lg font-extrabold tracking-tight text-white">Simulador Financiero InnovaTecNM</span>
                        <span class="hidden sm:inline-block px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider bg-indigo-800/80 text-emerald-300 rounded-md border border-indigo-600/50">TecNM</span>
                    </div>
                    <p class="text-[11px] text-indigo-200 font-medium">Instituto Tecnológico de Ciudad Altamirano</p>
                </div>
            </a>

            <!-- TARJETA DEL FORMULARIO -->
            <main class="w-full bg-white rounded-3xl shadow-2xl border border-indigo-800/50 p-6 sm:p-8 mt-8" style="max-width: 28rem;">
                {{ $slot }}
            </main>

            <a href="{{ route('simulador.index') }}" class="mt-6 text-xs font-bold text-indigo-200 hover:text-white transition">
                ← Volver al simulador
            </a>
        </div>

        <script>
            /** Muestra u oculta el contenido de un campo de contraseña. */
            function alternarPassword(id, boton) {
                const campo = document.getElementById(id);
                if (!campo) return;
                const mostrar = campo.type === 'password';
                campo.type = mostrar ? 'text' : 'password';
                boton.textContent = mostrar ? 'Ocultar' : 'Mostrar';
                boton.setAttribute('aria-pressed', mostrar ? 'true' : 'false');
            }
        </script>
    </body>
</html>
