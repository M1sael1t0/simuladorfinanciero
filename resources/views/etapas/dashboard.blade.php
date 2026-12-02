      <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200">
          <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
              <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700">Dashboard Interactivo en Vivo</span>
              <h3 class="text-sm font-bold text-slate-900" id="dashContextTitle">Resumen en Tiempo Real</h3>
            </div>
            <span id="dashViabilidadPill" class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-800">
              VIABLE
            </span>
          </div>

          <p class="text-[11px] text-slate-500 mt-2">
            Toca cualquier tarjeta de este dashboard para saltar o regresar directamente a esa sección.
          </p>

          <div id="dashStageFocusBox" class="mt-3 p-3.5 rounded-xl bg-gradient-to-br from-blue-900 to-indigo-800 text-white shadow-sm">
            <div class="flex items-center justify-between">
              <div class="text-[10px] font-bold uppercase tracking-wider text-blue-200" id="dashFocusStepLabel">Etapa Actual</div>
              <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-white/15 text-white" id="dashProgressPct">12%</span>
            </div>
            <div class="text-sm font-bold mt-0.5" id="dashFocusTitle">Identidad del Proyecto</div>
            <div class="text-xs text-blue-100 mt-1" id="dashFocusDetail">Configurando datos iniciales...</div>
            <div class="mt-2.5 w-full bg-blue-950/60 h-1.5 rounded-full overflow-hidden">
              <div id="dashProgressBar" class="bg-emerald-400 h-full transition-all duration-300" style="width: 12.5%"></div>
            </div>
            <div id="dashDynamicWidget" class="mt-3 pt-2.5 border-t border-white/15 text-[11px] text-blue-100"></div>
          </div>

          <div class="mt-3 space-y-2 text-xs">
            <button type="button" onclick="goToStage(1)" class="w-full p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition flex items-center justify-between text-left">
              <div>
                <div class="font-bold text-slate-800">1. Empresa y Equipo</div>
                <div class="text-[11px] text-slate-500 truncate max-w-[180px]" id="dashCard1Sub">Sin capturar</div>
              </div>
              <span class="text-[11px] font-bold text-blue-700">Editar →</span>
            </button>

            <button type="button" onclick="goToStage(2)" class="w-full p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition flex items-center justify-between text-left">
              <div>
                <div class="font-bold text-slate-800">2. Perfil y Escenario</div>
                <div class="text-[11px] text-slate-500 truncate max-w-[180px]" id="dashCard2Sub">Conservador</div>
              </div>
              <span class="text-[11px] font-bold text-blue-700" id="dashCard2Badge">+15%</span>
            </button>

            <button type="button" onclick="goToStage(3)" class="w-full p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition flex items-center justify-between text-left">
              <div>
                <div class="font-bold text-slate-800">3. Tasas y CCPP</div>
                <div class="text-[11px] text-slate-500" id="dashCard3Sub">Cap. Propio 7% | Deuda 93%</div>
              </div>
              <span class="text-[11px] font-bold text-indigo-700" id="dashCard3Badge">CCPP 8.14%</span>
            </button>

            <button type="button" onclick="goToStage(4)" class="w-full p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition flex items-center justify-between text-left">
              <div>
                <div class="font-bold text-slate-800">4. Inversión Inicial Total</div>
                <div class="text-[11px] text-slate-500" id="dashCard4Sub">Fijo + Diferido + Reserva</div>
              </div>
              <span class="text-[11px] font-extrabold text-slate-900" id="dashCard4Badge">$182,000</span>
            </button>

            <button type="button" onclick="goToStage(5)" class="w-full p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition flex items-center justify-between text-left">
              <div>
                <div class="font-bold text-slate-800">5. Gastos Fijos Anuales</div>
                <div class="text-[11px] text-slate-500" id="dashCard5Sub">Incluye carga patronal</div>
              </div>
              <span class="text-[11px] font-extrabold text-slate-900" id="dashCard5Badge">$350,400</span>
            </button>

            <button type="button" onclick="goToStage(6)" class="w-full p-2.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/40 transition flex items-center justify-between text-left">
              <div>
                <div class="font-bold text-slate-800">6. Ventas Esperadas Año 1</div>
                <div class="text-[11px] text-slate-500" id="dashCard6Sub">Precio $509.38 | Costo $237.81</div>
              </div>
              <span class="text-[11px] font-extrabold text-emerald-700" id="dashCard6Badge">$978,000</span>
            </button>
          </div>

          <div class="mt-4 pt-3 border-t border-slate-200 grid grid-cols-2 gap-2.5 text-xs">
            <button type="button" onclick="goToStage(7)" class="p-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200 text-left transition">
              <div class="text-[10px] font-bold uppercase text-slate-500">VPN (VAN)</div>
              <div class="text-sm font-extrabold text-blue-900 mt-0.5" id="dashLiveVPN">$513,292</div>
            </button>
            <button type="button" onclick="goToStage(7)" class="p-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200 text-left transition">
              <div class="text-[10px] font-bold uppercase text-slate-500">TIR Anual</div>
              <div class="text-sm font-extrabold text-indigo-900 mt-0.5" id="dashLiveTIR">76.04%</div>
            </button>
            <button type="button" onclick="goToStage(7)" class="p-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200 text-left transition">
              <div class="text-[10px] font-bold uppercase text-slate-500">Punto Equilibrio</div>
              <div class="text-xs font-extrabold text-slate-800 mt-0.5" id="dashLivePE">1,290 unid.</div>
            </button>
            <button type="button" onclick="goToStage(8)" class="p-2.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-left transition">
              <div class="text-[10px] font-bold uppercase text-indigo-800">Gráficas</div>
              <div class="text-xs font-extrabold text-indigo-950 mt-0.5">Ver 4 Curvas →</div>
            </button>
          </div>
        </div>
      </aside>