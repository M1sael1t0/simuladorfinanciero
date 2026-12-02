<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Simulador Financiero InnovaTecNM — Arquitectura MVC</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex flex-col">

<!-- BANNER DE NOTIFICACIÓN FLOTANTE (AL CENTRO ARRIBA) -->
  <div id="toastBanner" class="hidden" style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 92%; max-width: 520px; background-color: #1e1b4b; color: #ffffff; padding: 14px 20px; border-radius: 16px; border: 2px solid #4f46e5; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.4);">
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px;">
      <span style="width: 10px; height: 10px; border-radius: 9999px; background-color: #fbbf24; flex-shrink: 0;"></span>
      <p id="toastMessage" style="color: #ffffff !important; font-size: 13px; font-weight: 700; text-align: center; margin: 0; flex: 1; line-height: 1.4;"></p>
      <button type="button" onclick="hideToast()" style="color: #a5b4fc; background: transparent; border: none; font-size: 16px; font-weight: 800; cursor: pointer; padding: 0 4px;">✕</button>
    </div>
  </div>

  <!-- BARRA SUPERIOR INSTITUCIONAL (NUEVO GRADIENTE ÍNDIGO/COBALTO) -->
  <header class="bg-gradient-to-r from-indigo-950 via-blue-900 to-slate-900 text-white shadow-lg sticky top-0 z-40 border-b border-indigo-800/60">
