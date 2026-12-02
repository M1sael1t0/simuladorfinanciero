// ==========================================
// CLASE CONTROLADOR UI: SimuladorUI
// Maneja renderizado, validaciones cruzadas (RN) y eventos
// ==========================================
class SimuladorUI {
  constructor() {
    // Conecta con los otros dos archivos (Asegúrate de que SimuladorData y MotorFinanciero también tengan su código completo)
    this.data = new SimuladorData();
    this.motor = new MotorFinanciero(this.data);
    this.currentStage = 0;
    this.currentSubStep1 = 1;
    this.toastTimer = null;
    this.charts = { ingresos: null, flujo: null, equilibrio: null, escenarios: null };

    this.fmtCurrency = (val, decimals = 0) => {
      if (!isFinite(val)) return "$0";
      return new Intl.NumberFormat("es-MX", {
        style: "currency",
        currency: "MXN",
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
      }).format(val);
    };

    this.fmtNumber = (val, decimals = 0) => {
      if (!isFinite(val)) return "0";
      return new Intl.NumberFormat("es-MX", {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
      }).format(val);
    };

    this.fmtPct = (val, decimals = 2) => {
      if (!isFinite(val)) return "0.00%";
      return (val * 100).toFixed(decimals) + "%";
    };

    this.inicializar();
  }

  inicializar() {
    this.populateCatalogSelects();
    this.loadInputsFromState();
    this.refreshAllUI();
  }

  iniciarWizard(useDemo = false) {
    this.cambiarEtapa(1);
  }

 /* cambiarEtapa(stageNum) {
    this.currentStage = stageNum;
    const isHero = stageNum === 0;

    const st0 = document.getElementById("stage0");
    const wiz = document.getElementById("wizardWorkspace");
    const mini = document.getElementById("miniMapBar");
    const btnReset = document.getElementById("btnResetTop");

    if (st0) st0.classList.toggle("hidden", !isHero);
    if (wiz) wiz.classList.toggle("hidden", isHero);
    if (mini) mini.classList.toggle("hidden", isHero);
    if (btnReset) btnReset.style.display = isHero ? "none" : "";

    for (let i = 1; i <= 8; i++) {
      const el = document.getElementById(`stage${i}`);
      if (el) el.classList.toggle("hidden", i !== stageNum);
    }

    if (stageNum === 1) {
      this.setSubStep1(this.currentSubStep1);
    }

    this.refreshAllUI();

    if (stageNum === 8) {
      setTimeout(() => this.renderAllCharts(), 60);
    }
    window.scrollTo({ top: 0, behavior: "smooth" });
  } */

  setSubStep1(subNum) {
    this.currentSubStep1 = subNum;
    for (let s = 1; s <= 3; s++) {
      const view = document.getElementById(`subView1_${s}`);
      const pill = document.getElementById(`pillSub1_${s}`);
      const active = s === subNum;
      if (view) view.classList.toggle("hidden", !active);
      if (pill) {
        pill.className = active
          ? "px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-700 text-white shadow-xs transition"
          : "px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition";
      }
    }
    const focusIds = { 1: "inpNombreEmpresa", 2: "inpNombreEquipo", 3: "inpIntegrantes" };
    const inputEl = document.getElementById(focusIds[subNum]);
    if (inputEl) setTimeout(() => inputEl.focus(), 50);
    this.refreshAllUI();
  }

  handleSubStep1Key(e, subNum) {
    if (e.key === "Enter") {
      e.preventDefault();
      this.advanceSubStep1(subNum);
    }
  }

  advanceSubStep1(subNum) {
    this.sincronizarDesdeInputs();
    if (subNum === 1) {
      if (!this.data.nombreEmpresa.trim()) {
        this.mostrarToast("Por favor ingresa el nombre de la empresa o proyecto antes de continuar.");
        document.getElementById("inpNombreEmpresa")?.focus();
        return;
      }
      this.setSubStep1(2);
    } else if (subNum === 2) {
      if (!this.data.nombreEquipo.trim()) {
        this.mostrarToast("Por favor ingresa el nombre del equipo antes de continuar.");
        document.getElementById("inpNombreEquipo")?.focus();
        return;
      }
      this.setSubStep1(3);
    } else if (subNum === 3) {
      if (!this.data.integrantes.trim()) {
        this.mostrarToast("Registra al menos un integrante del equipo para continuar.");
        document.getElementById("inpIntegrantes")?.focus();
        return;
      }
      this.cambiarEtapa(2);
    }
  }


  // Validación estricta etapa por etapa (Impide avanzar con ceros)
  validarEtapaEspecifica(stageNum) {
    this.sincronizarDesdeInputs();
    const d = this.data;
    const m = this.motor.calcular();

    if (stageNum === 1) {
      if (!d.nombreEmpresa.trim() || !d.nombreEquipo.trim() || !d.integrantes.trim()) {
        this.mostrarToast("Etapa 1 incompleta: Debes registrar el nombre de la empresa, el equipo y los integrantes.");
        return false;
      }
    }

    if (stageNum === 2) {
      const completo = d.categoria && d.giro && d.mercado && d.modeloIngresos && d.necesidad && d.escenario && d.modalidad && d.regimen && d.empleadosNomina;
      if (!completo) {
        this.mostrarToast("Etapa 2 incompleta: Selecciona las 9 opciones del Perfil Estratégico antes de avanzar.");
        return false;
      }
    }

    if (stageNum === 3) {
      if (d.tmarPct <= 0) {
        this.mostrarToast("Etapa 3: La TMAR del inversionista no puede ser 0%. Ingresa una tasa o presiona 'Cargar Valores Sugeridos'.");
        document.getElementById("inpTMAR")?.focus();
        return false;
      }
      if (d.capPropioPct <= 0 && d.tasaPrestamoPct <= 0) {
        this.mostrarToast("Etapa 3: Debes definir un porcentaje de Capital Propio o una Tasa de Préstamo mayor a 0%.");
        document.getElementById("inpCapPropioPct")?.focus();
        return false;
      }
      if (d.capPropioPct < 100 && d.tasaPrestamoPct <= 0) {
        this.mostrarToast("Etapa 3: Si tienes deuda bancaria (Capital Propio menor a 100%), la Tasa de Préstamo debe ser mayor a 0%.");
        document.getElementById("inpTasaPrestamo")?.focus();
        return false;
      }
      if (d.vidaUtilAnios < 1) {
        this.mostrarToast("Etapa 3: La vida útil de los activos debe ser de al menos 1 año.");
        return false;
      }
    }

    if (stageNum === 4) {
      const partidasValidas = d.assets.filter(a => a.concepto.trim() !== "" && Number(a.cant) > 0 && Number(a.costo) > 0);
      if (partidasValidas.length === 0 || (m.sumaActivoFijo + m.sumaActivoDiferido) <= 0) {
        this.mostrarToast("Etapa 4 en cero: Registra al menos un Activo con descripción, cantidad y costo unitario mayor a $0.");
        return false;
      }
    }

    if (stageNum === 5) {
      if (m.costosFijosMensuales <= 0) {
        this.mostrarToast("Etapa 5 en cero: Los gastos fijos mensuales no pueden ser $0. Captura tus gastos operativos.");
        document.getElementById("inpGastoRenta")?.focus();
        return false;
      }
      if (d.empleadosNomina === "Sí" && (d.gastosFijos.nominaVentas + d.gastosFijos.sueldosAdmin) <= 0) {
        this.mostrarToast("Etapa 5: Indicaste que tienes empleados en nómina, pero los sueldos están en $0.");
        document.getElementById("inpGastoNominaVentas")?.focus();
        return false;
      }
    }

    if (stageNum === 6) {
      if (m.precioUnitarioAplicado <= 0 || m.volumenAnualAplicado <= 0) {
        this.mostrarToast("Etapa 6 en cero: Debes ingresar un Precio de Venta y un Volumen de Ventas mayores a 0.");
        return false;
      }
      if (m.costoVariableAplicado <= 0) {
        this.mostrarToast("Etapa 6 en cero: El Costo Variable Unitario no puede ser $0. Registra el costo de tus insumos.");
        return false;
      }
      if (m.precioUnitarioAplicado <= m.costoVariableAplicado) {
        this.mostrarToast("Error Crítico (RN-05): El Precio de Venta debe ser estrictamente mayor al Costo Variable Unitario.");
        return false;
      }
    }

    return true;
  }

  cambiarEtapa(stageNum) {
    // Si intenta avanzar hacia adelante (ej. de Etapa 3 a 4, o saltar en el minimapa),
    // validamos que TODAS las etapas previas estén completas y sin ceros.
    if (stageNum > this.currentStage && stageNum > 1) {
      for (let s = 1; s < stageNum; s++) {
        if (!this.validarEtapaEspecifica(s)) {
          // Si una etapa previa tiene ceros, lo llevamos a esa etapa y bloqueamos el salto
          if (this.currentStage !== s) {
            this.currentStage = s;
            this.mostrarVistaEtapa(s);
          }
          return;
        }
      }
    }

    this.currentStage = stageNum;
    this.mostrarVistaEtapa(stageNum);
  }

  mostrarVistaEtapa(stageNum) {
    const isHero = stageNum === 0;

    const st0 = document.getElementById("stage0");
    const wiz = document.getElementById("wizardWorkspace");
    const mini = document.getElementById("miniMapBar");
    const btnReset = document.getElementById("btnResetTop");

    if (st0) st0.classList.toggle("hidden", !isHero);
    if (wiz) wiz.classList.toggle("hidden", isHero);
    if (mini) mini.classList.toggle("hidden", isHero);
    if (btnReset) btnReset.style.display = isHero ? "none" : "";

    for (let i = 1; i <= 8; i++) {
      const el = document.getElementById(`stage${i}`);
      if (el) el.classList.toggle("hidden", i !== stageNum);
    }

    if (stageNum === 1) {
      this.setSubStep1(this.currentSubStep1);
    }

    this.refreshAllUI();

    if (stageNum === 8) {
      setTimeout(() => this.renderAllCharts(), 60);
    }
    window.scrollTo({ top: 0, behavior: "smooth" });
  }

  validarEtapa2() {
    this.cambiarEtapa(3);
  }

  irAlInicio() {
    this.cerrarModalProyectos();
    this.cerrarModalPerfil();
    this.cambiarEtapa(0);
  }

