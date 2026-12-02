/**
 * Pruebas unitarias del motor financiero del simulador.
 *
 * Los archivos de public/js/ son scripts clásicos (clases globales, sin export),
 * así que se cargan en un contexto aislado de node:vm, igual que en el navegador.
 *
 * Ejecutar: npm run test:js
 */
import { test, describe } from "node:test";
import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import vm from "node:vm";

const raiz = new URL("../../public/js/", import.meta.url);
const fuente =
  readFileSync(new URL("SimuladorData.js", raiz), "utf8") + "\n" +
  readFileSync(new URL("MotorFinanciero.js", raiz), "utf8") + "\n" +
  ";globalThis.SimuladorData = SimuladorData; globalThis.MotorFinanciero = MotorFinanciero;";

const contexto = vm.createContext({});
vm.runInContext(fuente, contexto);
const { SimuladorData, MotorFinanciero } = contexto;

const cerca = (real, esperado, tolerancia = 1e-6, msg) =>
  assert.ok(Math.abs(real - esperado) <= tolerancia, msg ?? `esperado ${esperado}, obtenido ${real}`);

/**
 * Escenario base calculable a mano:
 * - Activo fijo 100,000 (maquinaria) + diferido 10,000 (constitución)
 * - Renta 10,000/mes, 2 meses de capital de trabajo → 20,000
 * - Inversión inicial 130,000, 100% capital propio, TMAR 15% → CCPP 15%
 * - Producto único: precio 100, costo variable 40, 5,000 unidades/año
 * - Persona Moral (ISR 30%), sin nómina (sin PTU ni carga patronal), sin inflación
 * - Vida útil 5 años → depreciación 20,000/año
 */
function crearDatosBase(cambios = {}) {
  const d = new SimuladorData();
  d.nombreEmpresa = "AgroSens";
  d.nombreEquipo = "Equipo Innova";
  d.categoria = "1. Sector Agroindustrial";
  d.giro = "Procesamiento Agroalimentario y Biotecnología";
  d.mercado = "Consumidor Final - Personas y Hogares (B2C)";
  d.modeloIngresos = "Venta directa de producto físico / equipamiento";
  d.necesidad = "Productividad agropecuaria, inocuidad y soberanía alimentaria";
  d.regimen = "Persona Moral";
  d.empleadosNomina = "No";
  d.escenario = "Conservador";
  d.capPropioPct = 100;
  d.tmarPct = 15;
  d.tasaPrestamoPct = 0;
  d.inflacionPct = 0;
  d.vidaUtilAnios = 5;
  d.mesesCapTrabajo = 2;
  d.assets = [
    { id: 1, cat: "1. Activo Fijo - Maquinaria y Equipo", concepto: "Deshidratadora", cant: 1, costo: 100000 },
    { id: 2, cat: "2. Activo Diferido - Constitución", concepto: "Acta constitutiva", cant: 1, costo: 10000 },
  ];
  d.gastosFijos.renta = 10000;
  d.singleProduct = { mp1: 40, mp2: 0, empaque: 0, comision: 0, manoObra: 0, precio: 100, volumenAnual: 5000 };
  return Object.assign(d, cambios);
}

const calcular = (datos, escenario) => new MotorFinanciero(datos).calcular(escenario);

describe("SimuladorData", () => {
  test("reiniciar() deja el estado inicial en blanco", () => {
    const d = new SimuladorData();
    d.nombreEmpresa = "X";
    d.assets.push({ id: 2 });
    d.reiniciar();

    assert.equal(d.nombreEmpresa, "");
    assert.equal(d.escenario, "Conservador");
    assert.equal(d.modalidad, "Un solo Producto");
    assert.equal(d.assets.length, 1);
    assert.equal(d.catalogItems.length, 1);
    assert.equal(d.vidaUtilAnios, 1);
  });

  test("reiniciar() olvida el proyecto cargado para que el siguiente guardado cree uno nuevo", () => {
    const d = new SimuladorData();
    d.proyecto_id = 42;
    d.reiniciar();
    assert.equal(d.proyecto_id, null);
  });

  test("los catálogos tienen las entradas esperadas", () => {
    assert.equal(SimuladorData.CATALOGO_CATEGORIAS.length, 6);
    assert.equal(SimuladorData.CATALOGO_GIROS.length, 8);
    assert.equal(SimuladorData.STAGE_META.length, 9);
    for (const c of SimuladorData.CATALOGO_CATEGORIAS) {
      assert.ok(c.pes < c.con && c.con < c.opt, `tasas ordenadas en ${c.id}`);
    }
  });

  test("cada categoría de activo es reconocida por el motor", () => {
    for (const cat of SimuladorData.ASSET_CATEGORIES) {
      const d = crearDatosBase({ assets: [{ id: 1, cat, concepto: "x", cant: 1, costo: 1000 }] });
      const m = calcular(d);
      assert.equal(m.sumaActivoFijo + m.sumaActivoDiferido, 1000, cat);
    }
  });
});

