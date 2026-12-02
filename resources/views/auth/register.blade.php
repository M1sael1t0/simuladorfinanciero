<x-guest-layout>
    <x-slot name="titulo">Crear cuenta</x-slot>

    <div>
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
            Registro
        </span>
        <h1 class="mt-3 text-xl font-extrabold text-slate-900 tracking-tight">Crear cuenta</h1>
        <p class="mt-1 text-xs text-slate-600 leading-relaxed">Regístrate para guardar las evaluaciones de tus proyectos de innovación y retomarlas cuando quieras.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <!-- Nombre -->
        <div>
            <label for="name" class="block text-xs font-bold text-slate-700">Nombre completo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" maxlength="255" placeholder="Nombre y apellidos"
                   class="mt-1 w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-300' : 'border-slate-300' }} text-sm" />
            @foreach ($errors->get('name') as $mensaje)
                <p class="mt-1.5 text-xs font-semibold text-rose-600" role="alert">{{ $mensaje }}</p>
            @endforeach
        </div>

        <!-- Correo electrónico -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" maxlength="255" placeholder="tu.correo@ejemplo.com"
                   class="mt-1 w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-300' : 'border-slate-300' }} text-sm" />
            @foreach ($errors->get('email') as $mensaje)
                <p class="mt-1.5 text-xs font-semibold text-rose-600" role="alert">{{ $mensaje }}</p>
            @endforeach
        </div>

        <!-- Contraseña -->
        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
            <div>
                <label for="password" class="block text-xs font-bold text-slate-700">Contraseña</label>
                <div class="mt-1 flex items-center gap-2">
                    <input id="password" type="password" name="password" required autocomplete="new-password" minlength="8"
                           class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-300' : 'border-slate-300' }} text-sm" />
                    <button type="button" onclick="alternarPassword('password', this)" aria-pressed="false" aria-controls="password"
                            class="shrink-0 px-3 py-2.5 rounded-xl text-xs font-bold bg-white border border-slate-200 text-slate-700 cursor-pointer">Mostrar</button>
                </div>
                <p class="text-[11px] text-slate-500 mt-1">Mínimo 8 caracteres.</p>
                @foreach ($errors->get('password') as $mensaje)
                <p class="mt-1.5 text-xs font-semibold text-rose-600" role="alert">{{ $mensaje }}</p>
            @endforeach
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-700">Confirmar contraseña</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="mt-1 w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('password_confirmation') ? 'border-rose-300' : 'border-slate-300' }} text-sm" />
                @foreach ($errors->get('password_confirmation') as $mensaje)
                <p class="mt-1.5 text-xs font-semibold text-rose-600" role="alert">{{ $mensaje }}</p>
            @endforeach
            </div>
        </div>

        <button type="submit" class="w-full px-6 py-3 rounded-2xl font-extrabold text-sm bg-emerald-500 hover:bg-emerald-400 text-slate-950 shadow-lg shadow-emerald-500/20 transition cursor-pointer">
            Crear cuenta y comenzar →
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <p class="text-xs text-slate-600">¿Ya tienes cuenta?</p>
        <a href="{{ route('login') }}" style="display: inline-block;" class="mt-2 px-4 py-2 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition">
            Iniciar sesión
        </a>
    </div>
</x-guest-layout>