  isStageValid(id) {
    const d = this.data;
    const m = this.motor.calcular();
    switch(id) {
      case 1:
        return (d.nombreEmpresa || "").trim() !== "" && (d.nombreEquipo || "").trim() !== "" && (d.integrantes || "").trim() !== "";
      case 2:
        return d.categoria !== "" && d.giro !== "" && d.mercado !== "" && d.modeloIngresos !== "" && d.necesidad !== "" && d.escenario !== "" && d.modalidad !== "" && d.regimen !== "" && d.empleadosNomina !== "";
      case 3:
        return d.tmarPct > 0 && (d.capPropioPct >= 100 || d.tasaPrestamoPct > 0) && d.vidaUtilAnios >= 1;
      case 4:
        return (m.sumaActivoFijo + m.sumaActivoDiferido) > 0;
      case 5:
        return m.costosFijosMensuales > 0 && (d.empleadosNomina !== "Sí" || (d.gastosFijos.nominaVentas + d.gastosFijos.sueldosAdmin) > 0);
      case 6:
        return m.precioUnitarioAplicado > 0 && m.costoVariableAplicado > 0 && m.volumenAnualAplicado > 0 && m.precioUnitarioAplicado > m.costoVariableAplicado;
      case 7:
      case 8:
        return this.isStageValid(1) && this.isStageValid(2) && this.isStageValid(3) && this.isStageValid(4) && this.isStageValid(5) && this.isStageValid(6);
      default:
        return false;
    }
  }
/* validarEtapa2() {
    const d = this.data;
    const completo = d.categoria && d.giro && d.mercado && d.modeloIngresos && d.necesidad && d.escenario && d.modalidad && d.regimen && d.empleadosNomina;
    if (!completo) {
      this.mostrarToast("Por favor, selecciona las 9 opciones de clasificación antes de avanzar.");
      return;
    }
    this.cambiarEtapa(3);
  }  */

  aplicarParametrosSugeridos() {
    const m = this.motor.calcular();
    this.data.tmarPct = Math.round(m.necObj.tmar * 1000) / 10;
    this.data.vidaUtilAnios = m.giroObj.vidaUtil;
    this.data.mesesCapTrabajo = m.mercObj.mesesCap;
    this.loadInputsFromState();
    this.refreshAllUI();
    this.mostrarToast("Se aplicaron la TMAR sectorial, Vida Útil y Reserva sugeridas.");
  }

  cambiarEscenarioRapido(scen) {
    this.data.escenario = scen;
    const sel = document.getElementById("selEscenario");
    if (sel) sel.value = scen;
    this.refreshAllUI();
    if (this.currentStage === 8) this.renderAllCharts();
  }

  cambiarModalidadCosteo(modeKey) {
    const nuevaMod = modeKey === 'single' ? 'Un solo Producto' : 'Catalogo (Varios Productos)';
    this.data.modalidad = nuevaMod;
    const sel = document.getElementById("selModalidad");
    if (sel) sel.value = nuevaMod;
    this.refreshAllUI();
  }

  populateCatalogSelects() {
    const optDefault = `<option value="" disabled selected>Selecciona una opción...</option>`;
    const sCat = document.getElementById("selCategoria");
    if (sCat) sCat.innerHTML = optDefault + SimuladorData.CATALOGO_CATEGORIAS.map(c => `<option value="${c.id}">${c.id}</option>`).join("");

    const sGiro = document.getElementById("selGiro");
    if (sGiro) sGiro.innerHTML = optDefault + SimuladorData.CATALOGO_GIROS.map(g => `<option value="${g.id}">${g.id}</option>`).join("");

    const sMerc = document.getElementById("selMercado");
    if (sMerc) sMerc.innerHTML = optDefault + SimuladorData.CATALOGO_MERCADOS.map(m => `<option value="${m.id}">${m.id}</option>`).join("");

    const sModIng = document.getElementById("selModeloIngresos");
    if (sModIng) sModIng.innerHTML = optDefault + SimuladorData.CATALOGO_MODELOS_INGRESO.map(m => `<option value="${m.id}">${m.id}</option>`).join("");

    const sNec = document.getElementById("selNecesidad");
    if (sNec) sNec.innerHTML = optDefault + SimuladorData.CATALOGO_NECESIDADES.map(n => `<option value="${n.id}">${n.id}</option>`).join("");
  }

loadInputsFromState() {
    const setVal = (id, val) => {
      const el = document.getElementById(id);
      if (!el) return;
      // Si el valor es 0 en un campo numérico, lo deja vacío para escribir directo sin borrar el 0
      el.value = (el.type === "number" && (val === 0 || val === "0")) ? "" : (val ?? "");
      if (el.type === "number") el.placeholder = "0";
    };

    setVal("inpNombreEmpresa", this.data.nombreEmpresa);
    setVal("inpNombreEquipo", this.data.nombreEquipo);
    setVal("inpIntegrantes", this.data.integrantes);

    setVal("selCategoria", this.data.categoria);
    setVal("selGiro", this.data.giro);
    setVal("selMercado", this.data.mercado);
    setVal("selModeloIngresos", this.data.modeloIngresos);
    setVal("selNecesidad", this.data.necesidad);
    setVal("selEscenario", this.data.escenario);
    setVal("selModalidad", this.data.modalidad);
    setVal("selRegimen", this.data.regimen);
    setVal("selNomina", this.data.empleadosNomina);

    setVal("inpCapPropioPct", this.data.capPropioPct);
    setVal("inpTMAR", this.data.tmarPct);
    setVal("inpTasaPrestamo", this.data.tasaPrestamoPct);
    setVal("inpInflacion", this.data.inflacionPct);
    setVal("inpVidaUtil", this.data.vidaUtilAnios);
    setVal("inpMesesCapTrabajo", this.data.mesesCapTrabajo);

    setVal("inpGastoRenta", this.data.gastosFijos.renta);
    setVal("inpGastoNominaVentas", this.data.gastosFijos.nominaVentas);
    setVal("inpGastoSueldosAdmin", this.data.gastosFijos.sueldosAdmin);
    setVal("inpGastoContabilidad", this.data.gastosFijos.contabilidad);
    setVal("inpGastoServicios", this.data.gastosFijos.servicios);
    setVal("inpGastoMarketing", this.data.gastosFijos.marketing);
    setVal("inpGastoMantenimiento", this.data.gastosFijos.mantenimiento);

    setVal("inpMP1", this.data.singleProduct.mp1);
    setVal("inpMP2", this.data.singleProduct.mp2);
    setVal("inpEmpaque", this.data.singleProduct.empaque);
    setVal("inpComision", this.data.singleProduct.comision);
    setVal("inpManoObraDir", this.data.singleProduct.manoObra);
    setVal("inpSinglePrecio", this.data.singleProduct.precio);
    setVal("inpSingleVolumenAnual", this.data.singleProduct.volumenAnual);

    this.renderAssetsTable();
    this.renderCatalogTable();
  }

  sincronizarDesdeInputs() {
    const getVal = (id) => document.getElementById(id)?.value || "";
    const getNum = (id) => parseFloat(document.getElementById(id)?.value) || 0;
    const getInt = (id) => parseInt(document.getElementById(id)?.value, 10) || 0;
    // Acota el valor a los mismos rangos que valida GuardarProyectoRequest y corrige el input si se salió
    const acotar = (id, valor, min, max) => {
      const acotado = Math.min(max, Math.max(min, valor));
      const el = document.getElementById(id);
      if (el && acotado !== valor) el.value = acotado;
      return acotado;
    };
    const getNumRango = (id, min, max) => acotar(id, getNum(id), min, max);
    const getIntRango = (id, min, max) => acotar(id, getInt(id), min, max);
    const getMonto = (id) => getNumRango(id, 0, 999999999999);

    this.data.nombreEmpresa = getVal("inpNombreEmpresa");
    this.data.nombreEquipo = getVal("inpNombreEquipo");
    this.data.integrantes = getVal("inpIntegrantes");

    this.data.categoria = getVal("selCategoria");
    this.data.giro = getVal("selGiro");
    this.data.mercado = getVal("selMercado");
    this.data.modeloIngresos = getVal("selModeloIngresos");
    this.data.necesidad = getVal("selNecesidad");
    this.data.escenario = getVal("selEscenario") || "Conservador";
    this.data.modalidad = getVal("selModalidad") || "Un solo Producto";
    this.data.regimen = getVal("selRegimen");
    this.data.empleadosNomina = getVal("selNomina");

    this.data.capPropioPct = getNumRango("inpCapPropioPct", 0, 100);
    this.data.tmarPct = getNumRango("inpTMAR", 0, 1000);
    this.data.tasaPrestamoPct = getNumRango("inpTasaPrestamo", 0, 1000);
    this.data.inflacionPct = getNumRango("inpInflacion", -100, 1000);
    this.data.vidaUtilAnios = Math.max(1, getIntRango("inpVidaUtil", 0, 255) || 1);
    this.data.mesesCapTrabajo = getIntRango("inpMesesCapTrabajo", 0, 255);

    this.data.gastosFijos.renta = getMonto("inpGastoRenta");
    this.data.gastosFijos.nominaVentas = getMonto("inpGastoNominaVentas");
    this.data.gastosFijos.sueldosAdmin = getMonto("inpGastoSueldosAdmin");
    this.data.gastosFijos.contabilidad = getMonto("inpGastoContabilidad");
    this.data.gastosFijos.servicios = getMonto("inpGastoServicios");
    this.data.gastosFijos.marketing = getMonto("inpGastoMarketing");
    this.data.gastosFijos.mantenimiento = getMonto("inpGastoMantenimiento");

    this.data.singleProduct.mp1 = getMonto("inpMP1");
    this.data.singleProduct.mp2 = getMonto("inpMP2");
    this.data.singleProduct.empaque = getMonto("inpEmpaque");
    this.data.singleProduct.comision = getMonto("inpComision");
    this.data.singleProduct.manoObra = getMonto("inpManoObraDir");
    this.data.singleProduct.precio = getMonto("inpSinglePrecio");
    this.data.singleProduct.volumenAnual = getMonto("inpSingleVolumenAnual");

    this.refreshAllUI();
  }

  renderAssetsTable() {
    const tbody = document.getElementById("tbodyAssets");
    if (!tbody) return;
    tbody.innerHTML = this.data.assets.map((row, idx) => {
      const total = (row.concepto && row.concepto.trim() !== "") ? (Number(row.cant) || 0) * (Number(row.costo) || 0) : 0;
      const optionsHtml = SimuladorData.ASSET_CATEGORIES.map(c => `<option value="${c}" ${c === row.cat ? "selected" : ""}>${c}</option>`).join("");
      return `
        <tr class="hover:bg-slate-50">
          <td class="p-2">
            <select onchange="updateAssetRow(${idx}, 'cat', this.value)" class="w-full px-2 py-1.5 rounded border border-slate-200 bg-slate-50 text-xs font-medium">
              ${optionsHtml}
            </select>
          </td>
          <td class="p-2">
            <input type="text" value="${this.escaparHtml(row.concepto)}" oninput="updateAssetRow(${idx}, 'concepto', this.value)" class="w-full px-2.5 py-1.5 rounded border border-emerald-300 bg-emerald-50/20 text-xs font-medium" />
          </td>
          <td class="p-2">
            <input type="number" min="0" step="1" value="${row.cant}" oninput="updateAssetRow(${idx}, 'cant', this.value)" class="w-full px-2 py-1.5 rounded border border-emerald-300 bg-emerald-50/20 text-xs font-semibold text-right" />
          </td>
          <td class="p-2">
            <input type="number" min="0" step="100" value="${row.costo}" oninput="updateAssetRow(${idx}, 'costo', this.value)" class="w-full px-2 py-1.5 rounded border border-emerald-300 bg-emerald-50/20 text-xs font-semibold text-right" />
          </td>
          <td class="p-2 text-right font-bold text-slate-800" id="assetRowTotal_${idx}">${this.fmtCurrency(total)}</td>
          <td class="p-2 text-center">
            <button type="button" onclick="removeAssetRow(${idx})" class="text-rose-500 hover:text-rose-700 font-bold px-1.5 py-0.5 rounded">✕</button>
          </td>
        </tr>
      `;
    }).join("");
  }