describe("MotorFinanciero.calcNPV", () => {
  const motor = new MotorFinanciero(new SimuladorData());

  test("con tasa 0 es la suma simple de los flujos", () => {
    assert.equal(motor.calcNPV(0, [-100, 50, 60]), 10);
  });

  test("descuenta cada flujo según su periodo", () => {
    cerca(motor.calcNPV(0.1, [-100, 110]), 0);
    cerca(motor.calcNPV(0.1, [-1000, 0, 1210]), 0);
  });
});

describe("MotorFinanciero.calcIRR", () => {
  const motor = new MotorFinanciero(new SimuladorData());

  test("encuentra la TIR de flujos simples", () => {
    cerca(motor.calcIRR([-100, 110]), 0.1, 1e-6);
    cerca(motor.calcIRR([-1000, 0, 1210]), 0.1, 1e-6);
  });

  test("el VPN evaluado en la TIR es prácticamente cero", () => {
    const flujos = [-130000, 40000, 45000, 50000, 55000, 60000];
    const tir = motor.calcIRR(flujos);
    cerca(motor.calcNPV(tir, flujos), 0, 1e-3);
  });

  test("devuelve 0 si no hay cambio de signo", () => {
    assert.equal(motor.calcIRR([100, 200, 300]), 0);
    assert.equal(motor.calcIRR([-100, -200]), 0);
    assert.equal(motor.calcIRR([0, 0, 0]), 0);
  });

  test("admite TIR negativas", () => {
    cerca(motor.calcIRR([-100, 50]), -0.5, 1e-6);
  });
});

describe("MotorFinanciero.calcular — inversión y financiamiento", () => {
  test("suma activos fijos, diferidos y capital de trabajo", () => {
    const m = calcular(crearDatosBase());
    assert.equal(m.subMaq, 100000);
    assert.equal(m.subConst, 10000);
    assert.equal(m.sumaActivoFijo, 100000);
    assert.equal(m.sumaActivoDiferido, 10000);
    assert.equal(m.costosFijosMensuales, 10000);
    assert.equal(m.capitalDeTrabajo, 20000);
    assert.equal(m.inversionInicialTotal, 130000);
  });

  test("ignora partidas de activo sin concepto", () => {
    const d = crearDatosBase();
    d.assets.push({ id: 3, cat: "1. Activo Fijo - Equipo de Cómputo", concepto: "   ", cant: 5, costo: 20000 });
    const m = calcular(d);
    assert.equal(m.subComp, 0);
    assert.equal(m.inversionInicialTotal, 130000);
  });

  test("calcula CCPP ponderado entre capital propio y deuda", () => {
    const m = calcular(crearDatosBase({ capPropioPct: 60, tmarPct: 20, tasaPrestamoPct: 10 }));
    cerca(m.ccpp, 0.6 * 0.2 + 0.4 * 0.1);
    cerca(m.aportacionCapPropio, 130000 * 0.6);
    cerca(m.montoDeuda, 130000 * 0.4);
  });

  test("acota el porcentaje de capital propio entre 0 y 100", () => {
    assert.equal(calcular(crearDatosBase({ capPropioPct: 150 })).capPropioDec, 1);
    assert.equal(calcular(crearDatosBase({ capPropioPct: -20 })).capPropioDec, 0);
  });
});

