class SimuladorData {
  static CATALOGO_CATEGORIAS = [
    { id: "1. Sector Agroindustrial", pes: -0.05, con: 0.08, opt: 0.18 },
    { id: "2. Industria Eléctrica y Electrónica", pes: -0.08, con: 0.12, opt: 0.25 },
    { id: "3. Sector Energético y Electromovilidad", pes: -0.08, con: 0.14, opt: 0.30 },
    { id: "4. Tecnologías para la Salud Humana", pes: -0.05, con: 0.12, opt: 0.28 },
    { id: "5. Sostenibilidad Ambiental", pes: -0.06, con: 0.10, opt: 0.22 },
    { id: "6. Bienes de Consumo Final", pes: -0.10, con: 0.08, opt: 0.20 }
  ];

  static CATALOGO_GIROS = [
    { id: "Procesamiento Agroalimentario y Biotecnología", vidaUtil: 5 },
    { id: "Dispositivos Electrónicos, Sensores e IoT", vidaUtil: 3 },
    { id: "Sistemas de Energía Limpia y Electromovilidad", vidaUtil: 5 },
    { id: "Dispositivos Médicos, Salud Digital y Bioingeniería", vidaUtil: 5 },
    { id: "Ecotecnologías, Tratamiento de Agua y Reciclaje", vidaUtil: 5 },
    { id: "Manufactura y Producción de Bienes de Consumo", vidaUtil: 5 },
    { id: "Desarrollo de Software, IA y Plataformas Digitales", vidaUtil: 3 },
    { id: "Servicios Técnicos Especializados e Ingeniería", vidaUtil: 5 }
  ];

  static CATALOGO_MERCADOS = [
    { id: "Consumidor Final - Personas y Hogares (B2C)", mesesCap: 2 },
    { id: "Empresas, Industrias y Comercios (B2B)", mesesCap: 3 },
    { id: "Productores Agropecuarios y Sector Rural (Agro)", mesesCap: 3 },
    { id: "Hospitales, Clínicas, Laboratorios y Pacientes (Salud)", mesesCap: 4 },
    { id: "Gobierno, Municipios e Instituciones Públicas (B2G)", mesesCap: 6 },
    { id: "Mercado Mixto (Empresas B2B y Consumidor Final B2C)", mesesCap: 3 }
  ];

  static CATALOGO_MODELOS_INGRESO = [
    { id: "Venta directa de producto físico / equipamiento", bono: 0.00 },
    { id: "Venta de equipo + Consumibles / Refacciones recurrentes", bono: 0.02 },
    { id: "Suscripción recurrente (SaaS / Monitoreo / Membresía)", bono: 0.03 },
    { id: "Prestación de servicios técnicos / Mantenimiento", bono: 0.01 },
    { id: "Licenciamiento de tecnología / Patente / Regalías", bono: 0.02 },
    { id: "Plataforma Digital / Freemium / Comisión (Marketplace)", bono: 0.03 }
  ];

  static CATALOGO_NECESIDADES = [
    { id: "Productividad agropecuaria, inocuidad y soberanía alimentaria", tmar: 0.15 },
    { id: "Automatización, control electrónico e Industria 4.0", tmar: 0.18 },
    { id: "Transición energética, eficiencia eléctrica y movilidad limpia", tmar: 0.18 },
    { id: "Prevención, diagnóstico médico, rehabilitación y salud humana", tmar: 0.18 },
    { id: "Economía circular, cuidado del agua y mitigación ambiental", tmar: 0.15 },
    { id: "Calidad de vida, nutrición y bienes de consumo accesibles", tmar: 0.15 }
  ];

  static ASSET_CATEGORIES = [
    "1. Activo Fijo - Maquinaria y Equipo",
    "1. Activo Fijo - Equipo de Cómputo",
    "1. Activo Fijo - Remodelación y Local",
    "2. Activo Diferido - Constitución",
    "2. Activo Diferido - Licencias y Marca"
  ];

  static STAGE_META = [
    { id: 0, short: "Inicio", title: "Portada de Inicio" },
    { id: 1, short: "1. Identidad", title: "Identidad de Empresa y Equipo" },
    { id: 2, short: "2. Perfil", title: "Perfil Estratégico InnovaTecNM" },
    { id: 3, short: "3. Tasas", title: "Supuestos Financieros y Vida Útil" },
    { id: 4, short: "4. Activos", title: "Activos Fijos, Diferidos y Reserva" },
    { id: 5, short: "5. Gastos Fijos", title: "Gastos Fijos Operativos Mensuales" },
    { id: 6, short: "6. Costos/Precios", title: "Costos Variables y Precios de Venta" },
    { id: 7, short: "7. Resultados", title: "Tablas de Evaluación (5 Años)" },
    { id: 8, short: "8. Gráficas", title: "Gráficas y Comparativa de Escenarios" }
  ];

  constructor() {
    this.reiniciar();
  }

  reiniciar() {
    this.proyecto_id = null;
    this.nombreEmpresa = "";
    this.nombreEquipo = "";
    this.integrantes = "";

    this.categoria = "";
    this.giro = "";
    this.mercado = "";
    this.modeloIngresos = "";
    this.necesidad = "";
    this.escenario = "Conservador";
    this.modalidad = "Un solo Producto";
    this.regimen = "";
    this.empleadosNomina = "";

    this.capPropioPct = 0;
    this.tmarPct = 0;
    this.tasaPrestamoPct = 0;
    this.inflacionPct = 0;
    this.vidaUtilAnios = 1;
    this.mesesCapTrabajo = 0;

    this.assets = [
      { id: 1, cat: "1. Activo Fijo - Maquinaria y Equipo", concepto: "", cant: 0, costo: 0 }
    ];

    this.gastosFijos = {
      renta: 0,
      nominaVentas: 0,
      sueldosAdmin: 0,
      contabilidad: 0,
      servicios: 0,
      marketing: 0,
      mantenimiento: 0
    };

    this.singleProduct = {
      mp1: 0,
      mp2: 0,
      empaque: 0,
      comision: 0,
      manoObra: 0,
      precio: 0,
      volumenAnual: 0
    };

    this.catalogItems = [
      { id: 1, nombre: "Producto A", costoUnit: 0, precioPub: 0, ventasMes: 0 }
    ];
  }
}