  actualizarPartidaActivo(idx, field, val) {
    if (!this.data.assets[idx]) return;
    if (field === "cant" || field === "costo") {
      this.data.assets[idx][field] = Math.max(0, parseFloat(val) || 0);
    } else {
      this.data.assets[idx][field] = val;
    }
    const row = this.data.assets[idx];
    const total = (row.concepto && row.concepto.trim() !== "") ? (Number(row.cant) || 0) * (Number(row.costo) || 0) : 0;
    const cell = document.getElementById(`assetRowTotal_${idx}`);
    if (cell) cell.textContent = this.fmtCurrency(total);
    this.refreshAllUI();
  }

  agregarPartidaActivo() {
    this.data.assets.push({
      id: Date.now(),
      cat: "1. Activo Fijo - Equipo de Cómputo",
      concepto: "Nuevo equipamiento",
      cant: 1,
      costo: 5000
    });
    this.renderAssetsTable();
    this.refreshAllUI();
  }

  eliminarPartidaActivo(idx) {
    if (this.data.assets.length <= 1) {
      this.mostrarToast("Debe existir al menos una partida de inversión.");
      return;
    }
    this.data.assets.splice(idx, 1);
    this.renderAssetsTable();
    this.refreshAllUI();
  }

  renderCatalogTable() {
    const tbody = document.getElementById("tbodyCatalog");
    if (!tbody) return;
    const m = this.motor.calcular();
    const totalMes = m.catTotalVentasMes;

    const rowsHtml = this.data.catalogItems.map((item, idx) => {
      const part = totalMes > 0 ? (Number(item.ventasMes) || 0) / totalMes : 0;
      return `
        <tr class="hover:bg-slate-50">
          <td class="p-2">
            <input type="text" value="${this.escaparHtml(item.nombre)}" oninput="updateCatalogItem(${idx}, 'nombre', this.value)" class="w-full px-2.5 py-1.5 rounded border border-emerald-300 bg-emerald-50/20 text-xs font-semibold" />
          </td>
          <td class="p-2">
            <input type="number" min="0" step="10" value="${item.costoUnit}" oninput="updateCatalogItem(${idx}, 'costoUnit', this.value)" class="w-full px-2.5 py-1.5 rounded border border-emerald-300 bg-emerald-50/20 text-xs font-semibold text-right" />
          </td>
          <td class="p-2">
            <input type="number" min="0" step="10" value="${item.precioPub}" oninput="updateCatalogItem(${idx}, 'precioPub', this.value)" class="w-full px-2.5 py-1.5 rounded border border-emerald-300 bg-emerald-50/20 text-xs font-semibold text-right" />
          </td>
          <td class="p-2">
            <input type="number" min="0" step="1" value="${item.ventasMes}" oninput="updateCatalogItem(${idx}, 'ventasMes', this.value)" class="w-full px-2.5 py-1.5 rounded border border-emerald-300 bg-emerald-50/20 text-xs font-semibold text-right" />
          </td>
          <td class="p-2 text-right font-bold text-slate-700" id="catRowPart_${idx}">${this.fmtPct(part, 1)}</td>
          <td class="p-2 text-center">
            <button type="button" onclick="removeCatalogItem(${idx})" class="text-rose-500 hover:text-rose-700 font-bold px-1.5 py-0.5 rounded">✕</button>
          </td>
        </tr>
      `;
    }).join("");

    const footerHtml = `
      <tr class="bg-slate-100 font-extrabold text-slate-900 border-t-2 border-slate-300">
        <td class="py-2.5 px-3">PROMEDIOS PONDERADOS / TOTAL MES</td>
        <td class="py-2.5 px-3 text-right" id="catFooterCosto">${this.fmtCurrency(m.catCostoPonderado, 2)}</td>
        <td class="py-2.5 px-3 text-right" id="catFooterPrecio">${this.fmtCurrency(m.catPrecioPonderado, 2)}</td>
        <td class="py-2.5 px-3 text-right" id="catFooterVentas">${this.fmtNumber(totalMes)} unid/mes</td>
        <td class="py-2.5 px-3 text-right">100.0%</td>
        <td></td>
      </tr>
    `;
    tbody.innerHTML = rowsHtml + footerHtml;
  }

  actualizarItemCatalogo(idx, field, val) {
    if (!this.data.catalogItems[idx]) return;
    if (field === "nombre") {
      this.data.catalogItems[idx].nombre = val;
    } else {
      this.data.catalogItems[idx][field] = Math.max(0, parseFloat(val) || 0);
    }
    const m = this.motor.calcular();
    const totalMes = m.catTotalVentasMes;
    this.data.catalogItems.forEach((it, i) => {
      const pEl = document.getElementById(`catRowPart_${i}`);
      if (pEl) {
        const part = totalMes > 0 ? (Number(it.ventasMes) || 0) / totalMes : 0;
        pEl.textContent = this.fmtPct(part, 1);
      }
    });
    const cF = document.getElementById("catFooterCosto");
    const pF = document.getElementById("catFooterPrecio");
    const vF = document.getElementById("catFooterVentas");
    if (cF) cF.textContent = this.fmtCurrency(m.catCostoPonderado, 2);
    if (pF) pF.textContent = this.fmtCurrency(m.catPrecioPonderado, 2);
    if (vF) vF.textContent = this.fmtNumber(totalMes) + " unid/mes";
    this.refreshAllUI();
  }

  agregarItemCatalogo() {
    const nextLetter = String.fromCharCode(65 + this.data.catalogItems.length);
    this.data.catalogItems.push({
      id: Date.now(),
      nombre: `Paquete / Producto ${nextLetter}`,
      costoUnit: 180,
      precioPub: 420,
      ventasMes: 25
    });
    this.renderCatalogTable();
    this.refreshAllUI();
  }

  eliminarItemCatalogo(idx) {
    if (this.data.catalogItems.length <= 1) {
      this.mostrarToast("El catálogo debe tener al menos un producto.");
      return;
    }
    this.data.catalogItems.splice(idx, 1);
    this.renderCatalogTable();
    this.refreshAllUI();
  }

  refreshAllUI() {
    const m = this.motor.calcular();
    const setText = (id, txt) => {
      const el = document.getElementById(id);
      if (el) el.textContent = txt;
    };

    setText("hintCategoria", `Tasas base: Pesimista ${this.fmtPct(m.catObj.pes, 0)}, Conservadora ${this.fmtPct(m.catObj.con, 0)}, Optimista ${this.fmtPct(m.catObj.opt, 0)}`);
    setText("hintGiro", `Sugiere vida útil de activos de ${m.giroObj.vidaUtil} años`);
    setText("hintMercado", `Sugiere reserva operativa de ${m.mercObj.mesesCap} meses de capital de trabajo`);
    setText("hintModeloIngresos", `Aporta ajuste por recurrencia de +${this.fmtPct(m.modIngObj.bono, 1)} en crecimiento`);
    setText("hintNecesidad", `Sugiere TMAR sectorial de ${this.fmtPct(m.necObj.tmar, 1)}`);
    setText("hintEscenario", `Aplica tasa anual de ${this.fmtPct(m.tasaCrecimientoAplicada, 1)} del Año 2 al Año 5`);
    setText("hintRegimen", `Aplica ${this.fmtPct(m.tasaISR, 0)} de ISR sobre utilidad antes de impuestos`);
    setText("hintNomina", this.data.empleadosNomina === "Sí" ? "Activa 30% de carga patronal anual y 10% de PTU" : "Sin carga patronal (0%) ni PTU (0%)");

    setText("lblCapPropioPctVal", `${this.data.capPropioPct.toFixed(1)}% (${this.fmtCurrency(m.aportacionCapPropio)})`);
    setText("lblDeudaPctVal", `${(100 - this.data.capPropioPct).toFixed(1)}% (${this.fmtCurrency(m.montoDeuda)})`);
    setText("lblTMARSugerida", `Sugerida sector: ${this.fmtPct(m.necObj.tmar, 1)}`);
    setText("lblVidaUtilSugerida", `Sugerida por Giro: ${m.giroObj.vidaUtil} años`);

    const inpPrestamo = document.getElementById("inpTasaPrestamo");
    if (inpPrestamo) {
      if (this.data.capPropioPct >= 100) {
        inpPrestamo.value = 0;
        inpPrestamo.disabled = true;
        inpPrestamo.classList.add("bg-slate-100", "cursor-not-allowed");
        this.data.tasaPrestamoPct = 0;
      } else {
        inpPrestamo.disabled = false;
        inpPrestamo.classList.remove("bg-slate-100", "cursor-not-allowed");
      }
    }

    setText("calcCCPP", this.fmtPct(m.ccpp, 2));
    setText("calcTasaCrecimiento", this.fmtPct(m.tasaCrecimientoAplicada, 1));
    setText("calcISR_PTU", `${this.fmtPct(m.tasaISR, 0)} / ${this.fmtPct(m.tasaPTU, 0)}`);
    setText("calcTresTasas", `${this.fmtPct(m.tasaPesimista, 0)} / ${this.fmtPct(m.tasaConservadora, 0)} / ${this.fmtPct(m.tasaOptimista, 0)}`);

    setText("lblCFMensualInStage4", this.fmtCurrency(m.costosFijosMensuales));
    setText("lblCapTrabajoMontoStage4", this.fmtCurrency(m.capitalDeTrabajo));
    setText("lblSubtotalFijo", this.fmtCurrency(m.sumaActivoFijo));
    setText("lblSubtotalDiferido", this.fmtCurrency(m.sumaActivoDiferido));
    setText("lblTotalInversionStage4", this.fmtCurrency(m.inversionInicialTotal));

    const inpNomina = document.getElementById("inpGastoNominaVentas");
    if (inpNomina) {
      if (this.data.empleadosNomina === "No") {
        inpNomina.value = 0;
        inpNomina.disabled = true;
        inpNomina.classList.add("bg-slate-100", "cursor-not-allowed");
        this.data.gastosFijos.nominaVentas = 0;
      } else {
        inpNomina.disabled = false;
        inpNomina.classList.remove("bg-slate-100", "cursor-not-allowed");
      }
    }

    setText("lblCostosFijosMes", this.fmtCurrency(m.costosFijosMensuales));
    setText("lblCostosFijosAnualBase", this.fmtCurrency(m.costosFijosAnualesBase));
    setText("lblCargaPatronalAnual", this.fmtCurrency(m.cargaPatronalAnual));
    setText("lblTotalCostosFijosAnuales", this.fmtCurrency(m.totalCostosFijosAnuales));

    const sueldosCero = (this.data.gastosFijos.nominaVentas + this.data.gastosFijos.sueldosAdmin) <= 0;
    const serviciosCero = this.data.gastosFijos.servicios <= 0;
    const alertSub = document.getElementById("alertSubestimacionGastos");
    if (alertSub) alertSub.classList.toggle("hidden", !(sueldosCero || serviciosCero));

    const isSingle = this.data.modalidad === "Un solo Producto";
    const vSingle = document.getElementById("viewCosteoSingle");
    const vCat = document.getElementById("viewCosteoCatalog");
    if (vSingle) vSingle.classList.toggle("hidden", !isSingle);
    if (vCat) vCat.classList.toggle("hidden", isSingle);

    const btnSingle = document.getElementById("btnSwitchModSingle");
    const btnCat = document.getElementById("btnSwitchModCatalog");
    if (btnSingle) {
      btnSingle.className = isSingle
        ? "px-3 py-1 rounded-lg text-xs font-bold bg-blue-700 text-white shadow-xs transition"
        : "px-3 py-1 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition";
    }
    if (btnCat) {
      btnCat.className = !isSingle
        ? "px-3 py-1 rounded-lg text-xs font-bold bg-blue-700 text-white shadow-xs transition"
        : "px-3 py-1 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition";
    }

    setText("lblSingleCostoVar", this.fmtCurrency(m.singleCostoVarUnit, 2));
    setText("lblPrecioAplicado", this.fmtCurrency(m.precioUnitarioAplicado, 2));
    setText("lblCostoVarAplicado", this.fmtCurrency(m.costoVariableAplicado, 2));
    setText("lblVolumenAnualAplicado", `${this.fmtNumber(m.volumenAnualAplicado)} unid.`);
    setText("lblVentasAnio1", this.fmtCurrency(m.ventasEsperadasAnio1));

    const margenNegativo = m.precioUnitarioAplicado <= m.costoVariableAplicado && (m.precioUnitarioAplicado > 0 || m.costoVariableAplicado > 0);
    const alertMargen = document.getElementById("alertMargenNegativo");
    if (alertMargen) alertMargen.classList.toggle("hidden", !margenNegativo);

    ["Pes", "Con", "Opt"].forEach(code => {
      const full = code === "Pes" ? "Pesimista" : (code === "Con" ? "Conservador" : "Optimista");
      const active = this.data.escenario === full;
      const b1 = document.getElementById(`btnScen${code}`);
      const b2 = document.getElementById(`btnChartScen${code}`);
      const cls = active
        ? "px-3 py-1.5 rounded-lg text-xs font-bold bg-blue-700 text-white shadow-xs transition"
        : "px-3 py-1.5 rounded-lg text-xs font-bold text-slate-600 hover:bg-slate-200 transition";
      if (b1) b1.className = cls;
      if (b2) b2.className = cls;
    });

    const d = this.data;
    const perfilCompleto = d.categoria && d.giro && d.mercado && d.modeloIngresos && d.necesidad && d.escenario && d.modalidad && d.regimen && d.empleadosNomina;
    const badgePerfil = document.getElementById("badgeEstadoPerfil");
    if (badgePerfil) {
      if (perfilCompleto) {
        badgePerfil.className = "px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300";
        badgePerfil.textContent = "PERFIL COMPLETO";
      } else {
        badgePerfil.className = "px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300";
        badgePerfil.textContent = "INCOMPLETO";
      }
    }

    this.renderResultsStage7(m);
    this.renderContextualDashboard(m);
    this.renderMiniMap();
  }