describe("MotorFinanciero.calcular — estado de resultados", () => {
  test("año 1 coincide con el cálculo manual", () => {
    const m = calcular(crearDatosBase());
    assert.equal(m.ingresos[1], 500000);
    assert.equal(m.costosVarTot[1], 200000);
    assert.equal(m.utilidadBruta[1], 300000);
    assert.equal(m.costosFijosAnuales[1], 120000);
    assert.equal(m.depreciacion[1], 20000);
    assert.equal(m.uai[1], 160000);
    cerca(m.isr[1], 48000);
    assert.equal(m.ptu[1], 0);
    cerca(m.utilidadNeta[1], 112000);
    cerca(m.flujoOperativo[1], 132000);
    cerca(m.fne[1], 132000);
    assert.equal(m.fne[0], -130000);
  });

  test("el VPN usa el CCPP y es consistente con los FNE", () => {
    const d = crearDatosBase();
    const motor = new MotorFinanciero(d);
    const m = motor.calcular();
    cerca(m.ccpp, 0.15);
    cerca(m.vpn, motor.calcNPV(0.15, m.fne));
    assert.ok(m.vpn > 0);
    assert.equal(m.viable, true);
    cerca(motor.calcNPV(m.tir, m.fne), 0, 1e-2);
  });

  test("aplica crecimiento conservador = tasa de la categoría + bono del modelo de ingresos", () => {
    const d = crearDatosBase({ modeloIngresos: "Suscripción recurrente (SaaS / Monitoreo / Membresía)" });
    const m = calcular(d);
    cerca(m.tasaConservadora, 0.08 + 0.03);
    cerca(m.tasaOptimista, 0.18 + 0.03);
    cerca(m.tasaPesimista, -0.05, 1e-12, "el escenario pesimista no recibe bono");
    cerca(m.volumen[2], 5000 * 1.11);
  });

  test("respeta el escenario solicitado sobre el del estado", () => {
    const d = crearDatosBase();
    cerca(calcular(d, "Pesimista").volumen[2], 5000 * 0.95);
    cerca(calcular(d, "Optimista").volumen[2], 5000 * 1.18);
    cerca(calcular(d).volumen[2], 5000 * 1.08);
    assert.ok(calcular(d, "Optimista").vpn > calcular(d, "Pesimista").vpn);
  });

  test("la inflación incrementa costos variables y fijos a partir del año 2, no el precio", () => {
    const m = calcular(crearDatosBase({ inflacionPct: 5 }));
    cerca(m.costoVarUnit[2], 40 * 1.05);
    cerca(m.costosFijosAnuales[2], 120000 * 1.05);
    cerca(m.costosFijosAnuales[5], 120000 * 1.05 ** 4);
    assert.equal(m.precio[5], 100);
  });

  test("la depreciación se detiene al terminar la vida útil", () => {
    const m = calcular(crearDatosBase({ vidaUtilAnios: 3 }));
    cerca(m.depreciacion[1], 100000 / 3);
    cerca(m.depreciacion[3], 100000 / 3);
    assert.equal(m.depreciacion[4], 0);
    assert.equal(m.depreciacion[5], 0);
  });

  test("vida útil 0 usa 3 años por defecto y negativa se acota a 1", () => {
    assert.equal(calcular(crearDatosBase({ vidaUtilAnios: 0 })).vidaUtil, 3);
    assert.equal(calcular(crearDatosBase({ vidaUtilAnios: -2 })).vidaUtil, 1);
  });

  test("no cobra ISR ni PTU cuando hay pérdida", () => {
    const d = crearDatosBase({ empleadosNomina: "Sí" });
    d.singleProduct.volumenAnual = 100;
    const m = calcular(d);
    assert.ok(m.uai[1] < 0);
    assert.equal(m.isr[1], 0);
    assert.equal(m.ptu[1], 0);
    assert.equal(m.utilidadNeta[1], m.uai[1]);
  });
});

describe("MotorFinanciero.calcular — régimen fiscal y nómina", () => {
  const casos = [
    ["Persona Moral", 0.30],
    ["Persona Física (Actividad Empresarial)", 0.30],
    ["RESICO (Persona Física)", 0.02],
    ["", 0],
  ];
  for (const [regimen, tasa] of casos) {
    test(`ISR de ${tasa * 100}% para "${regimen || "sin régimen"}"`, () => {
      assert.equal(calcular(crearDatosBase({ regimen })).tasaISR, tasa);
    });
  }

  test("con nómina agrega carga patronal del 30% y PTU del 10%", () => {
    const d = crearDatosBase({ empleadosNomina: "Sí" });
    d.gastosFijos.nominaVentas = 6000;
    d.gastosFijos.sueldosAdmin = 4000;
    const m = calcular(d);
    assert.equal(m.costosFijosMensuales, 20000);
    cerca(m.cargaPatronalAnual, 10000 * 12 * 0.3);
    cerca(m.totalCostosFijosAnuales, 240000 + 36000);
    assert.equal(m.tasaPTU, 0.1);
    cerca(m.ptu[1], m.uai[1] * 0.1);
  });

  test("sin nómina no hay carga patronal aunque existan sueldos", () => {
    const d = crearDatosBase({ empleadosNomina: "No" });
    d.gastosFijos.sueldosAdmin = 4000;
    const m = calcular(d);
    assert.equal(m.cargaPatronalAnual, 0);
    assert.equal(m.tasaPTU, 0);
  });
});

