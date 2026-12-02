<x-guest-layout>
    <x-slot name="titulo">Iniciar sesión</x-slot>

    <div>
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
            Acceso
        </span>
        <h1 class="mt-3 text-xl font-extrabold text-slate-900 tracking-tight">Iniciar sesión</h1>
        <p class="mt-1 text-xs text-slate-600 leading-relaxed">Entra para guardar tus evaluaciones financieras y consultarlas en "Mis Proyectos".</p>
    </div>

    <!-- Estado de la sesión (p. ej. "se envió el enlace para restablecer la contraseña") -->
    @if (session('status'))
        <div class="mt-5 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800" role="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf

        <!-- Correo electrónico -->
        <div>
            <label for="email" class="block text-xs font-bold text-slate-700">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="tu.correo@ejemplo.com"
                   class="mt-1 w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-300' : 'border-slate-300' }} text-sm" />
            @foreach ($errors->get('email') as $mensaje)
                <p class="mt-1.5 text-xs font-semibold text-rose-600" role="alert">{{ $mensaje }}</p>
            @endforeach
        </div>

        <!-- Contraseña -->
        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-xs font-bold text-slate-700">Contraseña</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-indigo-600">¿Olvidaste tu contraseña?</a>
                @endif
            </div>
            <div class="mt-1 flex items-center gap-2">
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-300' : 'border-slate-300' }} text-sm" />
                <button type="button" onclick="alternarPassword('password', this)" aria-pressed="false" aria-controls="password"
                        class="shrink-0 px-3 py-2.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 cursor-pointer">Mostrar</button>
            </div>
            @foreach ($errors->get('password') as $mensaje)
                <p class="mt-1.5 text-xs font-semibold text-rose-600" role="alert">{{ $mensaje }}</p>
            @endforeach
        </div>

        <!-- Recordarme -->
        <label for="remember_me" class="flex items-center gap-2 cursor-pointer" style="user-select: none;">
            <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600" />
            <span class="text-xs font-semibold text-slate-600">Mantener la sesión iniciada</span>
        </label>

        <button type="submit" class="w-full px-6 py-3 rounded-2xl font-extrabold text-sm bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg transition cursor-pointer">
            Entrar al simulador →
        </button>
    </form>

    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <p class="text-xs text-slate-600">¿Aún no tienes cuenta?</p>
        <a href="{{ route('register') }}" style="display: inline-block;" class="mt-2 px-4 py-2 rounded-xl text-xs font-extrabold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition">
            Crear una cuenta
        </a>
    </div>
</x-guest-layout>