  renderResultsStage7(m) {
    const setText = (id, txt) => {
      const el = document.getElementById(id);
      if (el) el.textContent = txt;
    };

    setText("lblHeaderProjectSummary", `Proyecto: ${this.data.nombreEmpresa || "(Sin nombre)"} | Equipo: ${this.data.nombreEquipo || "(Sin equipo)"} | Categoría: ${this.data.categoria} | Giro: ${this.data.giro} | Escenario: ${this.data.escenario} (${this.fmtPct(m.tasaCrecimientoAplicada, 1)})`);

    setText("kpiInversion", this.fmtCurrency(m.inversionInicialTotal));
    setText("kpiVPN", this.fmtCurrency(m.vpn, 2));
    setText("kpiTIR", this.fmtPct(m.tir, 2));

    const cardDic = document.getElementById("cardDictamen");
    const lblDic = document.getElementById("kpiDictamen");
    if (cardDic && lblDic) {
      if (m.viable) {
        cardDic.className = "p-4 rounded-2xl bg-emerald-100 border border-emerald-300";
        lblDic.className = "text-lg font-extrabold text-emerald-950 mt-1";
        lblDic.textContent = "VIABLE (VPN > 0)";
      } else {
        cardDic.className = "p-4 rounded-2xl bg-rose-100 border border-rose-300";
        lblDic.className = "text-lg font-extrabold text-rose-950 mt-1";
        lblDic.textContent = "NO VIABLE";
      }
    }

    const erRows = [
      { label: "Volumen de Ventas (Unidades)", vals: m.volumen, fmt: v => this.fmtNumber(v, 1), bold: false },
      { label: "Precio de Venta Unitario ($)", vals: m.precio, fmt: v => this.fmtCurrency(v, 2), bold: false },
      { label: "(+) INGRESOS POR VENTAS TOTALES ($)", vals: m.ingresos, fmt: v => this.fmtCurrency(v, 2), bold: true, bg: "bg-blue-50/50" },
      { label: "Costo Variable Unitario ($)", vals: m.costoVarUnit, fmt: v => this.fmtCurrency(v, 2), bold: false },
      { label: "(-) Costos Variables Totales ($)", vals: m.costosVarTot, fmt: v => this.fmtCurrency(v, 2), bold: false },
      { label: "(=) UTILIDAD BRUTA ($)", vals: m.utilidadBruta, fmt: v => this.fmtCurrency(v, 2), bold: true, bg: "bg-slate-100" },
      { label: "(-) Costos Fijos Operativos Anuales ($)", vals: m.costosFijosAnuales, fmt: v => this.fmtCurrency(v, 2), bold: false },
      { label: "(-) Depreciación Anual de Activos Fijos ($)", vals: m.depreciacion, fmt: v => this.fmtCurrency(v, 2), bold: false },
      { label: "(=) UTILIDAD ANTES DE IMPUESTOS (UAI) ($)", vals: m.uai, fmt: v => this.fmtCurrency(v, 2), bold: true, bg: "bg-slate-100" },
      { label: "(-) Impuesto Sobre la Renta - ISR ($)", vals: m.isr, fmt: v => this.fmtCurrency(v, 2), bold: false },
      { label: "(-) Reparto de Utilidades - PTU ($)", vals: m.ptu, fmt: v => this.fmtCurrency(v, 2), bold: false },
      { label: "(=) UTILIDAD NETA DEL EJERCICIO ($)", vals: m.utilidadNeta, fmt: v => this.fmtCurrency(v, 2), bold: true, bg: "bg-emerald-50/70" }
    ];

    const tbER = document.getElementById("tbodyEstadoResultados");
    if (tbER) {
      tbER.innerHTML = erRows.map(r => `
        <tr class="${r.bg || "hover:bg-slate-50"} ${r.bold ? "font-bold text-slate-900" : "text-slate-700"}">
          <td class="py-2 px-3">${r.label}</td>
          ${[0, 1, 2, 3, 4, 5].map(t => `<td class="py-2 px-2.5 text-right">${r.fmt(r.vals[t])}</td>`).join("")}
        </tr>
      `).join("");
    }

    const fneRows = [
      { label: "(+) Flujo Operativo (Utilidad Neta + Depreciación)", vals: m.flujoOperativo, bold: false },
      { label: "(-) Flujo de Inversión Inicial (Activos + Cap. Trabajo)", vals: m.flujoInversion, bold: false },
      { label: "(=) FLUJO NETO DE EFECTIVO (FNE) ($)", vals: m.fne, bold: true, bg: "bg-blue-50/60" },
      { label: "Flujo de Efectivo Acumulado ($)", vals: m.fneAcumulado, bold: true, bg: "bg-indigo-50/60" }
    ];
    const tbFNE = document.getElementById("tbodyFlujoEfectivo");
    if (tbFNE) {
      tbFNE.innerHTML = fneRows.map(r => `
        <tr class="${r.bg || "hover:bg-slate-50"} ${r.bold ? "font-bold text-slate-900" : "text-slate-700"}">
          <td class="py-2 px-3">${r.label}</td>
          ${[0, 1, 2, 3, 4, 5].map(t => {
            const val = r.vals[t];
            const color = val < 0 ? "text-rose-700" : (r.bold ? "text-emerald-800" : "");
            return `<td class="py-2 px-2.5 text-right ${color}">${this.fmtCurrency(val, 2)}</td>`;
          }).join("")}
        </tr>
      `).join("");
    }

    const indRows = [
      ["Valor Presente Neto (VPN) ($)", this.fmtCurrency(m.vpn, 2)],
      ["Tasa Interna de Retorno (TIR) (%)", this.fmtPct(m.tir, 2)],
      ["Tasa de Descuento Aplicada - CCPP (%)", this.fmtPct(m.ccpp, 2)],
      ["Punto de Equilibrio Año 1 (Unidades)", `${this.fmtNumber(m.peUnidades, 2)} unidades`],
      ["Punto de Equilibrio Año 1 (Ventas $)", this.fmtCurrency(m.peVentas, 2)]
    ];
    const tbInd = document.getElementById("tbodyIndicadores");
    if (tbInd) {
      tbInd.innerHTML = indRows.map(([k, v]) => `
        <tr class="hover:bg-slate-50">
          <td class="py-2 px-3 font-medium text-slate-700">${k}</td>
          <td class="py-2 px-3 text-right font-extrabold text-slate-900">${v}</td>
        </tr>
      `).join("");
    }

    const diffCuadre = m.inversionInicialTotal - (m.montoDeuda + m.aportacionCapPropio);
    const balRows = [
      ["Activo Circulante (Caja / Capital de Trabajo)", this.fmtCurrency(m.capitalDeTrabajo), "Pasivo a Largo Plazo (Deuda Bancaria)", this.fmtCurrency(m.montoDeuda)],
      ["Activo Fijo (Maquinaria, Cómputo y Local)", this.fmtCurrency(m.sumaActivoFijo), "Capital Social (Aportación de Socios)", this.fmtCurrency(m.aportacionCapPropio)],
      ["Activo Diferido (Constitución y Licencias)", this.fmtCurrency(m.sumaActivoDiferido), "Diferencia de Cuadre Contable (Debe ser $0)", this.fmtCurrency(diffCuadre, 2)],
      ["TOTAL ACTIVO ($)", this.fmtCurrency(m.inversionInicialTotal), "SUMA PASIVO + CAPITAL CONTABLE ($)", this.fmtCurrency(m.montoDeuda + m.aportacionCapPropio)]
    ];
    const tbBal = document.getElementById("tbodyBalanceInicial");
    if (tbBal) {
      tbBal.innerHTML = balRows.map((r, idx) => `
        <tr class="${idx === 3 ? "bg-slate-100 font-extrabold text-slate-900" : "hover:bg-slate-50"}">
          <td class="py-2 px-2.5">${r[0]}</td>
          <td class="py-2 px-2.5 text-right font-semibold">${r[1]}</td>
          <td class="py-2 px-2.5 border-l border-slate-200">${r[2]}</td>
          <td class="py-2 px-2.5 text-right font-semibold">${r[3]}</td>
        </tr>
      `).join("");
    }

    const tbPE = document.getElementById("tbodyPuntoEquilibrio");
    if (tbPE) {
      tbPE.innerHTML = m.peEscenarios.map((r, idx) => `
        <tr class="${idx === 2 ? "bg-amber-50 font-bold text-amber-950" : "hover:bg-slate-50"}">
          <td class="py-2 px-2.5">${r.label}</td>
          <td class="py-2 px-2.5 text-right">${this.fmtNumber(r.unid, 1)}</td>
          <td class="py-2 px-2.5 text-right">${this.fmtCurrency(r.ventas, 2)}</td>
          <td class="py-2 px-2.5 text-right">${this.fmtCurrency(r.costos, 2)}</td>
        </tr>
      `).join("");
    }

    const boxInt = document.getElementById("boxInterpretacion");
    if (boxInt) {
      const recText = m.inversionInicialTotal <= 0
        ? "aún no se han capturado activos ni costos de inversión inicial."
        : (m.anioRecuperacion
            ? `la inversión inicial de <strong>${this.fmtCurrency(m.inversionInicialTotal)}</strong> se recupera en el <strong>Año ${m.anioRecuperacion}</strong> (saldo acumulado de ${this.fmtCurrency(m.fneAcumulado[m.anioRecuperacion])}).`
            : `el flujo acumulado permanece negativo al Año 5 (${this.fmtCurrency(m.fneAcumulado[5])}), por lo que requiere ajustar precios, volumen o costos.`);

      boxInt.innerHTML = `
        <div class="font-bold text-blue-950 mb-1">📋 Interpretación Automatizada de Viabilidad:</div>
        Bajo el escenario <strong>${this.data.escenario}</strong> (crecimiento anual de <strong>${this.fmtPct(m.tasaCrecimientoAplicada, 1)}</strong>), el proyecto obtiene un <strong>VPN de ${this.fmtCurrency(m.vpn, 2)}</strong> descontado a un <strong>CCPP de ${this.fmtPct(m.ccpp, 2)}</strong> y una <strong>TIR de ${this.fmtPct(m.tir, 2)}</strong>. Para no perder ni ganar en el Año 1 se requieren vender <strong>${this.fmtNumber(m.peUnidades, 1)} unidades</strong> (${this.fmtCurrency(m.peVentas)}), y ${recText}
      `;
    }
  }

