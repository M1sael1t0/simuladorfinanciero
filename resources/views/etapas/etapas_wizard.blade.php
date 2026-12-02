        <!-- STAGE 1: 3 DYNAMIC MICRO-VIEWS (Empresa -> Equipo -> Integrantes with Enter/Siguiente) -->
        <section id="stage1" class="hidden bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 step-transition">
          <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Etapa 1 de 8 • RF-01 (CU01)</span>
              <h2 class="text-xl font-bold text-slate-900 mt-0.5">Datos de Identificación de la Empresa y Equipo</h2>
            </div>
            <!-- Sub-step pills (1.1, 1.2, 1.3) -->
            <div class="flex items-center gap-1.5">
              <button type="button" onclick="setSubStep1(1)" id="pillSub1_1" class="px-2.5 py-1 rounded-lg text-xs font-bold transition">1.1 Empresa</button>
              <button type="button" onclick="setSubStep1(2)" id="pillSub1_2" class="px-2.5 py-1 rounded-lg text-xs font-bold transition">1.2 Equipo</button>
              <button type="button" onclick="setSubStep1(3)" id="pillSub1_3" class="px-2.5 py-1 rounded-lg text-xs font-bold transition">1.3 Integrantes</button>
            </div>
          </div>

          <!-- Micro-view 1.1: Nombre de la Empresa -->
          <div id="subView1_1" class="py-8 max-w-xl mx-auto step-transition">
            <label for="inpNombreEmpresa" class="block text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
              Paso 1.1 • Datos de Identificación (Entrada Manual)
            </label>
            <h3 class="text-2xl font-extrabold text-slate-900 mb-2">¿Cuál es el nombre de tu empresa o proyecto?</h3>
            <p class="text-xs text-slate-500 mb-5">Este será el identificador principal en los reportes y dictamen de evaluación de InnovaTecNM. Presiona <strong>Enter</strong> o <strong>Siguiente</strong> para avanzar.</p>
            <input
              id="inpNombreEmpresa"
              type="text"
              placeholder="Ej. Perfums Alta"
              onkeydown="handleSubStep1Key(event, 1)"
              oninput="syncStateFromInputs()"
              class="w-full px-4 py-3.5 text-base font-medium rounded-xl border-2 border-emerald-500/70 bg-emerald-50/20 focus:bg-white focus:border-blue-600 focus:outline-none transition"
            />
            <div class="mt-6 flex items-center justify-between">
              <button type="button" onclick="goToStage(0)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                ← Volver al Inicio
              </button>
              <button type="button" onclick="advanceSubStep1(1)" class="px-6 py-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow-sm transition">
                Siguiente (Nombre del Equipo) →
              </button>
            </div>
          </div>

          <!-- Micro-view 1.2: Nombre del Equipo -->
          <div id="subView1_2" class="hidden py-8 max-w-xl mx-auto step-transition">
            <label for="inpNombreEquipo" class="block text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
              Paso 1.2 • Datos de Identificación (Entrada Manual)
            </label>
            <h3 class="text-2xl font-extrabold text-slate-900 mb-2">¿Cómo se llama tu equipo en InnovaTecNM?</h3>
            <p class="text-xs text-slate-500 mb-5">Ingresa el nombre oficial con el que registraron al equipo. Presiona <strong>Enter</strong> para continuar.</p>
            <input
              id="inpNombreEquipo"
              type="text"
              placeholder="Ej. Equipo 01 InnovaTecNM"
              onkeydown="handleSubStep1Key(event, 2)"
              oninput="syncStateFromInputs()"
              class="w-full px-4 py-3.5 text-base font-medium rounded-xl border-2 border-emerald-500/70 bg-emerald-50/20 focus:bg-white focus:border-blue-600 focus:outline-none transition"
            />
            <div class="mt-6 flex items-center justify-between">
              <button type="button" onclick="setSubStep1(1)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                ← Anterior (Empresa)
              </button>
              <button type="button" onclick="advanceSubStep1(2)" class="px-6 py-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow-sm transition">
                Siguiente (Integrantes) →
              </button>
            </div>
          </div>

          <!-- Micro-view 1.3: Integrantes del Equipo -->
          <div id="subView1_3" class="hidden py-8 max-w-xl mx-auto step-transition">
            <label for="inpIntegrantes" class="block text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
              Paso 1.3 • (Participantes Multidisciplinarios)
            </label>
            <h3 class="text-2xl font-extrabold text-slate-900 mb-2">¿Quiénes integran el equipo del proyecto?</h3>
            <p class="text-xs text-slate-500 mb-5">Escribe los nombres separados por coma o presiona <strong>Enter</strong> para pasar a la configuración del perfil InnovaTecNM.</p>
            <input
              id="inpIntegrantes"
              type="text"
              placeholder="Ej. Misac Hernández, José Ángel Vergara, Ángel de Jesús Cervantes"
              onkeydown="handleSubStep1Key(event, 3)"
              oninput="syncStateFromInputs()"
              class="w-full px-4 py-3.5 text-base font-medium rounded-xl border-2 border-emerald-500/70 bg-emerald-50/20 focus:bg-white focus:border-blue-600 focus:outline-none transition"
            />
            <div class="mt-6 flex items-center justify-between">
              <button type="button" onclick="setSubStep1(2)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                ← Anterior (Equipo)
              </button>
              <button type="button" onclick="advanceSubStep1(3)" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition">
                Guardar e Ir a Perfil del Proyecto →
              </button>
            </div>
          </div>
        </section>

        <!-- STAGE 2: PERFIL ESTRATÉGICO, OPERATIVO Y FISCAL (Catálogos InnovaTecNM) -->
        <section id="stage2" class="hidden bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Etapa 2 de 8 • RF-02 (CU02)</span>
              <h2 class="text-xl font-bold text-slate-900 mt-0.5">Clasificación y Perfil del Proyecto (InnovaTecNM)</h2>
            </div>
            <span id="badgeEstadoPerfil" class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
              PERFIL COMPLETO
            </span>
          </div>

            <p class="text-xs text-slate-500 mt-3 mb-5">
              Selecciona las opciones en las listas desplegables. Cada selección ajusta automáticamente tasas, vida útil, reserva de capital de trabajo e impuestos mediante los <strong>Catálogos Paramétricos</strong>.
            </p>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-3.5 rounded-xl bg-amber-50/50 border border-amber-200/80">
              <label for="selCategoria" class="block text-xs font-bold text-slate-800 mb-1">1. Categoría del Proyecto (InnovaTecNM)</label>
              <select id="selCategoria" onchange="syncStateFromInputs()" class="w-full px-3 py-2 rounded-lg border border-amber-300 bg-white text-xs sm:text-sm font-medium focus:outline-none focus:border-blue-600"></select>
              <p id="hintCategoria" class="text-[11px] text-amber-900 mt-1.5 font-medium"></p>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50/50 border border-amber-200/80">
              <label for="selGiro" class="block text-xs font-bold text-slate-800 mb-1">2. Tipo de Aplicación (Giro)</label>
              <select id="selGiro" onchange="syncStateFromInputs()" class="w-full px-3 py-2 rounded-lg border border-amber-300 bg-white text-xs sm:text-sm font-medium focus:outline-none focus:border-blue-600"></select>
              <p id="hintGiro" class="text-[11px] text-amber-900 mt-1.5 font-medium"></p>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50/50 border border-amber-200/80">
              <label for="selMercado" class="block text-xs font-bold text-slate-800 mb-1">3. Usuarios o Mercado Objetivo</label>
              <select id="selMercado" onchange="syncStateFromInputs()" class="w-full px-3 py-2 rounded-lg border border-amber-300 bg-white text-xs sm:text-sm font-medium focus:outline-none focus:border-blue-600"></select>
              <p id="hintMercado" class="text-[11px] text-amber-900 mt-1.5 font-medium"></p>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50/50 border border-amber-200/80">
              <label for="selModeloIngresos" class="block text-xs font-bold text-slate-800 mb-1">4. Modelo de Ingresos Principal</label>
              <select id="selModeloIngresos" onchange="syncStateFromInputs()" class="w-full px-3 py-2 rounded-lg border border-amber-300 bg-white text-xs sm:text-sm font-medium focus:outline-none focus:border-blue-600"></select>
              <p id="hintModeloIngresos" class="text-[11px] text-amber-900 mt-1.5 font-medium"></p>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50/50 border border-amber-200/80">
              <label for="selNecesidad" class="block text-xs font-bold text-slate-800 mb-1">5. Problema / Necesidad que Atiende</label>
              <select id="selNecesidad" onchange="syncStateFromInputs()" class="w-full px-3 py-2 rounded-lg border border-amber-300 bg-white text-xs sm:text-sm font-medium focus:outline-none focus:border-blue-600"></select>
              <p id="hintNecesidad" class="text-[11px] text-amber-900 mt-1.5 font-medium"></p>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50/50 border border-amber-200/80">
              <label for="selEscenario" class="block text-xs font-bold text-slate-800 mb-1">6. Escenario de Proyección a Evaluar</label>
              <select id="selEscenario" onchange="syncStateFromInputs()" class="w-full px-3 py-2 rounded-lg border border-amber-300 bg-white text-xs sm:text-sm font-medium focus:outline-none focus:border-blue-600">
                <option value="" disabled selected>Selecciona un escenario...</option>
                <option value="Pesimista">Pesimista</option>
                <option value="Conservador">Conservador</option>
                <option value="Optimista">Optimista</option>
              </select>
              <p id="hintEscenario" class="text-[11px] text-amber-900 mt-1.5 font-medium"></p>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50/50 border border-amber-200/80">
              <label for="selModalidad" class="block text-xs font-bold text-slate-800 mb-1">7. Modalidad de Costeo y Ventas</label>
              <select id="selModalidad" onchange="syncStateFromInputs()" class="w-full px-3 py-2 rounded-lg border border-amber-300 bg-white text-xs sm:text-sm font-medium focus:outline-none focus:border-blue-600">
                <option value="" disabled selected>Selecciona una modalidad...</option>
                <option value="Un solo Producto">Un solo Producto (Tabla 3A)</option>
                <option value="Catalogo (Varios Productos)">Catálogo - Varios Productos (Tabla 3B)</option>
              </select>
              <p class="text-[11px] text-amber-900 mt-1.5 font-medium">Define qué pantalla aparecerá en la Etapa 6 (Costos y Precios).</p>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50/50 border border-amber-200/80">
              <label for="selRegimen" class="block text-xs font-bold text-slate-800 mb-1">8. Régimen Fiscal Propuesto</label>
              <select id="selRegimen" onchange="syncStateFromInputs()" class="w-full px-3 py-2 rounded-lg border border-amber-300 bg-white text-xs sm:text-sm font-medium focus:outline-none focus:border-blue-600">
                <option value="" disabled selected>Selecciona un régimen...</option>
                <option value="Persona Moral">Persona Moral (30% ISR)</option>
                <option value="Persona Física (Actividad Empresarial)">Persona Física Act. Empresarial (30% ISR)</option>
                <option value="RESICO (Persona Física)">RESICO Persona Física (2% ISR)</option>
                <option value="Etapa Semilla / Exento">Etapa Semilla / Exento (0% ISR)</option>
              </select>
              <p id="hintRegimen" class="text-[11px] text-amber-900 mt-1.5 font-medium"></p>
            </div>

            <div class="p-3.5 rounded-xl bg-amber-50/50 border border-amber-200/80 md:col-span-2">
              <label for="selNomina" class="block text-xs font-bold text-slate-800 mb-1">9. ¿Tendrás Empleados Formales en Nómina?</label>
              <select id="selNomina" onchange="syncStateFromInputs()" class="w-full px-3 py-2 rounded-lg border border-amber-300 bg-white text-xs sm:text-sm font-medium focus:outline-none focus:border-blue-600">
                <option value="" disabled selected>Selecciona una opción...</option>
                <option value="Sí">Sí (Activa 30% de carga patronal sobre sueldos fijos y 10% de PTU)</option>
                <option value="No">No (Sin carga patronal ni PTU)</option>
              </select>
              <p id="hintNomina" class="text-[11px] text-amber-900 mt-1.5 font-medium"></p>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
            <button type="button" onclick="goToStage(1)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
              ← Anterior (Identidad)
            </button>
            <button type="button" onclick="validarEtapa2()" class="px-6 py-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow-sm transition">
              Siguiente: Supuestos Financieros →
            </button>
          </div>
        </section>

        <!-- STAGE 3: SUPUESTOS FINANCIEROS, TASAS E IMPUESTOS -->
        <section id="stage3" class="hidden bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Etapa 3 de 8 • RF-03 (CU03)</span>
              <h2 class="text-xl font-bold text-slate-900 mt-0.5">Supuestos Financieros, Tasas y Vida Útil</h2>
            </div>
            <button type="button" onclick="applySuggestedParameters()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 transition">
              Aplicar TMAR y Vida Útil Sugeridas
            </button>
          </div>

          <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <div class="flex items-center justify-between">
                <label for="inpCapPropioPct" class="text-xs font-bold text-slate-800">1. % de Capital Propio (Aportación Socios)</label>
                <span class="text-xs font-extrabold text-emerald-700" id="lblCapPropioPctVal">7.0%</span>
              </div>
              <input id="inpCapPropioPct" type="number" step="0.5" min="0" max="100" oninput="syncStateFromInputs()" class="mt-2 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              <p class="text-[11px] text-slate-500 mt-1">El resto (<span id="lblDeudaPctVal">93.0%</span>) se financiará con deuda/crédito.</p>
            </div>

            <div class="p-4 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <div class="flex items-center justify-between">
                <label for="inpTMAR" class="text-xs font-bold text-slate-800">2. Rendimiento Esperado Socios - TMAR (%)</label>
                <span class="text-[11px] font-semibold text-blue-700" id="lblTMARSugerida">Sugerida: 15.0%</span>
              </div>
              <input id="inpTMAR" type="number" step="0.5" min="0" max="100" oninput="syncStateFromInputs()" class="mt-2 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              <p class="text-[11px] text-slate-500 mt-1">Tasa Mínima Aceptable de Rendimiento del capital propio.</p>
            </div>

            <div class="p-4 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <label for="inpTasaPrestamo" class="block text-xs font-bold text-slate-800">3. Tasa de Interés Anual del Préstamo (%)</label>
              <input id="inpTasaPrestamo" type="number" step="0.5" min="0" max="100" oninput="syncStateFromInputs()" class="mt-2 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              <p class="text-[11px] text-slate-500 mt-1">Costo anual del crédito bancario (0% si no hay deuda).</p>
            </div>

            <div class="p-4 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <label for="inpInflacion" class="block text-xs font-bold text-slate-800">4. Inflación Anual Estimada de Costos (%)</label>
              <input id="inpInflacion" type="number" step="0.5" min="0" max="100" oninput="syncStateFromInputs()" class="mt-2 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              <p class="text-[11px] text-slate-500 mt-1">Incremento anual aplicado a costos variables y gastos fijos (Año 2 a 5).</p>
            </div>

            <div class="p-4 rounded-xl bg-emerald-50/40 border border-emerald-200 md:col-span-2">
              <div class="flex items-center justify-between">
                <label for="inpVidaUtil" class="text-xs font-bold text-slate-800">5. Vida Útil de Activos Fijos (Años para Depreciación)</label>
                <span class="text-[11px] font-semibold text-blue-700" id="lblVidaUtilSugerida">Sugerida por Giro: 3 años</span>
              </div>
              <input id="inpVidaUtil" type="number" step="1" min="1" max="20" oninput="syncStateFromInputs()" class="mt-2 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              <p class="text-[11px] text-slate-500 mt-1">Divide la suma de activos fijos tangibles para calcular la depreciación anual lineal.</p>
            </div>
          </div>

          <div class="mt-5 p-4 rounded-2xl bg-slate-100 border border-slate-200">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Parámetros Vinculados Automáticamente (Hoja 1)</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
              <div class="p-2.5 rounded-xl bg-white border border-slate-200">
                <div class="text-slate-500">Costo Capital (CCPP)</div>
                <div class="text-base font-extrabold text-blue-800 mt-0.5" id="calcCCPP">8.14%</div>
              </div>
              <div class="p-2.5 rounded-xl bg-white border border-slate-200">
                <div class="text-slate-500">Crecimiento Aplicado</div>
                <div class="text-base font-extrabold text-emerald-700 mt-0.5" id="calcTasaCrecimiento">15.0%</div>
              </div>
              <div class="p-2.5 rounded-xl bg-white border border-slate-200">
                <div class="text-slate-500">Tasa ISR / PTU</div>
                <div class="text-base font-extrabold text-slate-800 mt-0.5" id="calcISR_PTU">30% / 10%</div>
              </div>
              <div class="p-2.5 rounded-xl bg-white border border-slate-200">
                <div class="text-slate-500">Escenarios (Pes / Con / Opt)</div>
                <div class="text-xs font-bold text-slate-700 mt-1" id="calcTresTasas">-8% / 15% / 28%</div>
              </div>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
            <button type="button" onclick="goToStage(2)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
              ← Anterior (Perfil)
            </button>
            <button type="button" onclick="goToStage(4)" class="px-6 py-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow-sm transition">
              Siguiente: Activos Fijos y Diferidos →
            </button>
          </div>
        </section>

        <!-- STAGE 4: ACTIVOS FIJOS, DIFERIDOS Y CAPITAL DE TRABAJO -->
        <section id="stage4" class="hidden bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Etapa 4 de 8 • RF-04 (CU04)</span>
              <h2 class="text-xl font-bold text-slate-900 mt-0.5">Inversión en Activos Fijos, Diferidos y Reserva</h2>
            </div>
            <button type="button" onclick="addAssetRow()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 transition">
              + Agregar Partida de Inversión
            </button>
          </div>

          <p class="text-xs text-slate-500 mt-3 mb-4">
            Captura el concepto, cantidad y costo unitario de cada activo. El sistema multiplica <code>Cantidad × Costo Unitario</code> y agrupa los subtotales depreciables e intangibles.
          </p>

          <div class="overflow-x-auto border border-slate-200 rounded-xl">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-800 text-white">
                  <th class="py-2.5 px-3 font-semibold">Categoría de Inversión</th>
                  <th class="py-2.5 px-3 font-semibold">Concepto / Artículo (Editable)</th>
                  <th class="py-2.5 px-2 font-semibold text-right w-20">Cant.</th>
                  <th class="py-2.5 px-3 font-semibold text-right w-28">Costo Unit. ($)</th>
                  <th class="py-2.5 px-3 font-semibold text-right w-28">Costo Total ($)</th>
                  <th class="py-2.5 px-2 font-semibold text-center w-10"></th>
                </tr>
              </thead>
              <tbody id="tbodyAssets" class="divide-y divide-slate-200 bg-white">
                <!-- Populated dynamically by renderAssetsTable() -->
              </tbody>
            </table>
          </div>

          <div class="mt-5 p-4 rounded-xl bg-blue-50/60 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
              <div class="text-xs font-bold text-blue-950">3. Capital de Trabajo — Efectivo de Reserva Operativa</div>
              <p class="text-[11px] text-blue-800 mt-0.5">
                Multiplica los meses de reserva por los <strong>Costos Fijos Mensuales</strong> (<span id="lblCFMensualInStage4">$25,000</span>) que confirmarás en la siguiente página.
              </p>
            </div>
            <div class="flex items-center gap-3 self-end sm:self-center">
              <div>
                <label for="inpMesesCapTrabajo" class="block text-[10px] font-bold uppercase text-blue-800">Meses Reserva</label>
                <input id="inpMesesCapTrabajo" type="number" min="0" max="24" step="1" oninput="syncStateFromInputs()" class="w-20 px-2.5 py-1.5 rounded-lg border border-blue-300 bg-white text-sm font-bold text-right" />
              </div>
              <div class="text-right">
                <div class="text-[10px] font-bold uppercase text-blue-800">Reserva Calculada</div>
                <div class="text-base font-extrabold text-blue-900" id="lblCapTrabajoMontoStage4">$75,000</div>
              </div>
            </div>
          </div>

          <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-slate-100 border border-slate-200">
              <div class="text-slate-500">Suma Activos Fijos (Depreciables)</div>
              <div class="text-base font-extrabold text-slate-900 mt-0.5" id="lblSubtotalFijo">$92,500</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-100 border border-slate-200">
              <div class="text-slate-500">Suma Activos Diferidos (Intangibles)</div>
              <div class="text-base font-extrabold text-slate-900 mt-0.5" id="lblSubtotalDiferido">$14,500</div>
            </div>
            <div class="p-3 rounded-xl bg-indigo-50 border border-indigo-200">
              <div class="text-indigo-800 font-semibold">Inversión Inicial Total (con Reserva)</div>
              <div class="text-base font-extrabold text-indigo-950 mt-0.5" id="lblTotalInversionStage4">$182,000</div>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
            <button type="button" onclick="goToStage(3)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
              ← Anterior (Supuestos)
            </button>
            <button type="button" onclick="goToStage(5)" class="px-6 py-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow-sm transition">
              Siguiente: Gastos Fijos Mensuales →
            </button>
          </div>
        </section>

        <!-- STAGE 5: GASTOS FIJOS OPERATIVOS MENSUALES -->
        <section id="stage5" class="hidden bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Etapa 5 de 8 • RF-05 (CU05)</span>
              <h2 class="text-xl font-bold text-slate-900 mt-0.5">Gastos Fijos Operativos Mensuales</h2>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
              Evita subestimar mano de obra y servicios (N-03)
            </span>
          </div>

          <div id="alertSubestimacionGastos" class="hidden mt-4 p-3.5 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-xs flex items-start gap-2.5">
            <span class="font-extrabold text-base leading-none">⚠️</span>
            <div>
              <strong>Alerta de subestimación de egresos (RF-11):</strong> Detectamos que los sueldos internos o los servicios básicos (luz, agua, internet) están en <strong>$0</strong>. Recuerda asignar un sueldo al equipo emprendedor y costear los servicios básicos.
            </div>
          </div>

          <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <label for="inpGastoRenta" class="block text-xs font-bold text-slate-800">1. Renta de local / Oficina / Coworking ($/mes)</label>
              <input id="inpGastoRenta" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
            </div>

            <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <label for="inpGastoNominaVentas" class="block text-xs font-bold text-slate-800">2. Nómina de Ventas — Sueldo base mensual ($/mes)</label>
              <input id="inpGastoNominaVentas" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
            </div>

            <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <label for="inpGastoSueldosAdmin" class="block text-xs font-bold text-slate-800">3. Sueldos Administrativos Internos Fijos ($/mes)</label>
              <input id="inpGastoSueldosAdmin" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
            </div>

            <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <label for="inpGastoContabilidad" class="block text-xs font-bold text-slate-800">4. Sueldos Admin. Externos / Contabilidad ($/mes)</label>
              <input id="inpGastoContabilidad" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
            </div>

            <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <label for="inpGastoServicios" class="block text-xs font-bold text-slate-800">5. Servicios: Luz, Agua, Internet, Telefonía ($/mes)</label>
              <input id="inpGastoServicios" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
            </div>

            <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
              <label for="inpGastoMarketing" class="block text-xs font-bold text-slate-800">6. Publicidad / Marketing Digital ($/mes)</label>
              <input id="inpGastoMarketing" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
            </div>

            <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200 sm:col-span-2">
              <label for="inpGastoMantenimiento" class="block text-xs font-bold text-slate-800">7. Otros Insumos Fijos / Mantenimiento ($/mes)</label>
              <input id="inpGastoMantenimiento" type="number" min="0" step="100" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
            </div>
          </div>

          <div class="mt-5 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-slate-100 border border-slate-200">
              <div class="text-slate-500">Costos Fijos Mensuales</div>
              <div class="text-base font-extrabold text-slate-900 mt-0.5" id="lblCostosFijosMes">$25,000</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-100 border border-slate-200">
              <div class="text-slate-500">Costos Fijos Anuales Base</div>
              <div class="text-base font-extrabold text-slate-900 mt-0.5" id="lblCostosFijosAnualBase">$300,000</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-100 border border-slate-200">
              <div class="text-slate-500">Carga Patronal Anual (30%)</div>
              <div class="text-base font-extrabold text-amber-800 mt-0.5" id="lblCargaPatronalAnual">$50,400</div>
            </div>
            <div class="p-3 rounded-xl bg-blue-50 border border-blue-200">
              <div class="text-blue-900 font-semibold">Total Costos Fijos Anuales</div>
              <div class="text-base font-extrabold text-blue-950 mt-0.5" id="lblTotalCostosFijosAnuales">$350,400</div>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
            <button type="button" onclick="goToStage(4)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
              ← Anterior (Activos)
            </button>
            <button type="button" onclick="goToStage(6)" class="px-6 py-3 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow-sm transition">
              Siguiente: Costos y Precios de Venta →
            </button>
          </div>
        </section>

        <!-- STAGE 6: COSTOS Y PRECIOS CONDICIONALES (3A: 1 Producto OR 3B: Catálogo) -->
        <section id="stage6" class="hidden bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-slate-200 step-transition">
          <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Etapa 6 de 8 • RF-06 (CU06)</span>
              <h2 class="text-xl font-bold text-slate-900 mt-0.5" id="titleStage6">Costos Variables, Precios y Volumen de Ventas</h2>
            </div>
            <div class="inline-flex rounded-xl p-1 bg-slate-100 border border-slate-200">
              <button type="button" id="btnSwitchModSingle" onclick="switchModalidadCosteo('single')" class="px-3 py-1 rounded-lg text-xs font-bold transition">
              6.1 Un Producto
              </button>
              <button type="button" id="btnSwitchModCatalog" onclick="switchModalidadCosteo('catalog')" class="px-3 py-1 rounded-lg text-xs font-bold transition">
              6.2 Catálogo (Varios)
              </button>
            </div>
          </div>

          <div id="alertMargenNegativo" class="hidden mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 text-xs flex items-start gap-2.5">
            <span class="font-extrabold text-base leading-none">⛔</span>
            <div>
              <strong>Inconsistencia Financiera Detectada (RF-11):</strong> El Precio de Venta Unitario es menor o igual al Costo Variable Unitario. Ajusta tus precios o costos para tener un margen de contribución positivo.
            </div>
          </div>

          <!-- CONDITIONAL VIEW 3A: UN SOLO PRODUCTO -->
          <div id="viewCosteoSingle" class="mt-5 space-y-4">
            <p class="text-xs text-slate-500">
              Modalidad 6.1: <strong>Costo y Precio (1 Producto)</strong>. Ingresa el desglose de costos variables por unidad, el precio de venta y el volumen anual estimado.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
                <label for="inpMP1" class="block text-xs font-bold text-slate-800">1. Materia prima / Insumo 1 (por unidad $)</label>
                <input id="inpMP1" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              </div>
              <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
                <label for="inpMP2" class="block text-xs font-bold text-slate-800">2. Materia prima / Insumo 2 (por unidad $)</label>
                <input id="inpMP2" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              </div>
              <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
                <label for="inpEmpaque" class="block text-xs font-bold text-slate-800">3. Empaque / Embalaje (por unidad $)</label>
                <input id="inpEmpaque" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              </div>
              <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
                <label for="inpComision" class="block text-xs font-bold text-slate-800">4. Comisión por venta / Envío unitario ($)</label>
                <input id="inpComision" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              </div>
              <div class="p-3.5 rounded-xl bg-emerald-50/40 border border-emerald-200">
                <label for="inpManoObraDir" class="block text-xs font-bold text-slate-800">5. Mano de obra directa (por unidad $)</label>
                <input id="inpManoObraDir" type="number" min="0" step="1" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-emerald-300 bg-white text-sm font-semibold" />
              </div>
              <div class="p-3.5 rounded-xl bg-slate-100 border border-slate-300 flex flex-col justify-center">
                <span class="text-xs font-bold text-slate-600">Costo Variable Unitario Calculado ($)</span>
                <span class="text-xl font-extrabold text-slate-900 mt-1" id="lblSingleCostoVar">$250.00</span>
              </div>
              <div class="p-4 rounded-xl bg-blue-50/60 border border-blue-300">
                <label for="inpSinglePrecio" class="block text-xs font-bold text-blue-950">6. Precio de Venta Unitario (1 Producto) ($)</label>
                <input id="inpSinglePrecio" type="number" min="0" step="5" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-blue-400 bg-white text-base font-bold text-blue-900" />
              </div>
              <div class="p-4 rounded-xl bg-blue-50/60 border border-blue-300">
                <label for="inpSingleVolumenAnual" class="block text-xs font-bold text-blue-950">7. Volumen de Ventas Anual (Unidades Año 1)</label>
                <input id="inpSingleVolumenAnual" type="number" min="1" step="10" oninput="syncStateFromInputs()" class="mt-1.5 w-full px-3 py-2 rounded-lg border border-blue-400 bg-white text-base font-bold text-blue-900" />
              </div>
            </div>
          </div>

          <!-- CONDITIONAL VIEW 3B: CATÁLOGO (VARIOS PRODUCTOS) -->
          <div id="viewCosteoCatalog" class="hidden mt-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <p class="text-xs text-slate-500">
                Modalidad 6.2: <strong>Catálogo (Varios Productos)</strong>. El sistema calcula automáticamente el promedio ponderado de costos y precios según las unidades vendidas al mes.
              </p>
              <button type="button" onclick="addCatalogItem()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200">
                + Añadir Producto/Paquete
              </button>
            </div>

            <div class="overflow-x-auto border border-slate-200 rounded-xl">
              <table class="w-full text-left border-collapse text-xs">
                <thead>
                  <tr class="bg-slate-800 text-white">
                    <th class="py-2.5 px-3 font-semibold">Paquete / Producto / Servicio</th>
                    <th class="py-2.5 px-3 font-semibold text-right w-32">Costo Unit. ($)</th>
                    <th class="py-2.5 px-3 font-semibold text-right w-32">Precio Público ($)</th>
                    <th class="py-2.5 px-3 font-semibold text-right w-32">Ventas/Mes (Unid)</th>
                    <th class="py-2.5 px-3 font-semibold text-right w-28">% Participación</th>
                    <th class="py-2.5 px-2 font-semibold text-center w-10"></th>
                  </tr>
                </thead>
                <tbody id="tbodyCatalog" class="divide-y divide-slate-200 bg-white">
                  <!-- Populated dynamically by renderCatalogTable() -->
                </tbody>
              </table>
            </div>
          </div>

          <div class="mt-5 p-4 rounded-2xl bg-indigo-50/70 border border-indigo-200 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div>
              <div class="text-indigo-800 font-medium">Precio Unitario Aplicado</div>
              <div class="text-base font-extrabold text-indigo-950 mt-0.5" id="lblPrecioAplicado">$509.38</div>
            </div>
            <div>
              <div class="text-indigo-800 font-medium">Costo Variable Aplicado</div>
              <div class="text-base font-extrabold text-indigo-950 mt-0.5" id="lblCostoVarAplicado">$237.81</div>
            </div>
            <div>
              <div class="text-indigo-800 font-medium">Volumen Anual Aplicado</div>
              <div class="text-base font-extrabold text-indigo-950 mt-0.5" id="lblVolumenAnualAplicado">1,920 unid.</div>
            </div>
            <div>
              <div class="text-indigo-800 font-semibold">Ventas Esperadas Año 1</div>
              <div class="text-base font-extrabold text-emerald-700 mt-0.5" id="lblVentasAnio1">$978,000</div>
            </div>
          </div>

          <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
            <button type="button" onclick="goToStage(5)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
              ← Anterior (Gastos Fijos)
            </button>
            <button type="button" onclick="goToStage(7)" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-md transition">
              Ver Resultados Financieros (Hoja 3) →
            </button>
          </div>
        </section>

        <!-- STAGE 7: PÁGINA DE RESULTADOS FINANCIEROS Y DICTAMEN (Hoja 3 Tablas) -->
        <section id="stage7" class="hidden space-y-6 step-transition">
          <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
              <div>
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Etapa 7 de 8 • RF-08 a RF-13 (Hoja 3)</span>
                <h2 class="text-xl font-bold text-slate-900 mt-0.5">Proyección a 5 Años y Evaluación Financiera</h2>
                <p id="lblHeaderProjectSummary" class="text-xs text-slate-500 mt-1"></p>
              </div>
              <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl border border-slate-200">
                <button type="button" id="btnScenPes" onclick="changeScenarioQuick('Pesimista')" class="px-3 py-1.5 rounded-lg text-xs font-bold transition">Pesimista</button>
                <button type="button" id="btnScenCon" onclick="changeScenarioQuick('Conservador')" class="px-3 py-1.5 rounded-lg text-xs font-bold transition">Conservador</button>
                <button type="button" id="btnScenOpt" onclick="changeScenarioQuick('Optimista')" class="px-3 py-1.5 rounded-lg text-xs font-bold transition">Optimista</button>
              </div>
            </div>

            <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-3">
              <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <div class="text-[11px] font-bold uppercase text-slate-500">Inversión Inicial Total</div>
                <div class="text-xl font-extrabold text-slate-900 mt-1" id="kpiInversion">$182,000</div>
              </div>
              <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
                <div class="text-[11px] font-bold uppercase text-blue-800">Valor Presente Neto (VPN)</div>
                <div class="text-xl font-extrabold text-blue-950 mt-1" id="kpiVPN">$513,292</div>
              </div>
              <div class="p-4 rounded-2xl bg-indigo-50/70 border border-indigo-200">
                <div class="text-[11px] font-bold uppercase text-indigo-800">Tasa Interna Retorno (TIR)</div>
                <div class="text-xl font-extrabold text-indigo-950 mt-1" id="kpiTIR">76.04%</div>
              </div>
              <div id="cardDictamen" class="p-4 rounded-2xl bg-emerald-100 border border-emerald-300">
                <div class="text-[11px] font-bold uppercase text-emerald-900">Dictamen de Viabilidad</div>
                <div class="text-lg font-extrabold text-emerald-950 mt-1" id="kpiDictamen">VIABLE (VPN &gt; 0)</div>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h3 class="text-sm font-bold text-slate-900 mb-3">1. Estado de Resultados Proyectado (Año 0 a Año 5)</h3>
            <div class="overflow-x-auto border border-slate-200 rounded-xl">
              <table class="w-full text-left border-collapse text-xs">
                <thead>
                  <tr class="bg-slate-800 text-white">
                    <th class="py-2.5 px-3 font-semibold">Concepto</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 0</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 1</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 2</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 3</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 4</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 5</th>
                  </tr>
                </thead>
                <tbody id="tbodyEstadoResultados" class="divide-y divide-slate-200"></tbody>
              </table>
            </div>
          </div>

          <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h3 class="text-sm font-bold text-slate-900 mb-3">2. Construcción de Flujo Neto de Efectivo (FNE y Acumulado)</h3>
            <div class="overflow-x-auto border border-slate-200 rounded-xl">
              <table class="w-full text-left border-collapse text-xs">
                <thead>
                  <tr class="bg-slate-800 text-white">
                    <th class="py-2.5 px-3 font-semibold">Concepto de Flujo</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 0</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 1</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 2</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 3</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 4</th>
                    <th class="py-2.5 px-2.5 font-semibold text-right">Año 5</th>
                  </tr>
                </thead>
                <tbody id="tbodyFlujoEfectivo" class="divide-y divide-slate-200"></tbody>
              </table>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-5">
              <div>
                <h3 class="text-sm font-bold text-slate-900 mb-2.5">3. Indicadores de Evaluación Financiera</h3>
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                  <table class="w-full text-xs">
                    <tbody id="tbodyIndicadores" class="divide-y divide-slate-200"></tbody>
                  </table>
                </div>
              </div>

              <div>
                <h3 class="text-sm font-bold text-slate-900 mb-2.5">5. Balance General Inicial (Año 0 — Cuadre Contable)</h3>
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                  <table class="w-full text-xs">
                    <tbody id="tbodyBalanceInicial" class="divide-y divide-slate-200"></tbody>
                  </table>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between">
              <div>
                <h3 class="text-sm font-bold text-slate-900 mb-2.5">4. Punto de Equilibrio (Escenarios Año 1)</h3>
                <p class="text-xs text-slate-500 mb-3">Muestra el volumen de unidades, ventas totales y costos totales desde el arranque (0%) hasta el doble de la meta de equilibrio (200%).</p>
                <div class="overflow-x-auto border border-slate-200 rounded-xl">
                  <table class="w-full text-left border-collapse text-xs">
                    <thead>
                      <tr class="bg-slate-800 text-white">
                        <th class="py-2 px-2.5 font-semibold">Escenario PE</th>
                        <th class="py-2 px-2.5 font-semibold text-right">Unidades/Año</th>
                        <th class="py-2 px-2.5 font-semibold text-right">Ventas ($)</th>
                        <th class="py-2 px-2.5 font-semibold text-right">Costos ($)</th>
                      </tr>
                    </thead>
                    <tbody id="tbodyPuntoEquilibrio" class="divide-y divide-slate-200"></tbody>
                  </table>
                </div>
              </div>

              <div id="boxInterpretacion" class="mt-4 p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-xs text-slate-800 leading-relaxed">
              </div>
            </div>
          </div>

          <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex items-center justify-between">
            <button type="button" onclick="goToStage(6)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
              ← Anterior (Costos y Precios)
            </button>
            <button type="button" onclick="goToStage(8)" class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-md transition">
              Ir a Página de Gráficas y Comparativa →
            </button>
          </div>
        </section>

        <!-- STAGE 8: PÁGINA DE GRÁFICAS Y COMPARATIVA DE ESCENARIOS -->
        <section id="stage8" class="hidden space-y-6 step-transition">
          <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
              <div>
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-700">Etapa 8 de 8 • RF-14 (CU14)</span>
                <h2 class="text-xl font-bold text-slate-900 mt-0.5">Visualización Gráfica y Comparativa de Escenarios</h2>
              </div>
              <div class="flex items-center gap-1.5 bg-slate-100 p-1 rounded-xl border border-slate-200">
                <button type="button" id="btnChartScenPes" onclick="changeScenarioQuick('Pesimista')" class="px-3 py-1.5 rounded-lg text-xs font-bold transition">Pesimista</button>
                <button type="button" id="btnChartScenCon" onclick="changeScenarioQuick('Conservador')" class="px-3 py-1.5 rounded-lg text-xs font-bold transition">Conservador</button>
                <button type="button" id="btnChartScenOpt" onclick="changeScenarioQuick('Optimista')" class="px-3 py-1.5 rounded-lg text-xs font-bold transition">Optimista</button>
              </div>
            </div>

            <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">1. Ingresos vs. Costos Totales y Utilidad Neta (Años 1–5)</h3>
                <div class="relative h-72">
                  <canvas id="chartIngresosCostos"></canvas>
                </div>
              </div>

              <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">2. Flujo de Efectivo Acumulado y Recuperación (Años 0–5)</h3>
                <div class="relative h-72">
                  <canvas id="chartFlujoAcumulado"></canvas>
                </div>
              </div>

              <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">3. Gráfica del Punto de Equilibrio (Año 1: 0% a 200%)</h3>
                <div class="relative h-72">
                  <canvas id="chartPuntoEquilibrio"></canvas>
                </div>
              </div>

              <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">4. Comparativa de VPN por Escenario (Pes / Con / Opt)</h3>
                <div class="relative h-72">
                  <canvas id="chartComparativaEscenarios"></canvas>
                </div>
              </div>
            </div>
          </div>

          <!-- BOTONES INFERIORES ACTUALIZADOS CON EL GUARDADO BD -->
          <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <button type="button" onclick="goToStage(7)" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
              ← Volver a Tablas de Resultados
            </button>
            <div class="flex gap-2">
              <button type="button" onclick="goToStage(1)" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                Editar Datos
              </button>
              <button type="button" onclick="guardarProyectoBD()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                Guardar Evaluación Definitiva
              </button>
            </div>
          </div>
        </section>