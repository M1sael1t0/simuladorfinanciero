class MotorFinanciero {
  constructor(data) {
    this.data = data;
  }

  calcNPV(rate, cashFlows) {
    let npv = cashFlows[0];
    for (let t = 1; t < cashFlows.length; t++) {
      npv += cashFlows[t] / Math.pow(1 + rate, t);
    }
    return npv;
  }

  calcIRR(cashFlows) {
    let hasPos = false;
    let hasNeg = false;
    for (const cf of cashFlows) {
      if (cf > 0) hasPos = true;
      if (cf < 0) hasNeg = true;
    }
    if (!hasPos || !hasNeg) return 0;

    let low = -0.95;
    let high = 10.0;
    let fLow = this.calcNPV(low, cashFlows);
    let fHigh = this.calcNPV(high, cashFlows);
    if (fLow * fHigh > 0) return 0;

    let mid = 0.1;
    for (let iter = 0; iter < 120; iter++) {
      mid = (low + high) / 2;
      const fMid = this.calcNPV(mid, cashFlows);
      if (Math.abs(fMid) < 1e-7) return mid;
      if (fLow * fMid < 0) {
        high = mid;
        fHigh = fMid;
      } else {
        low = mid;
        fLow = fMid;
      }
    }
    return mid;
  }

  calcular(overrideScenario = null) {
    const scenToUse = overrideScenario || this.data.escenario || "Conservador";

    const catObj = SimuladorData.CATALOGO_CATEGORIAS.find(c => c.id === this.data.categoria) || SimuladorData.CATALOGO_CATEGORIAS[1];
    const giroObj = SimuladorData.CATALOGO_GIROS.find(g => g.id === this.data.giro) || SimuladorData.CATALOGO_GIROS[6];
    const mercObj = SimuladorData.CATALOGO_MERCADOS.find(m => m.id === this.data.mercado) || SimuladorData.CATALOGO_MERCADOS[5];
    const modIngObj = SimuladorData.CATALOGO_MODELOS_INGRESO.find(m => m.id === this.data.modeloIngresos) || SimuladorData.CATALOGO_MODELOS_INGRESO[2];
    const necObj = SimuladorData.CATALOGO_NECESIDADES.find(n => n.id === this.data.necesidad) || SimuladorData.CATALOGO_NECESIDADES[4];

    let subMaq = 0, subComp = 0, subRemod = 0, subConst = 0, subLic = 0;
    for (const a of this.data.assets) {
      const totalRow = (a.concepto && a.concepto.trim() !== "") ? (Number(a.cant) || 0) * (Number(a.costo) || 0) : 0;
      if (a.cat.includes("Maquinaria")) subMaq += totalRow;
      else if (a.cat.includes("Cómputo")) subComp += totalRow;
      else if (a.cat.includes("Remodelación")) subRemod += totalRow;
      else if (a.cat.includes("Constitución")) subConst += totalRow;
      else if (a.cat.includes("Licencias")) subLic += totalRow;
    }
    const sumaActivoFijo = subMaq + subComp + subRemod;
    const sumaActivoDiferido = subConst + subLic;

    const gf = this.data.gastosFijos;
    const costosFijosMensuales =
      (Number(gf.renta) || 0) +
      (Number(gf.nominaVentas) || 0) +
      (Number(gf.sueldosAdmin) || 0) +
      (Number(gf.contabilidad) || 0) +
      (Number(gf.servicios) || 0) +
      (Number(gf.marketing) || 0) +
      (Number(gf.mantenimiento) || 0);

    const costosFijosAnualesBase = costosFijosMensuales * 12;
    const cargaPatronalAnual = this.data.empleadosNomina === "Sí"
      ? ((Number(gf.nominaVentas) || 0) + (Number(gf.sueldosAdmin) || 0)) * 12 * 0.30
      : 0;
    const totalCostosFijosAnuales = costosFijosAnualesBase + cargaPatronalAnual;

    const mesesCap = Number(this.data.mesesCapTrabajo) || 0;
    const capitalDeTrabajo = mesesCap * costosFijosMensuales;
    const inversionInicialTotal = sumaActivoFijo + sumaActivoDiferido + capitalDeTrabajo;

    const capPropioDec = Math.min(100, Math.max(0, Number(this.data.capPropioPct) || 0)) / 100;
    const aportacionCapPropio = inversionInicialTotal * capPropioDec;
    const montoDeuda = inversionInicialTotal * (1 - capPropioDec);

    const tmarDec = (Number(this.data.tmarPct) || 0) / 100;
    const tasaPrestamoDec = (Number(this.data.tasaPrestamoPct) || 0) / 100;
    const ccpp = (capPropioDec * tmarDec) + ((1 - capPropioDec) * tasaPrestamoDec);

    const tasaPesimista = catObj.pes;
    const tasaConservadora = catObj.con + modIngObj.bono;
    const tasaOptimista = catObj.opt + modIngObj.bono;

    let tasaCrecimientoAplicada = tasaConservadora;
    if (scenToUse === "Pesimista") tasaCrecimientoAplicada = tasaPesimista;
    else if (scenToUse === "Optimista") tasaCrecimientoAplicada = tasaOptimista;

    const inflacionDec = (Number(this.data.inflacionPct) || 0) / 100;
    let tasaISR = 0;
    if (this.data.regimen === "Persona Moral" || this.data.regimen === "Persona Física (Actividad Empresarial)") tasaISR = 0.30;
    else if (this.data.regimen === "RESICO (Persona Física)") tasaISR = 0.02;

    const tasaPTU = this.data.empleadosNomina === "Sí" ? 0.10 : 0.0;
    const vidaUtil = Math.max(1, Number(this.data.vidaUtilAnios) || 3);

    const sp = this.data.singleProduct;
    const singleCostoVarUnit =
      (Number(sp.mp1) || 0) +
      (Number(sp.mp2) || 0) +
      (Number(sp.empaque) || 0) +
      (Number(sp.comision) || 0) +
      (Number(sp.manoObra) || 0);
    const singlePrecioUnit = Number(sp.precio) || 0;
    const singleVolAnual = Number(sp.volumenAnual) || 0;

    let catTotalVentasMes = 0;
    let catSumProdCosto = 0;
    let catSumProdPrecio = 0;
    for (const item of this.data.catalogItems) {
      const vm = Number(item.ventasMes) || 0;
      catTotalVentasMes += vm;
      catSumProdCosto += (Number(item.costoUnit) || 0) * vm;
      catSumProdPrecio += (Number(item.precioPub) || 0) * vm;
    }
    const catCostoPonderado = catTotalVentasMes > 0 ? catSumProdCosto / catTotalVentasMes : 0;
    const catPrecioPonderado = catTotalVentasMes > 0 ? catSumProdPrecio / catTotalVentasMes : 0;
    const catVolumenAnual = catTotalVentasMes * 12;

    const isSingle = this.data.modalidad === "Un solo Producto";
    const precioUnitarioAplicado = isSingle ? singlePrecioUnit : catPrecioPonderado;
    const costoVariableAplicado = isSingle ? singleCostoVarUnit : catCostoPonderado;
    const volumenAnualAplicado = isSingle ? singleVolAnual : catVolumenAnual;
    const ventasEsperadasAnio1 = precioUnitarioAplicado * volumenAnualAplicado;

    const volumen = [0, volumenAnualAplicado, 0, 0, 0, 0];
    const precio = [0, precioUnitarioAplicado, precioUnitarioAplicado, precioUnitarioAplicado, precioUnitarioAplicado, precioUnitarioAplicado];
    const ingresos = [0, 0, 0, 0, 0, 0];
    const costoVarUnit = [0, costoVariableAplicado, 0, 0, 0, 0];
    const costosVarTot = [0, 0, 0, 0, 0, 0];
    const utilidadBruta = [0, 0, 0, 0, 0, 0];
    const costosFijosAnuales = [0, totalCostosFijosAnuales, 0, 0, 0, 0];
    const depreciacion = [0, 0, 0, 0, 0, 0];
    const uai = [0, 0, 0, 0, 0, 0];
    const isr = [0, 0, 0, 0, 0, 0];
    const ptu = [0, 0, 0, 0, 0, 0];
    const utilidadNeta = [0, 0, 0, 0, 0, 0];

    const flujoOperativo = [0, 0, 0, 0, 0, 0];
    const flujoInversion = [-inversionInicialTotal, 0, 0, 0, 0, 0];
    const fne = [-inversionInicialTotal, 0, 0, 0, 0, 0];
    const fneAcumulado = [-inversionInicialTotal, 0, 0, 0, 0, 0];

    for (let t = 1; t <= 5; t++) {
      if (t > 1) {
        volumen[t] = volumen[t - 1] * (1 + tasaCrecimientoAplicada);
        costoVarUnit[t] = costoVarUnit[t - 1] * (1 + inflacionDec);
        costosFijosAnuales[t] = costosFijosAnuales[t - 1] * (1 + inflacionDec);
      }
      ingresos[t] = volumen[t] * precio[t];
      costosVarTot[t] = volumen[t] * costoVarUnit[t];
      utilidadBruta[t] = ingresos[t] - costosVarTot[t];
      depreciacion[t] = t <= vidaUtil ? (sumaActivoFijo / vidaUtil) : 0;
      uai[t] = utilidadBruta[t] - costosFijosAnuales[t] - depreciacion[t];
      isr[t] = uai[t] > 0 ? uai[t] * tasaISR : 0;
      ptu[t] = uai[t] > 0 ? uai[t] * tasaPTU : 0;
      utilidadNeta[t] = uai[t] - isr[t] - ptu[t];

      flujoOperativo[t] = utilidadNeta[t] + depreciacion[t];
      fne[t] = flujoOperativo[t] + flujoInversion[t];
      fneAcumulado[t] = fneAcumulado[t - 1] + fne[t];
    }

    const vpn = this.calcNPV(ccpp, fne);
    const tir = this.calcIRR(fne);
    const viable = vpn > 0 && inversionInicialTotal > 0 && ventasEsperadasAnio1 > 0;

    const margenUnitAnio1 = precio[1] - costoVarUnit[1];
    const peUnidades = margenUnitAnio1 > 0 ? costosFijosAnuales[1] / margenUnitAnio1 : 0;
    const peVentas = peUnidades * precio[1];

    const peEscenarios = [
      { label: "Arranque (0% PE)", factor: 0, unid: 0 },
      { label: "Mitad de camino (50% PE)", factor: 0.5, unid: Math.round(peUnidades * 0.5) },
      { label: "Punto de Equilibrio (100% PE)", factor: 1.0, unid: Math.round(peUnidades * 10) / 10 },
      { label: "Ganancia (+50% sobre PE)", factor: 1.5, unid: Math.round(peUnidades * 1.5) },
      { label: "Doble de ventas (200% PE)", factor: 2.0, unid: Math.round(peUnidades * 2.0) }
    ].map(row => ({
      ...row,
      ventas: row.unid * precio[1],
      costos: costosFijosAnuales[1] + (row.unid * costoVarUnit[1])
    }));

    let anioRecuperacion = null;
    if (inversionInicialTotal > 0) {
      for (let t = 1; t <= 5; t++) {
        if (fneAcumulado[t] >= 0) {
          anioRecuperacion = t;
          break;
        }
      }
    }

    return {
      catObj, giroObj, mercObj, modIngObj, necObj,
      subMaq, subComp, subRemod, subConst, subLic,
      sumaActivoFijo, sumaActivoDiferido,
      costosFijosMensuales, costosFijosAnualesBase, cargaPatronalAnual, totalCostosFijosAnuales,
      capitalDeTrabajo, inversionInicialTotal,
      capPropioDec, aportacionCapPropio, montoDeuda,
      tmarDec, tasaPrestamoDec, ccpp,
      tasaPesimista, tasaConservadora, tasaOptimista, tasaCrecimientoAplicada,
      tasaISR, tasaPTU, vidaUtil,
      singleCostoVarUnit, catTotalVentasMes, catCostoPonderado, catPrecioPonderado,
      precioUnitarioAplicado, costoVariableAplicado, volumenAnualAplicado, ventasEsperadasAnio1,
      volumen, precio, ingresos, costoVarUnit, costosVarTot, utilidadBruta,
      costosFijosAnuales, depreciacion, uai, isr, ptu, utilidadNeta,
      flujoOperativo, flujoInversion, fne, fneAcumulado,
      vpn, tir, viable, peUnidades, peVentas, peEscenarios, anioRecuperacion
    };
  }
}