  renderContextualDashboard(m) {
    const stageInfo = SimuladorData.STAGE_META[this.currentStage] || SimuladorData.STAGE_META[1];
    const setText = (id, txt) => {
      const el = document.getElementById(id);
      if (el) el.textContent = txt;
    };

    setText("dashFocusStepLabel", `Ubicación actual: Etapa ${this.currentStage} de 8`);
    setText("dashFocusTitle", stageInfo.title);

    const stageDescriptions = {
      0: "Listo para iniciar la captura guiada.",
      1: `Paso 1.${this.currentSubStep1} de 1.3 • Registrando: ${this.data.nombreEmpresa || "Identidad pendiente"}`,
      2: `Categoría: ${this.data.categoria.split(".")[1] || this.data.categoria} | Modalidad: ${this.data.modalidad}`,
      3: `CCPP calculado en ${this.fmtPct(m.ccpp, 2)} con TMAR de ${this.data.tmarPct}% y Vida Útil de ${m.vidaUtil} años.`,
      4: `Activos Fijos: ${this.fmtCurrency(m.sumaActivoFijo)} | Diferidos: ${this.fmtCurrency(m.sumaActivoDiferido)} | Reserva (${this.data.mesesCapTrabajo} m): ${this.fmtCurrency(m.capitalDeTrabajo)}`,
      5: `Gasto Fijo Mensual: ${this.fmtCurrency(m.costosFijosMensuales)} + Carga Patronal Anual: ${this.fmtCurrency(m.cargaPatronalAnual)}`,
      6: `Margen Unitario: ${this.fmtCurrency(m.precioUnitarioAplicado - m.costoVariableAplicado, 2)} (${this.data.modalidad})`,
      7: `Revisando Estado de Resultados, FNE y Balance Inicial (Cuadre $0).`,
      8: `Analizando curvas de Ingresos, Flujo Acumulado, Equilibrio y Escenarios.`
    };
    setText("dashFocusDetail", stageDescriptions[this.currentStage] || "");

    const pct = Math.min(100, Math.max(0, Math.round((this.currentStage / 8) * 100)));
    setText("dashProgressPct", pct + "% completado");
    const barEl = document.getElementById("dashProgressBar");
    if (barEl) barEl.style.width = pct + "%";

    const dynW = document.getElementById("dashDynamicWidget");
    if (dynW) {
      if (this.currentStage === 1) {
        dynW.innerHTML = `<div class="flex items-center justify-between"><span>Sub-vista activa:</span><span class="font-bold text-white">Paso 1.${this.currentSubStep1} de 1.3</span></div>`;
      } else if (this.currentStage === 2) {
        dynW.innerHTML = `<div class="grid grid-cols-2 gap-1.5"><div>ISR: <strong class="text-white">${this.fmtPct(m.tasaISR,0)}</strong></div><div>PTU: <strong class="text-white">${this.fmtPct(m.tasaPTU,0)}</strong></div><div>Reserva: <strong class="text-white">${m.mercObj.mesesCap} meses</strong></div><div>Vida útil: <strong class="text-white">${m.giroObj.vidaUtil} años</strong></div></div>`;
      } else if (this.currentStage === 3) {
        dynW.innerHTML = `<div>Estructura: <strong class="text-emerald-300">${this.data.capPropioPct.toFixed(0)}% Socios</strong> vs <strong class="text-amber-300">${(100-this.data.capPropioPct).toFixed(0)}% Deuda</strong></div>`;
      } else if (this.currentStage === 4) {
        const pFijo = m.inversionInicialTotal > 0 ? Math.round((m.sumaActivoFijo/m.inversionInicialTotal)*100) : 0;
        const pCap = m.inversionInicialTotal > 0 ? Math.round((m.capitalDeTrabajo/m.inversionInicialTotal)*100) : 0;
        dynW.innerHTML = `<div>Composición Inversión: <strong class="text-white">${pFijo}% Fijo</strong> • <strong class="text-white">${pCap}% Cap. Trabajo</strong></div>`;
      } else if (this.currentStage === 5) {
        dynW.innerHTML = `<div>Punto Equilibrio requiere cubrir <strong class="text-white">${this.fmtCurrency(m.totalCostosFijosAnuales)}/año</strong> de gastos fijos.</div>`;
      } else if (this.currentStage === 6) {
        const margenPct = m.precioUnitarioAplicado > 0 ? ((m.precioUnitarioAplicado - m.costoVariableAplicado)/m.precioUnitarioAplicado) : 0;
        dynW.innerHTML = `<div>Margen de Contribución: <strong class="text-emerald-300">${this.fmtPct(margenPct, 1)}</strong> por unidad vendida.</div>`;
      } else {
        const recTxt = m.inversionInicialTotal <= 0 ? "Pendiente" : (m.anioRecuperacion ? "Año " + m.anioRecuperacion : "Mayor a 5 años");
        dynW.innerHTML = `<div>Recuperación: <strong class="text-emerald-300">${recTxt}</strong> | Cuadre Balance: <strong class="text-white">$0.00</strong></div>`;
      }
    }

    setText("dashCard1Sub", `${this.data.nombreEmpresa || "Sin empresa"} • ${this.data.nombreEquipo || "Sin equipo"}`);
    setText("dashCard2Sub", `${this.data.escenario} • ${this.data.modalidad}`);
    setText("dashCard2Badge", this.fmtPct(m.tasaCrecimientoAplicada, 1));
    setText("dashCard3Sub", `Cap. Propio ${this.data.capPropioPct}% | Deuda ${(100 - this.data.capPropioPct).toFixed(0)}%`);
    setText("dashCard3Badge", `CCPP ${this.fmtPct(m.ccpp, 2)}`);
    setText("dashCard4Sub", `Fijo ${this.fmtCurrency(m.sumaActivoFijo)} + Reserva ${this.fmtCurrency(m.capitalDeTrabajo)}`);
    setText("dashCard4Badge", this.fmtCurrency(m.inversionInicialTotal));
    setText("dashCard5Sub", `${this.fmtCurrency(m.costosFijosMensuales)}/mes + Carga ${this.fmtCurrency(m.cargaPatronalAnual)}`);
    setText("dashCard5Badge", this.fmtCurrency(m.totalCostosFijosAnuales));
    setText("dashCard6Sub", `Precio ${this.fmtCurrency(m.precioUnitarioAplicado, 0)} | Costo ${this.fmtCurrency(m.costoVariableAplicado, 0)}`);
    setText("dashCard6Badge", this.fmtCurrency(m.ventasEsperadasAnio1));

    setText("dashLiveVPN", this.fmtCurrency(m.vpn, 0));
    setText("dashLiveTIR", this.fmtPct(m.tir, 1));
    setText("dashLivePE", `${this.fmtNumber(m.peUnidades, 0)} unid.`);

    const pill = document.getElementById("dashViabilidadPill");
    if (pill) {
      if (m.viable) {
        pill.className = "px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-800";
        pill.textContent = "VIABLE (VPN > 0)";
      } else {
        pill.className = "px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-rose-100 text-rose-800";
        pill.textContent = "NO VIABLE";
      }
    }
  }

 /* isStageValid(id) {
    const d = this.data;
    switch(id) {
      case 1:
        return (d.nombreEmpresa || "").trim() !== "" && (d.nombreEquipo || "").trim() !== "" && (d.integrantes || "").trim() !== "";
      case 2:
        return d.categoria !== "" && d.giro !== "" && d.mercado !== "" && d.modeloIngresos !== "" && d.necesidad !== "" && d.escenario !== "" && d.modalidad !== "" && d.regimen !== "" && d.empleadosNomina !== "";
      case 3:
        return d.tmarPct > 0 || d.inflacionPct > 0 || d.tasaPrestamoPct > 0 || d.vidaUtilAnios > 1;
      case 4:
        return d.assets.length > 0 && (d.assets[0].concepto || "").trim() !== "";
      case 5:
        const gf = d.gastosFijos;
        return (gf.renta + gf.nominaVentas + gf.sueldosAdmin + gf.servicios + gf.marketing + gf.contabilidad) > 0;
      case 6:
        return d.modalidad === "Un solo Producto" ? d.singleProduct.precio > 0 : (d.catalogItems.length > 0 && d.catalogItems[0].precioPub > 0);
      case 7:
      case 8:
        return (d.nombreEmpresa || "").trim() !== "" && this.isStageValid(6);
      default:
        return false;
    }
  } */

