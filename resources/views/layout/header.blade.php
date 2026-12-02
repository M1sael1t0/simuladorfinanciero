<header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 py-2.5 flex flex-wrap items-center justify-between gap-3">
    <!-- Logo y Título -->
    <div class="flex items-center gap-3">
      <button id="btnBrandHome" type="button" onclick="goToStage(0)" class="flex items-center gap-2.5 text-left group focus:outline-none">
        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-900 to-indigo-700 flex items-center justify-center text-white font-extrabold text-sm shadow-sm group-hover:scale-105 transition">
          IT
        </div>
        <div>
          <div class="flex items-center gap-2">
            <span class="font-bold text-slate-900 text-sm sm:text-base tracking-tight">Simulador Financiero InnovaTecNM</span>
            <span class="hidden sm:inline-block text-[11px] font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-800 border border-blue-200">MVP v2.0</span>
          </div>
          <p class="text-[11px] text-slate-500">Instituto Tecnológico CD. Altamirano</p>
        </div>
      </button>
    </div>

    <!-- Acciones Rápidas y Menú de Usuario -->
    <div class="flex items-center gap-2">
      <button id="btnResetTop" style="display: none;" type="button" onclick="openResetModal()" class="text-xs font-medium px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50/60 hover:bg-rose-100 text-rose-700 transition hidden sm:block">
        Reiniciar
      </button>

      <div class="relative group">
        <button class="flex items-center gap-2 text-xs font-medium px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 transition cursor-pointer">
          <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold">👤</span>
          <span class="font-bold text-slate-700" id="lblNombreUsuarioHead">{{ auth()->user()?->name ?? 'Usuario Invitado' }}</span>
          <span class="text-[10px] text-slate-400">▼</span>
        </button>
        
        <div class="absolute right-0 mt-1 w-48 bg-white border border-slate-200 rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50 overflow-hidden">
          <a href="mis_proyectos.php" class="block w-full text-left px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-700 transition border-b border-slate-100">
            📂 Mis Proyectos
          </a>
          <button onclick="abrirModalPerfil()" class="block w-full text-left px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-700 transition border-b border-slate-100">
            ⚙️ Mi Perfil y Cuenta
          </button>
          <a href="logout.php" class="block w-full text-left px-4 py-2.5 text-xs font-bold text-rose-600 hover:bg-rose-50 transition">
            🚪 Cerrar Sesión
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Barra del Mini-Mapa (Aparece al iniciar proyecto) -->
  <div id="miniMapBar" class="hidden border-t border-slate-100 bg-slate-50/90">
    <div class="max-w-7xl mx-auto px-4 py-2">
      <div class="flex items-center justify-between gap-1 overflow-x-auto pb-1" id="miniMapNodesContainer">
        <!-- Renderizado dinámico desde JS -->
      </div>
    </div>
  </div>
</header>