<div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <!-- CLIC EN EL LOGO O TÍTULO REGRESA A LA PORTADA (ETAPA 0) -->
      <div onclick="irAlInicio()" class="flex items-center gap-3.5 cursor-pointer group select-none" title="Volver a la portada de inicio">
        <div class="flex items-center gap-2 bg-white/95 px-2.5 py-1.5 rounded-xl shadow-md border border-indigo-400/30 group-hover:scale-105 transition">
          <img 
            src="{{ asset('img/logo_tecnm.png') }}" 
            alt="Logo Institucional" 
            class="h-9 w-auto object-contain"
            onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/d/d4/Logo-TecNM-2017.png';"
          />
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight group-hover:text-emerald-300 transition">Simulador Financiero InnovaTecNM</h1>
            <span class="hidden sm:inline-block px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider bg-indigo-800/80 text-emerald-300 rounded-md border border-indigo-600/50">TecNM</span>
          </div>
          <p class="text-[11px] text-indigo-200/90 font-medium">Instituto Tecnológico de Ciudad Altamirano • Inicio</p>
        </div>
      </div>

      <!-- BOTONES DE NAVEGACIÓN Y SESIÓN -->
      <div class="flex items-center gap-2.5">
        <button type="button" onclick="irAlInicio()" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-800/70 hover:bg-indigo-700 text-indigo-100 border border-indigo-600/50 transition cursor-pointer">
          🏠 Inicio
        </button>

        @auth
          <button type="button" onclick="openProyectosModal()" class="px-3.5 py-1.5 rounded-xl text-xs font-extrabold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition cursor-pointer flex items-center gap-1.5">
            📂 Mis Proyectos (<span id="lblProyectosCount">{{ isset($proyectos) ? $proyectos->count() : 0 }}</span>)
          </button>
        @endauth

        <button id="btnResetTop" onclick="openResetModal()" style="display:none;" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-500/20 hover:bg-rose-500/30 text-rose-200 border border-rose-400/30 transition cursor-pointer">
          Reiniciar Captura
        </button>

        @auth
          <button type="button" onclick="abrirModalPerfil()" title="Editar mi perfil" class="flex items-center gap-2 bg-indigo-900/60 hover:bg-indigo-700 px-3 py-1.5 rounded-xl border border-indigo-700/60 transition cursor-pointer">
            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
            <span id="lblNombreUsuarioHead" class="hidden sm:inline text-xs font-bold text-indigo-100">{{ Auth::user()->name }}</span>
            <span class="text-[10px] text-indigo-200">⚙</span>
          </button>
          <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-600 transition cursor-pointer">
              Salir
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition">Iniciar Sesión</a>
          <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition">Crear Cuenta</a>
        @endauth
      </div>
    </div>

    <!-- MINIMAPA DE PROGRESO (8 ETAPAS) -->
    <div id="miniMapBar" class="hidden bg-slate-900/95 border-t border-indigo-900/80 backdrop-blur-xs">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2 overflow-x-auto">
        <div id="miniMapNodesContainer" class="flex items-center gap-1.5 min-w-max"></div>
      </div>
    </div>
  </header>

  <!-- CONTENIDO PRINCIPAL -->
  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6">

    <!-- ETAPA 0: PORTADA HERO -->
    <section id="stage0" class="py-8">
      <div class="bg-gradient-to-br from-indigo-950 via-blue-950 to-slate-900 rounded-3xl p-8 sm:p-12 text-white shadow-2xl border border-indigo-800/50 relative overflow-hidden">
        <div class="max-w-3xl relative z-10">
          <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 mb-4">
            Evaluación Financiera
          </span>
          <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
            Modelado de Viabilidad Financiera para Proyectos de Innovación
          </h2>
          <p class="mt-4 text-sm sm:text-base text-indigo-100/90 leading-relaxed">
            Estructura paso a paso la identidad de tu proyecto, tasas de descuento (TMAR y CCPP), requerimientos de inversión inicial, estructura de costos y proyecciones de flujo de efectivo con dictamen automático de VPN y TIR.
          </p>
          <div class="mt-8 flex flex-wrap gap-4">
            <button type="button" onclick="startProjectWizard(false)" class="px-6 py-3.5 rounded-2xl font-extrabold text-sm bg-emerald-500 hover:bg-emerald-400 text-slate-950 shadow-lg shadow-emerald-500/20 transition cursor-pointer">
              Comenzar Nueva Evaluación →
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- WORKSPACE DEL WIZARD (ETAPAS 1 A 8 + SIDEBAR EN VIVO) -->
    <div id="wizardWorkspace" class="hidden grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

      <!-- COLUMNA IZQUIERDA (8 COLUMNAS): FORMULARIOS Y TABLAS -->
      <div class="lg:col-span-8 space-y-6">

        <!-- ETAPA 1: IDENTIDAD (CU-01) -->
        <section id="stage1" class="hidden bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 sm:p-8 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600">Etapa 1 de 8 • Identidad del Proyecto</span>
              <h3 class="text-xl font-extrabold text-slate-900 mt-0.5">Datos Generales y Equipo Emprendedor</h3>
            </div>
            <div class="flex items-center gap-1.5">
              <button type="button" id="pillSub1_1" onclick="setSubStep1(1)">1.1 Empresa</button>
              <button type="button" id="pillSub1_2" onclick="setSubStep1(2)">1.2 Equipo</button>
              <button type="button" id="pillSub1_3" onclick="setSubStep1(3)">1.3 Integrantes</button>
            </div>
          </div>

          <!-- Sub-vista 1.1 -->
          <div id="subView1_1" class="mt-6 space-y-4">
            <label class="block text-sm font-bold text-slate-800">Nombre Comercial de la Empresa o Proyecto</label>
            <p class="text-xs text-slate-500">Ingresa la denominación con la que se identificará tu proyecto en los reportes financieros.</p>
            <input id="inpNombreEmpresa" type="text" placeholder="Ej. AgroSensores Inteligentes del Sur" oninput="syncStateFromInputs()" onkeydown="handleSubStep1Key(event, 1)" class="w-full px-4 py-3 rounded-2xl border-2 border-emerald-400/80 bg-emerald-50/20 text-sm font-semibold focus:outline-none focus:border-indigo-600 transition" />
            <div class="pt-3 flex justify-end">
              <button type="button" onclick="advanceSubStep1(1)" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition">
                Continuar a Equipo →
              </button>
            </div>
          </div>

          <!-- Sub-vista 1.2 -->
          <div id="subView1_2" class="hidden mt-6 space-y-4">
            <label class="block text-sm font-bold text-slate-800">Nombre o Alias del Equipo Representante</label>
            <p class="text-xs text-slate-500">Define cómo se identifica el grupo multidisciplinario ante el comité evaluador.</p>
            <input id="inpNombreEquipo" type="text" placeholder="Ej. BioTech Guerreros" oninput="syncStateFromInputs()" onkeydown="handleSubStep1Key(event, 2)" class="w-full px-4 py-3 rounded-2xl border-2 border-emerald-400/80 bg-emerald-50/20 text-sm font-semibold focus:outline-none focus:border-indigo-600 transition" />
            <div class="pt-3 flex justify-between">
              <button type="button" onclick="setSubStep1(1)" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">← Anterior</button>
              <button type="button" onclick="advanceSubStep1(2)" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm transition">Continuar a Integrantes →</button>
            </div>
          </div>

          <!-- Sub-vista 1.3 -->
          <div id="subView1_3" class="hidden mt-6 space-y-4">
            <label class="block text-sm font-bold text-slate-800">Integrantes del Equipo y Perfiles</label>
            <p class="text-xs text-slate-500">Registra los nombres completos de los participantes separados por coma.</p>
            <textarea id="inpIntegrantes" rows="3" placeholder="Ej. Misac Hernández (Sistemas) ..." oninput="syncStateFromInputs()" class="w-full px-4 py-3 rounded-2xl border-2 border-emerald-400/80 bg-emerald-50/20 text-sm font-semibold focus:outline-none focus:border-indigo-600 transition"></textarea>
            <div class="pt-3 flex justify-between">
              <button type="button" onclick="setSubStep1(2)" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">← Anterior</button>
              <button type="button" onclick="advanceSubStep1(3)" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition">Avanzar a Etapa 2 →</button>
            </div>
          </div>
        </section>

        <!-- ETAPA 2: PERFIL ESTRATÉGICO (CU-02) -->
        <section id="stage2" class="hidden bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 sm:p-8 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600">Etapa 2 de 8 • Clasificación Técnica</span>
              <h3 class="text-xl font-extrabold text-slate-900 mt-0.5">Perfil Estratégico del Proyecto</h3>
            </div>
            <span id="badgeEstadoPerfil" class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">INCOMPLETO</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">1. Categoría Estratégica</label>
              <select id="selCategoria" onchange="syncStateFromInputs()" class="w-full px-3 py-2.5 rounded-xl border border-indigo-300 bg-indigo-50/30 text-xs font-semibold"></select>
              <p id="hintCategoria" class="text-[11px] text-slate-500 mt-1"></p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">2. Giro o Actividad Económica</label>
              <select id="selGiro" onchange="syncStateFromInputs()" class="w-full px-3 py-2.5 rounded-xl border border-indigo-300 bg-indigo-50/30 text-xs font-semibold"></select>
              <p id="hintGiro" class="text-[11px] text-slate-500 mt-1"></p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">3. Segmento de Mercado Objetivo</label>
              <select id="selMercado" onchange="syncStateFromInputs()" class="w-full px-3 py-2.5 rounded-xl border border-indigo-300 bg-indigo-50/30 text-xs font-semibold"></select>
              <p id="hintMercado" class="text-[11px] text-slate-500 mt-1"></p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">4. Modelo de Generación de Ingresos</label>
              <select id="selModeloIngresos" onchange="syncStateFromInputs()" class="w-full px-3 py-2.5 rounded-xl border border-indigo-300 bg-indigo-50/30 text-xs font-semibold"></select>
              <p id="hintModeloIngresos" class="text-[11px] text-slate-500 mt-1"></p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">5. Necesidad Social o Productiva Atendida</label>
              <select id="selNecesidad" onchange="syncStateFromInputs()" class="w-full px-3 py-2.5 rounded-xl border border-indigo-300 bg-indigo-50/30 text-xs font-semibold"></select>
              <p id="hintNecesidad" class="text-[11px] text-slate-500 mt-1"></p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">6. Escenario de Proyección Inicial</label>
              <select id="selEscenario" onchange="syncStateFromInputs()" class="w-full px-3 py-2.5 rounded-xl border border-indigo-300 bg-indigo-50/30 text-xs font-semibold">
                <option value="Pesimista">Pesimista</option>
                <option value="Conservador" selected>Conservador</option>
                <option value="Optimista">Optimista</option>
              </select>
              <p id="hintEscenario" class="text-[11px] text-slate-500 mt-1"></p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">7. Modalidad de Costeo Comercial</label>
              <select id="selModalidad" onchange="syncStateFromInputs()" class="w-full px-3 py-2.5 rounded-xl border border-indigo-300 bg-indigo-50/30 text-xs font-semibold">
                <option value="Un solo Producto">Un solo Producto</option>
                <option value="Catalogo (Varios Productos)">Catalogo (Varios Productos)</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 mb-1">8. Régimen Fiscal Estimado</label>
              <select id="selRegimen" onchange="syncStateFromInputs()" class="w-full px-3 py-2.5 rounded-xl border border-indigo-300 bg-indigo-50/30 text-xs font-semibold">
                <option value="" disabled selected>Selecciona régimen...</option>
                <option value="Persona Moral">Persona Moral</option>
                <option value="Persona Física (Actividad Empresarial)">Persona Física (Actividad Empresarial)</option>
                <option value="RESICO (Persona Física)">RESICO (Persona Física)</option>
              </select>
              <p id="hintRegimen" class="text-[11px] text-slate-500 mt-1"></p>
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700 mb-1">9. ¿Contará con Empleados formales en Nómina?</label>
              <select id="selNomina" onchange="syncStateFromInputs()" class="w-full px-3 py-2.5 rounded-xl border border-indigo-300 bg-indigo-50/30 text-xs font-semibold">
                <option value="" disabled selected>Selecciona una opción...</option>
                <option value="Sí">Sí (Aplica 30% de Carga Patronal y 10% PTU)</option>
                <option value="No">No (Operado por socios / honorarios sin carga patronal)</option>
              </select>
              <p id="hintNomina" class="text-[11px] text-slate-500 mt-1"></p>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between">
            <button type="button" onclick="goToStage(1)" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700">← Etapa 1</button>
            <button type="button" onclick="validarEtapa2()" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">Continuar a Tasas (Etapa 3) →</button>
          </div>
        </section>

        <!-- ETAPA 3: SUPUESTOS FINANCIEROS Y TASAS (CU-03) -->
        <section id="stage3" class="hidden bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 sm:p-8 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600">Etapa 3 de 8 • Parámetros Macroeconómicos</span>
              <h3 class="text-xl font-extrabold text-slate-900 mt-0.5">Estructura de Financiamiento, TMAR y CCPP</h3>
            </div>
            <button type="button" onclick="applySuggestedParameters()" class="px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white shadow-xs transition">
              ⚡ Cargar Valores Sugeridos del Sector
            </button>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
            <div>
              <label class="block text-xs font-bold text-slate-700">Aportación de Capital Propio (%)</label>
              <input id="inpCapPropioPct" type="number" min="0" max="100" step="5" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
              <div class="flex justify-between text-[11px] text-slate-500 mt-1">
                <span id="lblCapPropioPctVal">Socios: 0%</span>
                <span id="lblDeudaPctVal">Deuda: 100%</span>
              </div>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">TMAR del Inversionista (%)</label>
              <input id="inpTMAR" type="number" min="0" step="0.5" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
              <p id="lblTMARSugerida" class="text-[11px] text-indigo-600 font-semibold mt-1"></p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">Tasa de Interés Préstamo Bancario (% Anual)</label>
              <input id="inpTasaPrestamo" type="number" min="0" step="0.5" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
              <p class="text-[11px] text-slate-500 mt-1">RN-03: Se bloquea en 0% si el Capital Propio es 100%.</p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">Inflación Anual Estimada (%)</label>
              <input id="inpInflacion" type="number" min="0" step="0.1" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">Vida Útil Contable de Activos Fijos (Años)</label>
              <input id="inpVidaUtil" type="number" min="1" max="10" step="1" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
              <p id="lblVidaUtilSugerida" class="text-[11px] text-indigo-600 font-semibold mt-1"></p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">Reserva de Capital de Trabajo (Meses Operativos)</label>
              <input id="inpMesesCapTrabajo" type="number" min="0" max="12" step="1" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
          </div>

          <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
            <div>
              <span class="text-[11px] text-slate-500 font-semibold">CCPP Ponderado</span>
              <p id="calcCCPP" class="text-base font-extrabold text-indigo-900">0.00%</p>
            </div>
            <div>
              <span class="text-[11px] text-slate-500 font-semibold">Crecimiento Anual</span>
              <p id="calcTasaCrecimiento" class="text-base font-extrabold text-emerald-700">0.0%</p>
            </div>
            <div>
              <span class="text-[11px] text-slate-500 font-semibold">Tasas ISR / PTU</span>
              <p id="calcISR_PTU" class="text-base font-extrabold text-slate-800">0% / 0%</p>
            </div>
            <div>
              <span class="text-[11px] text-slate-500 font-semibold">Bandas (Pes/Con/Opt)</span>
              <p id="calcTresTasas" class="text-xs font-bold text-slate-700 mt-1">0% / 0% / 0%</p>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between">
            <button type="button" onclick="goToStage(2)" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700">← Etapa 2</button>
            <button type="button" onclick="goToStage(4)" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">Continuar a Activos (Etapa 4) →</button>
          </div>
        </section>

        <!-- ETAPA 4: INVERSIÓN E INFRAESTRUCTURA (CU-04) -->
        <section id="stage4" class="hidden bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 sm:p-8 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600">Etapa 4 de 8 • Presupuesto de Capital</span>
              <h3 class="text-xl font-extrabold text-slate-900 mt-0.5">Activos Fijos, Diferidos y Capital de Trabajo</h3>
            </div>
            <button type="button" onclick="addAssetRow()" class="px-3.5 py-2 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-xs transition">
              + Agregar Partida de Inversión
            </button>
          </div>

          <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase text-slate-500 bg-slate-50">
                  <th class="p-2.5">Clasificación Contable</th>
                  <th class="p-2.5">Descripción del Bien o Licencia</th>
                  <th class="p-2.5 text-right">Cantidad</th>
                  <th class="p-2.5 text-right">Costo Unitario ($)</th>
                  <th class="p-2.5 text-right">Subtotal ($)</th>
                  <th class="p-2.5 text-center">Acción</th>
                </tr>
              </thead>
              <tbody id="tbodyAssets" class="divide-y divide-slate-100 text-xs"></tbody>
            </table>
          </div>

          <div class="mt-6 grid grid-cols-1 sm:grid-cols-4 gap-3 bg-indigo-950 text-white p-4 rounded-2xl">
            <div>
              <span class="text-[11px] text-indigo-200">Subtotal Activo Fijo</span>
              <p id="lblSubtotalFijo" class="text-sm font-extrabold">$0</p>
            </div>
            <div>
              <span class="text-[11px] text-indigo-200">Subtotal Activo Diferido</span>
              <p id="lblSubtotalDiferido" class="text-sm font-extrabold">$0</p>
            </div>
            <div>
              <span class="text-[11px] text-indigo-200">Capital de Trabajo (<span id="lblCFMensualInStage4">$0</span>/mes)</span>
              <p id="lblCapTrabajoMontoStage4" class="text-sm font-extrabold text-emerald-300">$0</p>
            </div>
            <div>
              <span class="text-[11px] text-indigo-200">Inversión Inicial Total (Año 0)</span>
              <p id="lblTotalInversionStage4" class="text-base font-black text-amber-300">$0</p>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between">
            <button type="button" onclick="goToStage(3)" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700">← Etapa 3</button>
            <button type="button" onclick="goToStage(5)" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">Continuar a Gastos Fijos (Etapa 5) →</button>
          </div>
        </section>

        <!-- ETAPA 5: GASTOS FIJOS OPERATIVOS (CU-05) -->
        <section id="stage5" class="hidden bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 sm:p-8 step-transition">
          <div class="pb-4 border-b border-slate-100">
            <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600">Etapa 5 de 8 • Costos de Estructura</span>
            <h3 class="text-xl font-extrabold text-slate-900 mt-0.5">Gastos Fijos Operativos Mensuales</h3>
          </div>

          <!-- Alerta RN-04 -->
          <div id="alertSubestimacionGastos" class="hidden mt-4 p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 text-xs font-semibold">
            ⚠️ <strong>Alerta Preventiva (RN-04):</strong> No has registrado sueldos operativos o gastos de servicios básicos (luz, agua, internet). Verifica no estar subestimando la estructura fija mensual del negocio.
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">
            <div>
              <label class="block text-xs font-bold text-slate-700">1. Renta de Local, Bodega u Oficina ($/mes)</label>
              <input id="inpGastoRenta" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">2. Sueldos de Nómina Operativa y Ventas ($/mes)</label>
              <input id="inpGastoNominaVentas" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">3. Sueldos Administrativos / Dirección ($/mes)</label>
              <input id="inpGastoSueldosAdmin" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">4. Honorarios Contables y Legales ($/mes)</label>
              <input id="inpGastoContabilidad" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">5. Servicios Básicos (Electricidad, Internet, Agua) ($/mes)</label>
              <input id="inpGastoServicios" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">6. Publicidad Digital y Mercadotecnia ($/mes)</label>
              <input id="inpGastoMarketing" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-bold text-slate-700">7. Mantenimiento, Limpieza y Consumibles ($/mes)</label>
              <input id="inpGastoMantenimiento" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
          </div>

          <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
            <div>
              <span class="text-[11px] text-slate-500">Gasto Mensual Base</span>
              <p id="lblCostosFijosMes" class="text-sm font-extrabold text-slate-900">$0</p>
            </div>
            <div>
              <span class="text-[11px] text-slate-500">Gasto Anualizado (12m)</span>
              <p id="lblCostosFijosAnualBase" class="text-sm font-extrabold text-slate-900">$0</p>
            </div>
            <div>
              <span class="text-[11px] text-slate-500">Carga Patronal Anual (30%)</span>
              <p id="lblCargaPatronalAnual" class="text-sm font-extrabold text-indigo-700">$0</p>
            </div>
            <div>
              <span class="text-[11px] text-slate-500">Total Costos Fijos Año 1</span>
              <p id="lblTotalCostosFijosAnuales" class="text-base font-black text-emerald-700">$0</p>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between">
            <button type="button" onclick="goToStage(4)" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700">← Etapa 4</button>
            <button type="button" onclick="goToStage(6)" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">Continuar a Costos y Precios (Etapa 6) →</button>
          </div>
        </section>

        <!-- ETAPA 6: COSTOS VARIABLES Y PRECIOS (CU-06) -->
        <section id="stage6" class="hidden bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 sm:p-8 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600">Etapa 6 de 8 • Economía Unitaria</span>
              <h3 class="text-xl font-extrabold text-slate-900 mt-0.5">Costos Variables Unitarios, Precios y Volumen</h3>
            </div>
            <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl">
              <button type="button" id="btnSwitchModSingle" onclick="switchModalidadCosteo('single')">6.1 Producto Único</button>
              <button type="button" id="btnSwitchModCatalog" onclick="switchModalidadCosteo('catalog')">6.2 Catálogo Ponderado</button>
            </div>
          </div>

          <!-- Alerta RN-05 -->
          <div id="alertMargenNegativo" class="hidden mt-4 p-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-900 text-xs font-bold">
            🚨 <strong>Inconsistencia Crítica (RN-05):</strong> El Costo Variable Unitario es igual o mayor al Precio de Venta. Ajusta tu precio o reduce costos de insumos para evitar pérdidas por cada unidad vendida.
          </div>

          <!-- Vista 6.1: Un solo producto -->
          <div id="viewCosteoSingle" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700">Materia Prima Principal ($/unidad)</label>
              <input id="inpMP1" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">Insumos Secundarios / Componentes ($/unidad)</label>
              <input id="inpMP2" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">Empaque, Etiquetado y Embalaje ($/unidad)</label>
              <input id="inpEmpaque" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">Comisiones de Venta / Pasarela / Envío ($/unidad)</label>
              <input id="inpComision" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700">Mano de Obra Directa por Destajo ($/unidad)</label>
              <input id="inpManoObraDir" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2 rounded-xl border border-emerald-400 bg-emerald-50/20 text-sm font-bold" />
            </div>
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 flex flex-col justify-center">
              <span class="text-[11px] text-slate-500 font-semibold">Suma Costo Variable Unitario</span>
              <span id="lblSingleCostoVar" class="text-base font-black text-slate-900">$0.00</span>
            </div>
            <div>
              <label class="block text-xs font-bold text-indigo-900">Precio de Venta al Público Unitario ($)</label>
              <input id="inpSinglePrecio" type="number" min="0" step="10" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border-2 border-indigo-500 bg-indigo-50/20 text-sm font-extrabold" />
            </div>
            <div>
              <label class="block text-xs font-bold text-indigo-900">Volumen de Ventas Estimado Año 1 (Unidades/año)</label>
              <input id="inpSingleVolumenAnual" type="number" min="0" step="10" oninput="syncStateFromInputs()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border-2 border-indigo-500 bg-indigo-50/20 text-sm font-extrabold" />
            </div>
          </div>

          <!-- Vista 6.2: Catálogo de varios productos -->
          <div id="viewCosteoCatalog" class="hidden mt-5 space-y-4">
            <div class="flex justify-between items-center">
              <p class="text-xs text-slate-600">Registra tus productos o paquetes; el motor calculará el precio y costo promedio ponderado.</p>
              <button type="button" onclick="addCatalogItem()" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-600 text-white">+ Agregar Producto</button>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse text-xs">
                <thead>
                  <tr class="border-b border-slate-200 bg-slate-50 text-[11px] font-extrabold uppercase text-slate-500">
                    <th class="p-2">Producto / Servicio</th>
                    <th class="p-2 text-right">Costo Variable Unit. ($)</th>
                    <th class="p-2 text-right">Precio Venta ($)</th>
                    <th class="p-2 text-right">Ventas Mensuales (Unid)</th>
                    <th class="p-2 text-right">Mezcla (%)</th>
                    <th class="p-2 text-center">Acción</th>
                  </tr>
                </thead>
                <tbody id="tbodyCatalog" class="divide-y divide-slate-100"></tbody>
              </table>
            </div>
          </div>

          <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3 bg-indigo-950 text-white p-4 rounded-2xl">
            <div>
              <span class="text-[11px] text-indigo-200">Precio Unitario Aplicado</span>
              <p id="lblPrecioAplicado" class="text-sm font-extrabold">$0.00</p>
            </div>
            <div>
              <span class="text-[11px] text-indigo-200">Costo Variable Aplicado</span>
              <p id="lblCostoVarAplicado" class="text-sm font-extrabold">$0.00</p>
            </div>
            <div>
              <span class="text-[11px] text-indigo-200">Volumen Anual Año 1</span>
              <p id="lblVolumenAnualAplicado" class="text-sm font-extrabold">0 unid.</p>
            </div>
            <div>
              <span class="text-[11px] text-indigo-200">Ventas Esperadas Año 1</span>
              <p id="lblVentasAnio1" class="text-base font-black text-emerald-300">$0</p>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex justify-between">
            <button type="button" onclick="goToStage(5)" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700">← Etapa 5</button>
            <button type="button" onclick="goToStage(7)" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm">Ver Estados Financieros (Etapa 7) →</button>
          </div>
        </section>

        <!-- ETAPA 7: PROFORMAS Y RESULTADOS (CU-07) -->
        <section id="stage7" class="hidden space-y-6 step-transition">
          <div class="bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
              <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600">Etapa 7 de 8 • Proyecciones Proforma (5 Años)</span>
                <h3 class="text-xl font-extrabold text-slate-900 mt-0.5">Estados Financieros y Dictamen de Viabilidad</h3>
                <p id="lblHeaderProjectSummary" class="text-xs text-slate-500 mt-1"></p>
              </div>
              <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl">
                <button type="button" id="btnScenPes" onclick="changeScenarioQuick('Pesimista')">Pesimista</button>
                <button type="button" id="btnScenCon" onclick="changeScenarioQuick('Conservador')">Conservador</button>
                <button type="button" id="btnScenOpt" onclick="changeScenarioQuick('Optimista')">Optimista</button>
              </div>
            </div>

            <!-- 4 KPIs Superiores -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5">
              <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <span class="text-[11px] font-bold text-slate-500 uppercase">Inversión Total</span>
                <p id="kpiInversion" class="text-lg font-extrabold text-slate-900 mt-1">$0</p>
              </div>
              <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200">
                <span class="text-[11px] font-bold text-indigo-700 uppercase">Valor Presente Neto (VPN)</span>
                <p id="kpiVPN" class="text-lg font-extrabold text-indigo-950 mt-1">$0</p>
              </div>
              <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200">
                <span class="text-[11px] font-bold text-teal-800 uppercase">Tasa Interna Retorno (TIR)</span>
                <p id="kpiTIR" class="text-lg font-extrabold text-teal-950 mt-1">0.00%</p>
              </div>
              <div id="cardDictamen" class="p-4 rounded-2xl bg-emerald-100 border border-emerald-300">
                <span class="text-[11px] font-bold text-slate-700 uppercase">Dictamen Financiero</span>
                <p id="kpiDictamen" class="text-lg font-extrabold text-emerald-950 mt-1">VIABLE</p>
              </div>
            </div>

            <div id="boxInterpretacion" class="mt-5 p-4 rounded-2xl bg-indigo-50/70 border border-indigo-200 text-xs text-slate-700 leading-relaxed"></div>
          </div>

          <!-- Estado de Resultados Proforma -->
          <div class="bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 overflow-x-auto">
            <h4 class="text-sm font-extrabold text-slate-900 mb-3">1. Estado de Resultados Proforma (Años 1 a 5)</h4>
            <table class="w-full text-xs border-collapse">
              <thead>
                <tr class="border-b-2 border-slate-200 text-slate-500 bg-slate-50">
                  <th class="py-2 px-3 text-left">Concepto Contable</th>
                  <th class="py-2 px-2.5 text-right">Año 0</th>
                  <th class="py-2 px-2.5 text-right">Año 1</th>
                  <th class="py-2 px-2.5 text-right">Año 2</th>
                  <th class="py-2 px-2.5 text-right">Año 3</th>
                  <th class="py-2 px-2.5 text-right">Año 4</th>
                  <th class="py-2 px-2.5 text-right">Año 5</th>
                </tr>
              </thead>
              <tbody id="tbodyEstadoResultados" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>

          <!-- Flujo Neto de Efectivo -->
          <div class="bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 overflow-x-auto">
            <h4 class="text-sm font-extrabold text-slate-900 mb-3">2. Flujo Neto de Efectivo (FNE) y Recuperación</h4>
            <table class="w-full text-xs border-collapse">
              <thead>
                <tr class="border-b-2 border-slate-200 text-slate-500 bg-slate-50">
                  <th class="py-2 px-3 text-left">Rubro de Flujo</th>
                  <th class="py-2 px-2.5 text-right">Año 0</th>
                  <th class="py-2 px-2.5 text-right">Año 1</th>
                  <th class="py-2 px-2.5 text-right">Año 2</th>
                  <th class="py-2 px-2.5 text-right">Año 3</th>
                  <th class="py-2 px-2.5 text-right">Año 4</th>
                  <th class="py-2 px-2.5 text-right">Año 5</th>
                </tr>
              </thead>
              <tbody id="tbodyFlujoEfectivo" class="divide-y divide-slate-100"></tbody>
            </table>
          </div>

          <!-- Balance General Inicial y Punto de Equilibrio -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 overflow-x-auto">
              <h4 class="text-sm font-extrabold text-slate-900 mb-3">3. Balance General Inicial (Año 0 - RN-07)</h4>
              <table class="w-full text-xs border-collapse">
                <tbody id="tbodyBalanceInicial" class="divide-y divide-slate-100"></tbody>
              </table>
            </div>
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6 overflow-x-auto">
              <h4 class="text-sm font-extrabold text-slate-900 mb-3">4. Indicadores y Sensibilidad de Punto de Equilibrio</h4>
              <table class="w-full text-xs border-collapse mb-4">
                <tbody id="tbodyIndicadores" class="divide-y divide-slate-100"></tbody>
              </table>
              <table class="w-full text-xs border-collapse">
                <thead>
                  <tr class="bg-slate-50 border-b border-slate-200 text-[11px] text-slate-500">
                    <th class="p-2 text-left">Nivel</th>
                    <th class="p-2 text-right">Unidades</th>
                    <th class="p-2 text-right">Ventas ($)</th>
                    <th class="p-2 text-right">Costos ($)</th>
                  </tr>
                </thead>
                <tbody id="tbodyPuntoEquilibrio" class="divide-y divide-slate-100"></tbody>
              </table>
            </div>
          </div>

          <div class="flex justify-between">
            <button type="button" onclick="goToStage(6)" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-white border border-slate-200 text-slate-700">← Etapa 6</button>
            <button type="button" onclick="goToStage(8)" class="px-5 py-2.5 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">Ir a Gráficas y Guardado (Etapa 8) →</button>
          </div>
        </section>

        <!-- ETAPA 8: GRÁFICAS Y GUARDADO MVC (CU-08) -->
        <section id="stage8" class="hidden space-y-6 step-transition">
          <div class="bg-white rounded-3xl shadow-sm border border-slate-200/90 p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
              <div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600">Etapa 8 de 8 • Visualización Ejecutiva y Persistencia</span>
                <h3 class="text-xl font-extrabold text-slate-900 mt-0.5">Tablero Gráfico y Almacenamiento en MySQL</h3>
              </div>
              <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl">
                <button type="button" id="btnChartScenPes" onclick="changeScenarioQuick('Pesimista')">Pesimista</button>
                <button type="button" id="btnChartScenCon" onclick="changeScenarioQuick('Conservador')">Conservador</button>
                <button type="button" id="btnChartScenOpt" onclick="changeScenarioQuick('Optimista')">Optimista</button>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
              <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50">
                <h5 class="text-xs font-extrabold text-slate-700 mb-2">Ingresos, Costos Totales y Utilidad Neta (Años 1-5)</h5>
                <div class="h-64"><canvas id="chartIngresosCostos"></canvas></div>
              </div>
              <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50">
                <h5 class="text-xs font-extrabold text-slate-700 mb-2">Flujo Neto de Efectivo y Saldo Acumulado (Años 0-5)</h5>
                <div class="h-64"><canvas id="chartFlujoAcumulado"></canvas></div>
              </div>
              <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50">
                <h5 class="text-xs font-extrabold text-slate-700 mb-2">Curva de Punto de Equilibrio Operativo (Año 1)</h5>
                <div class="h-64"><canvas id="chartPuntoEquilibrio"></canvas></div>
              </div>
              <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/50">
                <h5 class="text-xs font-extrabold text-slate-700 mb-2">Comparativa Multiescenario (VPN vs Flujo Año 5)</h5>
                <div class="h-64"><canvas id="chartComparativaEscenarios"></canvas></div>
              </div>
            </div>

            <div class="mt-8 pt-5 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
              <button type="button" onclick="goToStage(7)" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700">← Volver a Tablas (Etapa 7)</button>
              <button type="button" onclick="guardarProyectoBD()" class="px-6 py-3.5 rounded-2xl text-xs font-extrabold bg-emerald-600 hover:bg-emerald-500 text-white shadow-lg shadow-emerald-600/20 transition cursor-pointer">
                💾 Guardar Evaluación Definitiva en Base de Datos
              </button>
            </div>
          </div>
        </section>

      </div>

      <!-- COLUMNA DERECHA (4 COLUMNAS): LIVE CONTEXTUAL SIDEBAR DASHBOARD -->
      <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-4">
        <div class="bg-gradient-to-b from-indigo-950 via-slate-900 to-slate-950 text-white rounded-3xl p-5 shadow-xl border border-indigo-800/50">
          <div class="flex items-center justify-between">
            <span id="dashFocusStepLabel" class="text-[11px] font-bold uppercase tracking-wider text-indigo-300">Etapa 1 de 8</span>
            <span id="dashProgressPct" class="text-[11px] font-extrabold text-emerald-400">13% completado</span>
          </div>
          <div class="w-full h-2 bg-slate-800 rounded-full overflow-hidden mt-2">
            <div id="dashProgressBar" class="h-full bg-gradient-to-r from-indigo-500 to-emerald-400 transition-all duration-300" style="width: 13%"></div>
          </div>

          <h4 id="dashFocusTitle" class="text-base font-extrabold mt-3">Identidad del Proyecto</h4>
          <p id="dashFocusDetail" class="text-xs text-indigo-200/80 mt-1"></p>

          <div id="dashDynamicWidget" class="mt-4 p-3 rounded-2xl bg-indigo-900/40 border border-indigo-700/50 text-xs text-indigo-100"></div>

          <!-- Termómetro en Vivo -->
          <div class="mt-4 pt-4 border-t border-slate-800">
            <div class="flex items-center justify-between mb-2">
              <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Termómetro Financiero</span>
              <span id="dashViabilidadPill" class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800">EN CAPTURA</span>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center bg-slate-900/90 p-3 rounded-2xl border border-slate-800">
              <div>
                <span class="text-[10px] text-slate-400 block">VPN</span>
                <span id="dashLiveVPN" class="text-xs font-extrabold text-emerald-400">$0</span>
              </div>
              <div>
                <span class="text-[10px] text-slate-400 block">TIR</span>
                <span id="dashLiveTIR" class="text-xs font-extrabold text-indigo-300">0.0%</span>
              </div>
              <div>
                <span class="text-[10px] text-slate-400 block">P. Equilibrio</span>
                <span id="dashLivePE" class="text-xs font-extrabold text-amber-300">0 u.</span>
              </div>
            </div>
          </div>

          <!-- Resumen rápido de las 6 etapas de captura -->
          <div class="mt-4 space-y-2 text-xs">
            <div onclick="goToStage(1)" class="p-2.5 rounded-xl bg-slate-900/70 hover:bg-slate-800/80 border border-slate-800 cursor-pointer flex justify-between items-center">
              <span id="dashCard1Sub" class="text-slate-300 truncate">1. Identidad pendiente</span>
              <span class="text-[10px] font-bold text-indigo-400">Editar</span>
            </div>
            <div onclick="goToStage(2)" class="p-2.5 rounded-xl bg-slate-900/70 hover:bg-slate-800/80 border border-slate-800 cursor-pointer flex justify-between items-center">
              <span id="dashCard2Sub" class="text-slate-300 truncate">2. Perfil estratégico</span>
              <span id="dashCard2Badge" class="text-[10px] font-bold text-emerald-400">0.0%</span>
            </div>
            <div onclick="goToStage(3)" class="p-2.5 rounded-xl bg-slate-900/70 hover:bg-slate-800/80 border border-slate-800 cursor-pointer flex justify-between items-center">
              <span id="dashCard3Sub" class="text-slate-300 truncate">3. Estructura de tasas</span>
              <span id="dashCard3Badge" class="text-[10px] font-bold text-indigo-300">CCPP 0%</span>
            </div>
            <div onclick="goToStage(4)" class="p-2.5 rounded-xl bg-slate-900/70 hover:bg-slate-800/80 border border-slate-800 cursor-pointer flex justify-between items-center">
              <span id="dashCard4Sub" class="text-slate-300 truncate">4. Inversión inicial</span>
              <span id="dashCard4Badge" class="text-[10px] font-bold text-amber-300">$0</span>
            </div>
            <div onclick="goToStage(5)" class="p-2.5 rounded-xl bg-slate-900/70 hover:bg-slate-800/80 border border-slate-800 cursor-pointer flex justify-between items-center">
              <span id="dashCard5Sub" class="text-slate-300 truncate">5. Gastos fijos</span>
              <span id="dashCard5Badge" class="text-[10px] font-bold text-rose-300">$0</span>
            </div>
            <div onclick="goToStage(6)" class="p-2.5 rounded-xl bg-slate-900/70 hover:bg-slate-800/80 border border-slate-800 cursor-pointer flex justify-between items-center">
              <span id="dashCard6Sub" class="text-slate-300 truncate">6. Precios y volumen</span>
              <span id="dashCard6Badge" class="text-[10px] font-bold text-emerald-400">$0</span>
            </div>
          </div>
        </div>
      </aside>

    </div>
  </main>

  <!-- MODAL DE CONFIRMACIÓN DE REINICIO -->
  <div id="resetModal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
      <h4 class="text-base font-extrabold text-slate-900">¿Reiniciar toda la evaluación?</h4>
      <p class="text-xs text-slate-600 mt-2">Se limpiarán los valores actuales en pantalla para comenzar un proyecto desde cero.</p>
      <div class="mt-6 flex justify-end gap-3">
        <button type="button" onclick="closeResetModal()" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700">Cancelar</button>
        <button type="button" onclick="resetToBlank()" class="px-4 py-2 rounded-xl text-xs font-extrabold bg-rose-600 text-white">Sí, limpiar todo</button>
      </div>
    </div>
  </div>

  @auth
  <!-- MODAL MIS PROYECTOS (LISTADO Y CARGA DE EVALUACIONES GUARDADAS) -->
  <div id="proyectosModal" onclick="if (event.target === this) closeProyectosModal()" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="proyectosModalTitle">
    <div class="bg-white rounded-3xl max-w-2xl w-full shadow-2xl border border-slate-200 flex flex-col" style="max-height: 85vh;">
      <div class="px-6 pt-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-4">
        <div>
          <h4 id="proyectosModalTitle" class="text-base font-extrabold text-slate-900">📂 Mis Proyectos</h4>
          <p class="text-xs text-slate-600 mt-1">Al cargar un proyecto se reemplaza lo capturado en pantalla. Los cambios que guardes después actualizarán ese mismo proyecto.</p>
        </div>
        <button type="button" onclick="closeProyectosModal()" class="text-slate-400 font-extrabold px-2 cursor-pointer" aria-label="Cerrar">✕</button>
      </div>
      <div id="proyectosModalBody" class="px-6 py-4 overflow-y-auto flex-1">
        <p class="text-xs text-slate-500 text-center py-8">Cargando proyectos...</p>
      </div>
      <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
        <button type="button" onclick="closeProyectosModal()" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 cursor-pointer">Cerrar</button>
      </div>
    </div>
  </div>
  <!-- MODAL DE PERFIL DE USUARIO (PUT /profile → ProfileController@actualizarDesdeModal) -->
  <div id="modalPerfil" onclick="if (event.target === this) cerrarModalPerfil()" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modalPerfilTitle">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-200 flex flex-col" style="max-height: 90vh;">
      <div class="px-6 pt-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-4">
        <div>
          <h4 id="modalPerfilTitle" class="text-base font-extrabold text-slate-900">👤 Mi perfil</h4>
          <p class="text-xs text-slate-600 mt-1">Para cambiar el correo o la contraseña necesitas escribir tu contraseña actual.</p>
        </div>
        <button type="button" onclick="cerrarModalPerfil()" class="text-slate-400 font-extrabold px-2 cursor-pointer" aria-label="Cerrar">✕</button>
      </div>

      <form id="formPerfil" action="{{ route('profile.update-json') }}" onsubmit="actualizarPerfil(event)" class="px-6 py-4 overflow-y-auto flex-1 space-y-4" novalidate>
        <div>
          <label for="perfilNombre" class="block text-xs font-bold text-slate-700">Nombre completo</label>
          <input type="text" id="perfilNombre" name="nombre" required maxlength="255" autocomplete="name" value="{{ Auth::user()->name }}" data-original="{{ Auth::user()->name }}" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
        </div>
        <div>
          <label for="perfilCorreo" class="block text-xs font-bold text-slate-700">Correo electrónico</label>
          <input type="email" id="perfilCorreo" name="correo" required maxlength="255" autocomplete="email" value="{{ Auth::user()->email }}" data-original="{{ Auth::user()->email }}" oninput="actualizarRequisitoPasswordActual()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
        </div>

        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col gap-3">
          <p class="text-xs font-extrabold text-slate-700">Cambiar contraseña <span class="font-medium text-slate-500">(opcional)</span></p>
          <div>
            <label for="perfilPassword" class="block text-xs font-bold text-slate-700">Nueva contraseña</label>
            <input type="password" id="perfilPassword" name="password" minlength="8" autocomplete="new-password" placeholder="Déjala en blanco para no cambiarla" oninput="actualizarRequisitoPasswordActual()" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
          </div>
          <div>
            <label for="perfilPasswordConfirmacion" class="block text-xs font-bold text-slate-700">Confirmar nueva contraseña</label>
            <input type="password" id="perfilPasswordConfirmacion" name="password_confirmation" autocomplete="new-password" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" />
          </div>
        </div>

        <div id="perfilBloquePasswordActual" class="hidden p-3.5 rounded-2xl bg-amber-50 border border-amber-200">
          <label for="perfilPasswordActual" class="block text-xs font-bold text-amber-900">Contraseña actual</label>
          <input type="password" id="perfilPasswordActual" name="password_actual" autocomplete="current-password" class="mt-1 w-full px-3.5 py-2.5 rounded-xl border border-amber-300 text-sm" />
          <p class="text-[11px] text-amber-800 mt-1">Es obligatoria porque estás cambiando el correo o la contraseña.</p>
        </div>

        <p id="perfilError" class="hidden text-xs font-semibold text-rose-600" role="alert"></p>

        <div class="pt-2 flex justify-end gap-3">
          <button type="button" onclick="cerrarModalPerfil()" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 cursor-pointer">Cancelar</button>
          <button type="submit" id="btnGuardarPerfil" class="px-5 py-2 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition cursor-pointer">Guardar cambios</button>
        </div>
      </form>
    </div>
  </div>
  @endauth

  <!-- CARGA DE LAS 3 CLASES POO -->
  <script src="{{ asset('js/SimuladorData.js') }}?v={{ filemtime(public_path('js/SimuladorData.js')) }}"></script>
  <script src="{{ asset('js/MotorFinanciero.js') }}?v={{ filemtime(public_path('js/MotorFinanciero.js')) }}"></script>
  <script src="{{ asset('js/SimuladorUI.js') }}?v={{ filemtime(public_path('js/SimuladorUI.js')) }}"></script>
</body>
</html>