  renderMiniMap() {
    const container = document.getElementById("miniMapNodesContainer");
    if (!container) return;
    const stages = SimuladorData.STAGE_META.slice(1);

    // Clases elegidas para la barra oscura y presentes en el CSS compilado
    // (Tailwind no escanea public/js, así que no uses clases que solo existan aquí).
    container.innerHTML = stages.map((st, idx) => {
      const isCurrent = st.id === this.currentStage;
      const isPast = st.id < this.currentStage && this.isStageValid(st.id);

      const badgeCls = isCurrent
        ? "bg-blue-700 text-white border-indigo-400 node-pulse"
        : (isPast ? "bg-emerald-600 text-white border-emerald-500" : "bg-slate-800 text-slate-300 border-slate-600");
      const textCls = isCurrent ? "font-extrabold text-white" : (isPast ? "font-semibold text-emerald-300" : "font-medium text-slate-300");
      const btnCls = isCurrent ? "bg-slate-800" : "hover:bg-slate-800";

      return `
        <div class="flex items-center gap-1.5 shrink-0">
          <button type="button" onclick="goToStage(${st.id})" title="${this.escaparHtml(st.title)}" ${isCurrent ? 'aria-current="step"' : ""} class="flex items-center gap-1.5 px-2.5 py-1 rounded-xl ${btnCls} transition cursor-pointer focus:outline-none">
            <span class="w-5 h-5 rounded-full text-[11px] font-bold flex items-center justify-center border ${badgeCls}">
              ${isPast ? "✓" : st.id}
            </span>
            <span class="text-xs ${textCls}">${st.short.split(". ")[1]}</span>
          </button>
          ${idx < stages.length - 1 ? `<span class="text-slate-500 text-xs">›</span>` : ""}
        </div>
      `;
    }).join("");
  }