describe("MotorFinanciero.calcular — modalidad catálogo", () => {
  test("usa precio y costo ponderados por ventas mensuales", () => {
    const d = crearDatosBase({ modalidad: "Catálogo" });
    d.catalogItems = [
      { id: 1, nombre: "A", costoUnit: 10, precioPub: 30, ventasMes: 100 },
      { id: 2, nombre: "B", costoUnit: 20, precioPub: 50, ventasMes: 300 },
    ];
    const m = calcular(d);
    cerca(m.catCostoPonderado, 17.5);
    cerca(m.catPrecioPonderado, 45);
    assert.equal(m.volumenAnualAplicado, 4800);
    cerca(m.ventasEsperadasAnio1, 45 * 4800);
  });

  test("sin ventas en catálogo no divide entre cero", () => {
    const d = crearDatosBase({ modalidad: "Catálogo" });
    d.catalogItems = [{ id: 1, nombre: "A", costoUnit: 10, precioPub: 30, ventasMes: 0 }];
    const m = calcular(d);
    assert.equal(m.catPrecioPonderado, 0);
    assert.equal(m.catCostoPonderado, 0);
    assert.equal(m.viable, false);
  });
});

describe("MotorFinanciero.calcular — punto de equilibrio, recuperación y viabilidad", () => {
  test("punto de equilibrio = costos fijos / margen unitario", () => {
    const m = calcular(crearDatosBase());
    assert.equal(m.peUnidades, 2000);
    assert.equal(m.peVentas, 200000);
    const pe = m.peEscenarios.find((e) => e.factor === 1);
    assert.equal(pe.unid, 2000);
    assert.equal(pe.ventas, pe.costos, "en el PE ventas = costos totales");
  });

  test("margen unitario nulo o negativo da punto de equilibrio 0", () => {
    const d = crearDatosBase();
    d.singleProduct.precio = 40;
    assert.equal(calcular(d).peUnidades, 0);
  });

  test("año de recuperación es el primero con FNE acumulado no negativo", () => {
    assert.equal(calcular(crearDatosBase()).anioRecuperacion, 1);

    const d = crearDatosBase();
    d.singleProduct.volumenAnual = 3000;
    const m = calcular(d);
    const esperado = m.fneAcumulado.findIndex((v, t) => t > 0 && v >= 0);
    assert.equal(m.anioRecuperacion, esperado);
    assert.ok(m.anioRecuperacion > 1);
  });

  test("sin recuperación en 5 años devuelve null", () => {
    const d = crearDatosBase();
    d.singleProduct.volumenAnual = 100;
    assert.equal(calcular(d).anioRecuperacion, null);
  });

  test("no es viable sin inversión aunque el VPN sea positivo", () => {
    const d = crearDatosBase({ assets: [{ id: 1, cat: SimuladorData.ASSET_CATEGORIES[0], concepto: "", cant: 0, costo: 0 }], mesesCapTrabajo: 0 });
    const m = calcular(d);
    assert.equal(m.inversionInicialTotal, 0);
    assert.equal(m.viable, false);
  });

  test("no es viable con VPN negativo", () => {
    const d = crearDatosBase();
    d.singleProduct.volumenAnual = 2100;
    const m = calcular(d);
    assert.ok(m.vpn < 0);
    assert.equal(m.viable, false);
  });

  test("el estado en blanco no produce NaN ni infinitos", () => {
    const m = calcular(new SimuladorData());
    for (const clave of ["vpn", "tir", "ccpp", "inversionInicialTotal", "peUnidades", "peVentas"]) {
      assert.ok(Number.isFinite(m[clave]), `${clave} = ${m[clave]}`);
    }
    for (const arr of [m.ingresos, m.fne, m.fneAcumulado, m.utilidadNeta]) {
      assert.ok(arr.every(Number.isFinite));
    }
    assert.equal(m.viable, false);
  });

  test("categorías desconocidas usan los valores por defecto del catálogo", () => {
    const m = calcular(crearDatosBase({ categoria: "inexistente", modeloIngresos: "" }));
    assert.equal(m.catObj, SimuladorData.CATALOGO_CATEGORIAS[1]);
    assert.equal(m.modIngObj, SimuladorData.CATALOGO_MODELOS_INGRESO[2]);
  });
});