  renderAllCharts() {
    const m = this.motor.calcular();
    const labels1to5 = ["Año 1", "Año 2", "Año 3", "Año 4", "Año 5"];
    const labels0to5 = ["Año 0", "Año 1", "Año 2", "Año 3", "Año 4", "Año 5"];

    const ctx1 = document.getElementById("chartIngresosCostos")?.getContext("2d");
    if (ctx1) {
      if (this.charts.ingresos) this.charts.ingresos.destroy();
      const costosTotAnuales = [1, 2, 3, 4, 5].map(t => m.costosVarTot[t] + m.costosFijosAnuales[t]);
      this.charts.ingresos = new Chart(ctx1, {
        type: "bar",
        data: {
          labels: labels1to5,
          datasets: [
            {
              label: "Ingresos por Ventas ($)",
              data: m.ingresos.slice(1),
              backgroundColor: "rgba(29, 78, 216, 0.82)",
              borderRadius: 6
            },
            {
              label: "Costos Totales ($)",
              data: costosTotAnuales,
              backgroundColor: "rgba(244, 63, 94, 0.78)",
              borderRadius: 6
            },
            {
              label: "Utilidad Neta ($)",
              type: "line",
              data: m.utilidadNeta.slice(1),
              borderColor: "#059669",
              backgroundColor: "#059669",
              borderWidth: 3,
              tension: 0.3
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { position: "bottom", labels: { boxWidth: 12, font: { size: 11 } } } }
        }
      });
    }

    const ctx2 = document.getElementById("chartFlujoAcumulado")?.getContext("2d");
    if (ctx2) {
      if (this.charts.flujo) this.charts.flujo.destroy();
      this.charts.flujo = new Chart(ctx2, {
        type: "bar",
        data: {
          labels: labels0to5,
          datasets: [
            {
              label: "Flujo Neto Efectivo Anual ($)",
              data: m.fne,
              backgroundColor: m.fne.map(v => v < 0 ? "rgba(244, 63, 94, 0.75)" : "rgba(59, 130, 246, 0.75)"),
              borderRadius: 6
            },
            {
              label: "Flujo Acumulado ($)",
              type: "line",
              data: m.fneAcumulado,
              borderColor: "#4f46e5",
              backgroundColor: "#4f46e5",
              borderWidth: 3,
              tension: 0.25
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { position: "bottom", labels: { boxWidth: 12, font: { size: 11 } } } }
        }
      });
    }

    const ctx3 = document.getElementById("chartPuntoEquilibrio")?.getContext("2d");
    if (ctx3) {
      if (this.charts.equilibrio) this.charts.equilibrio.destroy();
      this.charts.equilibrio = new Chart(ctx3, {
        type: "line",
        data: {
          labels: m.peEscenarios.map(r => `${r.unid} u. (${Math.round(r.factor * 100)}%)`),
          datasets: [
            {
              label: "Ventas Totales ($)",
              data: m.peEscenarios.map(r => r.ventas),
              borderColor: "#059669",
              backgroundColor: "rgba(5, 150, 105, 0.12)",
              fill: true,
              borderWidth: 3,
              tension: 0.2
            },
            {
              label: "Costos Totales ($)",
              data: m.peEscenarios.map(r => r.costos),
              borderColor: "#e11d48",
              backgroundColor: "transparent",
              borderWidth: 3,
              borderDash: [5, 5],
              tension: 0.2
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { position: "bottom", labels: { boxWidth: 12, font: { size: 11 } } } }
        }
      });
    }

    const mPes = this.motor.calcular("Pesimista");
    const mCon = this.motor.calcular("Conservador");
    const mOpt = this.motor.calcular("Optimista");

    const ctx4 = document.getElementById("chartComparativaEscenarios")?.getContext("2d");
    if (ctx4) {
      if (this.charts.escenarios) this.charts.escenarios.destroy();
      this.charts.escenarios = new Chart(ctx4, {
        type: "bar",
        data: {
          labels: ["Pesimista", "Conservador", "Optimista"],
          datasets: [
            {
              label: "Valor Presente Neto - VPN ($)",
              data: [mPes.vpn, mCon.vpn, mOpt.vpn],
              backgroundColor: [
                mPes.vpn > 0 ? "rgba(245, 158, 11, 0.82)" : "rgba(244, 63, 94, 0.82)",
                "rgba(37, 99, 235, 0.85)",
                "rgba(16, 185, 129, 0.85)"
              ],
              borderRadius: 8
            },
            {
              label: "Flujo Acumulado al Año 5 ($)",
              data: [mPes.fneAcumulado[5], mCon.fneAcumulado[5], mOpt.fneAcumulado[5]],
              backgroundColor: "rgba(99, 102, 241, 0.35)",
              borderColor: "#4f46e5",
              borderWidth: 1.5,
              borderRadius: 8
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { position: "bottom", labels: { boxWidth: 12, font: { size: 11 } } } }
        }
      });
    }
  }

  mostrarToast(msg) {
    const banner = document.getElementById("toastBanner");
    const txt = document.getElementById("toastMessage");
    if (banner && txt) {
      txt.textContent = msg;
      banner.classList.remove("hidden");
      if (this.toastTimer) clearTimeout(this.toastTimer);
      this.toastTimer = setTimeout(() => this.ocultarToast(), 4500);
    }
  }

  ocultarToast() {
    document.getElementById("toastBanner")?.classList.add("hidden");
  }

  abrirModalReset() {
    document.getElementById("resetModal")?.classList.remove("hidden");
  }

  cerrarModalReset() {
    document.getElementById("resetModal")?.classList.add("hidden");
  }

  reiniciarEnBlanco() {
    this.cerrarModalReset();
    this.data.reiniciar();
    this.loadInputsFromState();
    this.currentSubStep1 = 1;
    this.cambiarEtapa(1);
    this.mostrarToast("Formulario reiniciado para capturar un nuevo proyecto desde cero.");
  }

  abrirModalPerfil() {
    const modal = document.getElementById("modalPerfil");
    if (!modal) return;
    // Restaura los valores guardados y limpia contraseñas y errores de un intento anterior
    for (const id of ["perfilNombre", "perfilCorreo"]) {
      const el = document.getElementById(id);
      if (el) el.value = el.dataset.original ?? el.value;
    }
    for (const id of ["perfilPassword", "perfilPasswordConfirmacion", "perfilPasswordActual"]) {
      const el = document.getElementById(id);
      if (el) el.value = "";
    }
    this.mostrarErrorPerfil("");
    this.actualizarRequisitoPasswordActual();
    modal.classList.remove("hidden");
    setTimeout(() => document.getElementById("perfilNombre")?.focus(), 50);
  }

  cerrarModalPerfil() {
    document.getElementById("modalPerfil")?.classList.add("hidden");
  }

  /** Muestra el campo "Contraseña actual" solo si se cambia el correo o la contraseña. */
  actualizarRequisitoPasswordActual() {
    const correo = document.getElementById("perfilCorreo");
    const nueva = document.getElementById("perfilPassword")?.value || "";
    const bloque = document.getElementById("perfilBloquePasswordActual");
    const actual = document.getElementById("perfilPasswordActual");
    const requerida = nueva !== "" || (correo && correo.value.trim().toLowerCase() !== (correo.dataset.original || "").toLowerCase());
    bloque?.classList.toggle("hidden", !requerida);
    if (actual) actual.required = requerida;
    return requerida;
  }

  mostrarErrorPerfil(msg) {
    const el = document.getElementById("perfilError");
    if (!el) return;
    el.textContent = msg;
    el.classList.toggle("hidden", !msg);
  }

  // ==========================================
  // MIS PROYECTOS: LISTADO Y CARGA DESDE LA BD
  // ==========================================
  escaparHtml(texto) {
    return String(texto ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  }

  async peticionJson(url) {
    const response = await fetch(url, {
      headers: { "Accept": "application/json", "X-Requested-With": "XMLHttpRequest" },
      credentials: "same-origin"
    });
    const result = await response.json().catch(() => ({}));
    if (!response.ok) {
      const error = new Error(result.message || result.error || `Error ${response.status}`);
      error.status = response.status;
      throw error;
    }
    return result;
  }

  async abrirModalProyectos() {
    const modal = document.getElementById("proyectosModal");
    const body = document.getElementById("proyectosModalBody");
    if (!modal || !body) return;

    modal.classList.remove("hidden");
    body.innerHTML = `<p class="text-xs text-slate-500 text-center py-8">Cargando proyectos...</p>`;
    this.proyectoPorEliminar = null;
    this.proyectoPorBorrarDefinitivo = null;

    try {
      const [activos, papelera] = await Promise.all([
        this.peticionJson("/api/proyectos"),
        this.peticionJson("/api/proyectos/papelera").catch(() => ({ data: [] }))
      ]);
      this.proyectosListados = activos.data;
      this.proyectosPapelera = papelera.data;
      this.actualizarContadorProyectos(activos.data.length);
      this.renderListaProyectos(activos.data);
    } catch (error) {
      const msg = error.status === 401 ? "Tu sesión expiró. Inicia sesión de nuevo para ver tus proyectos." : "No se pudo obtener la lista de proyectos.";
      body.innerHTML = `<p class="text-xs text-rose-600 font-semibold text-center py-8">${this.escaparHtml(msg)}</p>`;
    }
  }

  cerrarModalProyectos() {
    document.getElementById("proyectosModal")?.classList.add("hidden");
  }

  actualizarContadorProyectos(total) {
    const lbl = document.getElementById("lblProyectosCount");
    if (lbl) lbl.textContent = total;
  }

  renderListaProyectos(proyectos) {
    const body = document.getElementById("proyectosModalBody");
    if (!body) return;

    if (proyectos.length === 0) {
      body.innerHTML = `
        <div class="text-center py-8">
          <p class="text-sm font-bold text-slate-700">Aún no tienes evaluaciones guardadas.</p>
          <p class="text-xs text-slate-500 mt-1">Completa el simulador y usa el botón de guardar en la etapa de resultados.</p>
        </div>` + this.htmlPapelera();
      return;
    }

    // Las clases usadas aquí deben existir en el CSS compilado (Tailwind no escanea public/js)
    const fmtFecha = (iso) => iso
      ? new Intl.DateTimeFormat("es-MX", { dateStyle: "medium", timeStyle: "short" }).format(new Date(iso))
      : "";

    body.innerHTML = `<ul class="flex flex-col gap-2.5">${proyectos.map((p) => {
      const activo = this.data.proyecto_id === p.id;
      const badge = p.es_viable
        ? `<span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-emerald-100 text-emerald-700">VIABLE</span>`
        : `<span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-rose-100 text-rose-700">NO VIABLE</span>`;
      return `
        <li class="p-3.5 rounded-2xl border ${activo ? "border-indigo-400 bg-indigo-50" : "border-slate-200 bg-slate-50"} flex items-center justify-between gap-3">
          <div style="min-width: 0;">
            <div class="flex items-center gap-2 flex-wrap">
              <span class="text-sm font-extrabold text-slate-900 truncate">${this.escaparHtml(p.nombre_empresa)}</span>
              ${badge}
              ${activo ? `<span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-indigo-600 text-white">EN PANTALLA</span>` : ""}
            </div>
            <p class="text-[11px] text-slate-600 mt-0.5 truncate">Equipo: ${this.escaparHtml(p.nombre_equipo)} · Escenario ${this.escaparHtml(p.escenario)}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">VPN <strong>${this.fmtCurrency(p.vpn, 2)}</strong> · TIR <strong>${this.fmtPct(p.tir, 2)}</strong> · ${this.escaparHtml(fmtFecha(p.actualizado))}</p>
          </div>
          ${this.proyectoPorEliminar === p.id ? `
          <div class="shrink-0 flex flex-col items-center gap-1.5" role="group" aria-label="Confirmar eliminación">
            <span class="text-[11px] font-extrabold text-rose-700">¿Enviar a la papelera?</span>
            <div class="flex items-center gap-1.5">
              <button type="button" onclick="cancelDeleteProject()" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 cursor-pointer">Cancelar</button>
              <button type="button" id="btnConfirmarEliminar_${Number(p.id)}" onclick="deleteSavedProject(${Number(p.id)})" class="px-3 py-1.5 rounded-xl text-xs font-extrabold bg-rose-600 text-white cursor-pointer">Sí, eliminar</button>
            </div>
          </div>` : `
          <div class="shrink-0 flex items-center gap-1.5">
            <button type="button" onclick="loadSavedProject(${Number(p.id)})" class="px-3.5 py-2 rounded-xl text-xs font-extrabold bg-indigo-600 hover:bg-indigo-500 text-white shadow-sm transition cursor-pointer">
              ${activo ? "Recargar" : "Cargar"}
            </button>
            <button type="button" onclick="askDeleteProject(${Number(p.id)})" title="Enviar a la papelera" aria-label="Enviar a la papelera: ${this.escaparHtml(p.nombre_empresa)}" class="px-2.5 py-2 rounded-xl text-xs font-bold bg-white border border-slate-200 text-rose-600 transition cursor-pointer">
              🗑
            </button>
          </div>`}
        </li>`;
    }).join("")}</ul>` + this.htmlPapelera();
  }

  /** Sección "Papelera" bajo la lista de proyectos: eliminados que se pueden recuperar. */
  htmlPapelera() {
    const papelera = this.proyectosPapelera || [];
    if (papelera.length === 0) return "";
    const fmtFecha = (iso) => iso
      ? new Intl.DateTimeFormat("es-MX", { dateStyle: "medium", timeStyle: "short" }).format(new Date(iso))
      : "";
    return `
      <div class="mt-6 pt-4 border-t border-slate-100">
        <p class="text-xs font-extrabold text-slate-700">🗑 Papelera (${papelera.length})</p>
        <p class="text-[11px] text-slate-500 mt-0.5">Proyectos eliminados. Recupéralos para volver a verlos y cargarlos, o bórralos para siempre.</p>
        <ul class="mt-2.5 flex flex-col gap-2">${papelera.map((p) => `
          <li class="px-3.5 py-2.5 rounded-2xl border border-slate-200 bg-white flex items-center justify-between gap-3">
            <div style="min-width: 0;">
              <span class="text-xs font-bold text-slate-600 truncate">${this.escaparHtml(p.nombre_empresa)}</span>
              <p class="text-[11px] text-slate-500 mt-0.5">Eliminado el ${this.escaparHtml(fmtFecha(p.eliminado))}</p>
            </div>
            ${this.proyectoPorBorrarDefinitivo === p.id ? `
            <div class="shrink-0 flex flex-col items-center gap-1.5" role="group" aria-label="Confirmar borrado definitivo">
              <span class="text-[11px] font-extrabold text-rose-700">¿Borrar para siempre? No se puede deshacer.</span>
              <div class="flex items-center gap-1.5">
                <button type="button" onclick="cancelPermanentDelete()" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 cursor-pointer">Cancelar</button>
                <button type="button" id="btnConfirmarDefinitivo_${Number(p.id)}" onclick="permanentlyDeleteProject(${Number(p.id)})" class="px-3 py-1.5 rounded-xl text-xs font-extrabold bg-rose-600 text-white cursor-pointer">Sí, borrar</button>
              </div>
            </div>` : `
            <div class="shrink-0 flex items-center gap-1.5">
              <button type="button" id="btnRecuperar_${Number(p.id)}" onclick="restoreDeletedProject(${Number(p.id)})" class="px-3 py-1.5 rounded-xl text-xs font-extrabold bg-emerald-600 hover:bg-emerald-500 text-white shadow-sm transition cursor-pointer">
                ↩ Recuperar
              </button>
              <button type="button" onclick="askPermanentDelete(${Number(p.id)})" title="Eliminar definitivamente" aria-label="Eliminar definitivamente: ${this.escaparHtml(p.nombre_empresa)}" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-white border border-slate-200 text-rose-600 transition cursor-pointer">
                Eliminar definitivamente
              </button>
            </div>`}
          </li>`).join("")}
        </ul>
      </div>`;
  }

  pedirBorradoDefinitivo(id) {
    this.proyectoPorEliminar = null;
    this.proyectoPorBorrarDefinitivo = id;
    this.renderListaProyectos(this.proyectosListados || []);
    setTimeout(() => document.getElementById(`btnConfirmarDefinitivo_${id}`)?.focus(), 30);
  }

  cancelarBorradoDefinitivo() {
    this.proyectoPorBorrarDefinitivo = null;
    this.renderListaProyectos(this.proyectosListados || []);
  }

  async borrarProyectoDefinitivamente(id) {
    const btn = document.getElementById(`btnConfirmarDefinitivo_${id}`);
    if (btn) { btn.disabled = true; btn.textContent = "Borrando..."; }

    const quitarDeLaPapelera = () => {
      this.proyectosPapelera = (this.proyectosPapelera || []).filter((p) => p.id !== id);
      this.proyectoPorBorrarDefinitivo = null;
      this.renderListaProyectos(this.proyectosListados || []);
    };

    try {
      const response = await fetch(`/api/proyectos/${encodeURIComponent(id)}/definitivo`, {
        method: "DELETE",
        headers: {
          "Accept": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content
        },
        credentials: "same-origin"
      });
      const result = await response.json().catch(() => ({}));

      if (response.ok && result.success) {
        quitarDeLaPapelera();
        this.mostrarToast(result.message);
        return;
      }

      if (response.status === 404) {
        quitarDeLaPapelera();
        this.mostrarToast("Ese proyecto ya no está en la papelera.");
        return;
      }

      const error = response.status === 401 ? "Tu sesión expiró. Inicia sesión de nuevo."
        : response.status === 419 ? "La página caducó. Recárgala e inténtalo de nuevo."
        : "No se pudo borrar el proyecto.";
      this.mostrarToast("Error: " + error);
      this.cancelarBorradoDefinitivo();
    } catch (error) {
      this.mostrarToast("Error de conexión con el servidor.");
      this.cancelarBorradoDefinitivo();
    }
  }

  async restaurarProyectoEliminado(id) {
    const btn = document.getElementById(`btnRecuperar_${id}`);
    if (btn) { btn.disabled = true; btn.textContent = "Recuperando..."; }

    try {
      const response = await fetch(`/api/proyectos/${encodeURIComponent(id)}/restaurar`, {
        method: "POST",
        headers: {
          "Accept": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content
        },
        credentials: "same-origin"
      });
      const result = await response.json().catch(() => ({}));

      if (response.ok && result.success) {
        this.proyectosPapelera = (this.proyectosPapelera || []).filter((p) => p.id !== id);
        // El restaurado vuelve a la lista en su lugar según la fecha de actualización
        this.proyectosListados = [...(this.proyectosListados || []), result.proyecto]
          .sort((a, b) => (b.actualizado || "").localeCompare(a.actualizado || "") || b.id - a.id);
        this.actualizarContadorProyectos(result.total ?? this.proyectosListados.length);
        this.renderListaProyectos(this.proyectosListados);
        this.mostrarToast(result.message);
        return;
      }

      if (response.status === 404) {
        this.proyectosPapelera = (this.proyectosPapelera || []).filter((p) => p.id !== id);
        this.renderListaProyectos(this.proyectosListados || []);
        this.mostrarToast("Ese proyecto ya no está en la papelera.");
        return;
      }

      const error = response.status === 401 ? "Tu sesión expiró. Inicia sesión de nuevo."
        : response.status === 419 ? "La página caducó. Recárgala e inténtalo de nuevo."
        : "No se pudo recuperar el proyecto.";
      this.mostrarToast("Error: " + error);
      if (btn) { btn.disabled = false; btn.textContent = "↩ Recuperar"; }
    } catch (error) {
      this.mostrarToast("Error de conexión con el servidor.");
      if (btn) { btn.disabled = false; btn.textContent = "↩ Recuperar"; }
    }
  }

  pedirEliminarProyecto(id) {
    this.proyectoPorBorrarDefinitivo = null;
    this.proyectoPorEliminar = id;
    this.renderListaProyectos(this.proyectosListados || []);
    setTimeout(() => document.getElementById(`btnConfirmarEliminar_${id}`)?.focus(), 30);
  }

  cancelarEliminarProyecto() {
    this.proyectoPorEliminar = null;
    this.renderListaProyectos(this.proyectosListados || []);
  }

  async eliminarProyectoGuardado(id) {
    const btn = document.getElementById(`btnConfirmarEliminar_${id}`);
    if (btn) { btn.disabled = true; btn.textContent = "Eliminando..."; }

    const quitarDeLaLista = (total, aPapelera = false) => {
      const eliminado = (this.proyectosListados || []).find((p) => p.id === id);
      if (aPapelera && eliminado) {
        this.proyectosPapelera = [{ ...eliminado, eliminado: new Date().toISOString() }, ...(this.proyectosPapelera || [])];
      }
      this.proyectosListados = (this.proyectosListados || []).filter((p) => p.id !== id);
      this.proyectoPorEliminar = null;
      this.actualizarContadorProyectos(total ?? this.proyectosListados.length);
      // Si era el proyecto en pantalla, el siguiente guardado creará uno nuevo
      if (this.data.proyecto_id === id) this.data.proyecto_id = null;
      this.renderListaProyectos(this.proyectosListados);
    };

    try {
      const response = await fetch(`/api/proyectos/${encodeURIComponent(id)}`, {
        method: "DELETE",
        headers: {
          "Accept": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content
        },
        credentials: "same-origin"
      });
      const result = await response.json().catch(() => ({}));

      if (response.ok && result.success) {
        const eraActual = this.data.proyecto_id === id;
        quitarDeLaLista(result.total, true);
        this.mostrarToast(eraActual
          ? `${result.message} Los datos siguen en pantalla; si guardas, se creará un proyecto nuevo.`
          : `${result.message} Puedes recuperarlo desde la papelera.`);
        return;
      }

      if (response.status === 404) {
        quitarDeLaLista();
        this.mostrarToast("Ese proyecto ya no existe.");
        return;
      }

      const error = response.status === 401 ? "Tu sesión expiró. Inicia sesión de nuevo."
        : response.status === 419 ? "La página caducó. Recárgala e inténtalo de nuevo."
        : "No se pudo eliminar el proyecto.";
      this.mostrarToast("Error: " + error);
      this.cancelarEliminarProyecto();
    } catch (error) {
      this.mostrarToast("Error de conexión con el servidor.");
      this.cancelarEliminarProyecto();
    }
  }

  async cargarProyectoGuardado(id) {
    this.mostrarToast("Cargando proyecto guardado...");

    try {
      const { data } = await this.peticionJson(`/api/proyectos/${encodeURIComponent(id)}`);

      this.data.reiniciar();
      Object.assign(this.data, data);
      if (!this.data.assets.length) {
        this.data.assets = [{ id: 1, cat: SimuladorData.ASSET_CATEGORIES[0], concepto: "", cant: 0, costo: 0 }];
      }
      if (!this.data.catalogItems.length) {
        this.data.catalogItems = [{ id: 1, nombre: "Producto A", costoUnit: 0, precioPub: 0, ventasMes: 0 }];
      }

      this.loadInputsFromState();
      this.cerrarModalProyectos();
      this.currentSubStep1 = 1;
      // Desde la portada, cambiarEtapa valida las etapas previas y se detiene en la primera incompleta
      this.currentStage = 0;
      this.cambiarEtapa(7);
      const nombre = this.data.nombreEmpresa;
      this.mostrarToast(this.currentStage === 7
        ? `Proyecto "${nombre}" cargado. Los cambios que guardes actualizarán este proyecto.`
        : `Proyecto "${nombre}" cargado. Completa la Etapa ${this.currentStage} para ver los resultados.`);
    } catch (error) {
      const msg = error.status === 404
        ? "El proyecto no existe o no te pertenece."
        : error.status === 401 ? "Tu sesión expiró. Inicia sesión de nuevo." : "No se pudo cargar el proyecto.";
      this.mostrarToast("Error: " + msg);
    }
  }

  async actualizarPerfil(e) {
    e.preventDefault();
    const form = document.getElementById("formPerfil");
    const val = (id) => document.getElementById(id)?.value ?? "";
    const nombre = val("perfilNombre").trim();
    const correo = val("perfilCorreo").trim().toLowerCase();
    const password = val("perfilPassword");
    const passwordConfirmacion = val("perfilPasswordConfirmacion");
    const passwordActual = val("perfilPasswordActual");

    // Validación rápida en el navegador (el servidor vuelve a validar todo)
    if (!nombre || !correo) return this.mostrarErrorPerfil("El nombre y el correo son obligatorios.");
    if (password && password.length < 8) return this.mostrarErrorPerfil("La nueva contraseña debe tener al menos 8 caracteres.");
    if (password !== passwordConfirmacion) return this.mostrarErrorPerfil("La confirmación de la nueva contraseña no coincide.");
    if (this.actualizarRequisitoPasswordActual() && !passwordActual) {
      document.getElementById("perfilPasswordActual")?.focus();
      return this.mostrarErrorPerfil("Escribe tu contraseña actual para cambiar el correo o la contraseña.");
    }

    this.mostrarErrorPerfil("");
    const btn = document.getElementById("btnGuardarPerfil");
    if (btn) btn.disabled = true;

    try {
      const response = await fetch(form.action, {
        method: "PUT",
        headers: {
          "Accept": "application/json",
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')?.content
        },
        credentials: "same-origin",
        body: JSON.stringify({
          nombre,
          correo,
          password,
          password_confirmation: passwordConfirmacion,
          password_actual: passwordActual
        })
      });
      const result = await response.json().catch(() => ({}));

      if (!response.ok || !result.success) {
        let error = "No se pudo actualizar el perfil.";
        if (response.status === 422 && result.errors) {
          error = Object.values(result.errors).flat()[0] || error;
        } else if (response.status === 401) {
          error = "Tu sesión expiró. Inicia sesión de nuevo.";
        } else if (response.status === 419) {
          error = "La página caducó. Recárgala e inténtalo de nuevo.";
        } else if (response.status === 429) {
          error = "Demasiados intentos. Espera un minuto e inténtalo de nuevo.";
        }
        this.mostrarErrorPerfil(error);
        return;
      }

      // Los nuevos valores pasan a ser los "originales" del formulario
      const inpNombre = document.getElementById("perfilNombre");
      const inpCorreo = document.getElementById("perfilCorreo");
      if (inpNombre) inpNombre.dataset.original = nombre;
      if (inpCorreo) { inpCorreo.dataset.original = correo; inpCorreo.value = correo; }
      const lblHead = document.getElementById("lblNombreUsuarioHead");
      if (lblHead) lblHead.textContent = nombre;

      this.cerrarModalPerfil();
      this.mostrarToast(password ? "¡Perfil y contraseña actualizados!" : "¡Perfil actualizado con éxito!");
    } catch (error) {
      this.mostrarErrorPerfil("Error de conexión con el servidor.");
    } finally {
      if (btn) btn.disabled = false;
    }
  }

async guardarProyectoBD() {
    if (!this.data.nombreEmpresa || this.data.nombreEmpresa.trim() === "") {
      this.mostrarToast("Faltan datos: Registra el nombre de tu empresa en la Etapa 1.");
      this.cambiarEtapa(1);
      return;
    }

    if (!this.isStageValid(2)) {
      this.mostrarToast("Faltan datos: Completa las 9 opciones del Perfil Estratégico en la Etapa 2.");
      this.cambiarEtapa(2);
      return;
    }

    this.mostrarToast("Guardando evaluación en MySQL...");

    try {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      const m = this.motor.calcular();

      const payload = {
        ...this.data,
        resumen_metricas: {
          vpn: m.vpn,
          tir: m.tir,
          viable: m.viable
        }
      };

      const response = await fetch('/api/guardar-proyecto', {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(payload)
      });

      const result = await response.json();

      if (response.ok && result.success) {
        if (!this.data.proyecto_id) {
          const lbl = document.getElementById("lblProyectosCount");
          if (lbl) this.actualizarContadorProyectos((parseInt(lbl.textContent, 10) || 0) + 1);
        }
        this.data.proyecto_id = result.proyecto_id;
        this.mostrarToast("¡Éxito! Evaluación guardada en la base de datos (ID #" + result.proyecto_id + ").");
      } else {
        this.mostrarToast("Aviso: " + (result.error || result.message || "Inicia sesión para guardar."));
      }
    } catch (error) {
      console.error(error);
      this.mostrarToast("Error de conexión con el servidor Laravel.");
    }
  }
}

// ==========================================
// PUENTES GLOBALES (DOM -> POO)
// Conecta los onclick del HTML con los métodos de la clase SimuladorUI
// ==========================================
document.addEventListener("DOMContentLoaded", () => {
  window.app = new SimuladorUI();

  window.startProjectWizard = (demo) => window.app.iniciarWizard(demo);
  window.goToStage = (n) => window.app.cambiarEtapa(n);
  window.irAlInicio = () => window.app.irAlInicio();
  window.setSubStep1 = (n) => window.app.setSubStep1(n);
  window.advanceSubStep1 = (n) => window.app.advanceSubStep1(n);
  window.handleSubStep1Key = (e, n) => window.app.handleSubStep1Key(e, n);
  window.syncStateFromInputs = () => window.app.sincronizarDesdeInputs();
  window.validarEtapa2 = () => window.app.validarEtapa2();
  window.applySuggestedParameters = () => window.app.aplicarParametrosSugeridos();
  window.addAssetRow = () => window.app.agregarPartidaActivo();
  window.updateAssetRow = (idx, f, v) => window.app.actualizarPartidaActivo(idx, f, v);
  window.removeAssetRow = (idx) => window.app.eliminarPartidaActivo(idx);
  window.switchModalidadCosteo = (k) => window.app.cambiarModalidadCosteo(k);
  window.addCatalogItem = () => window.app.agregarItemCatalogo();
  window.updateCatalogItem = (idx, f, v) => window.app.actualizarItemCatalogo(idx, f, v);
  window.removeCatalogItem = (idx) => window.app.eliminarItemCatalogo(idx);
  window.changeScenarioQuick = (s) => window.app.cambiarEscenarioRapido(s);
  window.openResetModal = () => window.app.abrirModalReset();
  window.closeResetModal = () => window.app.cerrarModalReset();
  window.resetToBlank = () => window.app.reiniciarEnBlanco();
  window.abrirModalPerfil = () => window.app.abrirModalPerfil();
  window.cerrarModalPerfil = () => window.app.cerrarModalPerfil();
  window.actualizarPerfil = (e) => window.app.actualizarPerfil(e);
  window.actualizarRequisitoPasswordActual = () => window.app.actualizarRequisitoPasswordActual();
  window.guardarProyectoBD = () => window.app.guardarProyectoBD();
  window.showToast = (msg) => window.app.mostrarToast(msg);
  window.openProyectosModal = () => window.app.abrirModalProyectos();
  window.closeProyectosModal = () => window.app.cerrarModalProyectos();
  window.loadSavedProject = (id) => window.app.cargarProyectoGuardado(id);
  window.askDeleteProject = (id) => window.app.pedirEliminarProyecto(id);
  window.cancelDeleteProject = () => window.app.cancelarEliminarProyecto();
  window.deleteSavedProject = (id) => window.app.eliminarProyectoGuardado(id);
  window.restoreDeletedProject = (id) => window.app.restaurarProyectoEliminado(id);
  window.askPermanentDelete = (id) => window.app.pedirBorradoDefinitivo(id);
  window.cancelPermanentDelete = () => window.app.cancelarBorradoDefinitivo();
  window.permanentlyDeleteProject = (id) => window.app.borrarProyectoDefinitivamente(id);
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      window.app.cerrarModalProyectos();
      window.app.cerrarModalPerfil();
    }
  });
  window.hideToast = () => window.app.ocultarToast();
});