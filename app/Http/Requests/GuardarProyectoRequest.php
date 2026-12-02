<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Valida el estado completo de SimuladorData enviado por SimuladorUI::guardarProyectoBD().
 */
class GuardarProyectoRequest extends FormRequest
{
    /**
     * Categorías de activo de SimuladorData.ASSET_CATEGORIES.
     *
     * @var list<string>
     */
    public const CATEGORIAS_ACTIVO = [
        '1. Activo Fijo - Maquinaria y Equipo',
        '1. Activo Fijo - Equipo de Cómputo',
        '1. Activo Fijo - Remodelación y Local',
        '2. Activo Diferido - Constitución',
        '2. Activo Diferido - Licencias y Marca',
    ];

    public const ESCENARIOS = ['Pesimista', 'Conservador', 'Optimista'];

    public const MODALIDADES = ['Un solo Producto', 'Catalogo (Varios Productos)'];

    public const REGIMENES = [
        'Persona Moral',
        'Persona Física (Actividad Empresarial)',
        'RESICO (Persona Física)',
    ];

    private const MONTO_MAXIMO = 999999999999;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $monto = ['nullable', 'numeric', 'min:0', 'max:'.self::MONTO_MAXIMO];

        return [
            'proyecto_id' => ['nullable', 'integer'],

            'nombreEmpresa' => ['required', 'string', 'max:150'],
            'nombreEquipo' => ['required', 'string', 'max:150'],
            'integrantes' => ['nullable', 'string', 'max:5000'],

            'categoria' => ['nullable', 'string', 'max:150'],
            'giro' => ['nullable', 'string', 'max:150'],
            'mercado' => ['nullable', 'string', 'max:150'],
            'modeloIngresos' => ['nullable', 'string', 'max:150'],
            'necesidad' => ['nullable', 'string', 'max:150'],
            'escenario' => ['nullable', Rule::in(self::ESCENARIOS)],
            'modalidad' => ['nullable', Rule::in(self::MODALIDADES)],
            'regimen' => ['nullable', Rule::in(self::REGIMENES)],
            'empleadosNomina' => ['nullable', Rule::in(['Sí', 'No'])],

            'capPropioPct' => ['nullable', 'numeric', 'between:0,100'],
            'tmarPct' => ['nullable', 'numeric', 'between:0,1000'],
            'tasaPrestamoPct' => ['nullable', 'numeric', 'between:0,1000'],
            'inflacionPct' => ['nullable', 'numeric', 'between:-100,1000'],
            'vidaUtilAnios' => ['nullable', 'integer', 'between:0,255'],
            'mesesCapTrabajo' => ['nullable', 'integer', 'between:0,255'],

            'gastosFijos' => ['nullable', 'array'],
            'gastosFijos.renta' => $monto,
            'gastosFijos.nominaVentas' => $monto,
            'gastosFijos.sueldosAdmin' => $monto,
            'gastosFijos.contabilidad' => $monto,
            'gastosFijos.servicios' => $monto,
            'gastosFijos.marketing' => $monto,
            'gastosFijos.mantenimiento' => $monto,

            'singleProduct' => ['nullable', 'array'],
            'singleProduct.mp1' => $monto,
            'singleProduct.mp2' => $monto,
            'singleProduct.empaque' => $monto,
            'singleProduct.comision' => $monto,
            'singleProduct.manoObra' => $monto,
            'singleProduct.precio' => $monto,
            'singleProduct.volumenAnual' => $monto,

            'assets' => ['nullable', 'array', 'max:200'],
            'assets.*.cat' => ['required', Rule::in(self::CATEGORIAS_ACTIVO)],
            'assets.*.concepto' => ['nullable', 'string', 'max:150'],
            'assets.*.cant' => $monto,
            'assets.*.costo' => $monto,

            'catalogItems' => ['nullable', 'array', 'max:200'],
            'catalogItems.*.nombre' => ['nullable', 'string', 'max:150'],
            'catalogItems.*.costoUnit' => $monto,
            'catalogItems.*.precioPub' => $monto,
            'catalogItems.*.ventasMes' => $monto,

            'resumen_metricas' => ['nullable', 'array'],
            'resumen_metricas.vpn' => ['nullable', 'numeric'],
            'resumen_metricas.tir' => ['nullable', 'numeric'],
            'resumen_metricas.viable' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Mensajes de validación en español (el proyecto no tiene archivos lang/es).
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max' => 'El campo :attribute no puede ser mayor a :max.',
            'min' => 'El campo :attribute no puede ser menor a :min.',
            'between' => 'El campo :attribute debe estar entre :min y :max.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'array' => 'El campo :attribute tiene un formato inválido.',
            'boolean' => 'El campo :attribute tiene un formato inválido.',
            'in' => 'La opción seleccionada en :attribute no es válida.',
            'nombreEmpresa.max' => 'El nombre de la empresa no puede tener más de :max caracteres.',
            'nombreEquipo.max' => 'El nombre del equipo no puede tener más de :max caracteres.',
        ];
    }

    /**
     * Nombres legibles de los campos (tal como aparecen en el simulador).
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nombreEmpresa' => 'Nombre de la empresa',
            'nombreEquipo' => 'Nombre del equipo',
            'integrantes' => 'Integrantes',
            'categoria' => 'Categoría',
            'giro' => 'Giro',
            'mercado' => 'Mercado',
            'modeloIngresos' => 'Modelo de ingresos',
            'necesidad' => 'Necesidad',
            'escenario' => 'Escenario',
            'modalidad' => 'Modalidad de costeo',
            'regimen' => 'Régimen fiscal',
            'empleadosNomina' => 'Empleados en nómina',
            'capPropioPct' => 'Capital propio (%)',
            'tmarPct' => 'TMAR (%)',
            'tasaPrestamoPct' => 'Tasa del préstamo (%)',
            'inflacionPct' => 'Inflación (%)',
            'vidaUtilAnios' => 'Vida útil (años)',
            'mesesCapTrabajo' => 'Meses de capital de trabajo',
            'gastosFijos.renta' => 'Renta',
            'gastosFijos.nominaVentas' => 'Nómina de ventas',
            'gastosFijos.sueldosAdmin' => 'Sueldos administrativos',
            'gastosFijos.contabilidad' => 'Contabilidad',
            'gastosFijos.servicios' => 'Servicios',
            'gastosFijos.marketing' => 'Marketing',
            'gastosFijos.mantenimiento' => 'Mantenimiento',
            'singleProduct.mp1' => 'Materia prima 1',
            'singleProduct.mp2' => 'Materia prima 2',
            'singleProduct.empaque' => 'Empaque',
            'singleProduct.comision' => 'Comisión',
            'singleProduct.manoObra' => 'Mano de obra directa',
            'singleProduct.precio' => 'Precio de venta',
            'singleProduct.volumenAnual' => 'Volumen anual',
            'assets.*.cat' => 'Categoría del activo',
            'assets.*.concepto' => 'Concepto del activo',
            'assets.*.cant' => 'Cantidad del activo',
            'assets.*.costo' => 'Costo del activo',
            'catalogItems.*.nombre' => 'Nombre del producto',
            'catalogItems.*.costoUnit' => 'Costo unitario del producto',
            'catalogItems.*.precioPub' => 'Precio al público del producto',
            'catalogItems.*.ventasMes' => 'Ventas al mes del producto',
        ];
    }

    /**
     * Columnas de la tabla proyectos a partir del estado del simulador.
     *
     * @return array<string, mixed>
     */
    public function atributosProyecto(): array
    {
        $empleadosNomina = $this->input('empleadosNomina');

        return [
            'nombre_empresa' => $this->input('nombreEmpresa'),
            'nombre_equipo' => $this->input('nombreEquipo'),
            'integrantes' => $this->input('integrantes'),

            'categoria' => $this->input('categoria'),
            'giro' => $this->input('giro'),
            'mercado' => $this->input('mercado'),
            'modelo_ingresos' => $this->input('modeloIngresos'),
            'necesidad' => $this->input('necesidad'),
            'escenario' => $this->input('escenario') ?? 'Conservador',
            'modalidad' => $this->input('modalidad') ?? 'Un solo Producto',
            'regimen' => $this->input('regimen'),
            'empleados_nomina' => $empleadosNomina === null ? null : $empleadosNomina === 'Sí',

            'cap_propio_pct' => $this->input('capPropioPct') ?? 0,
            'tmar_pct' => $this->input('tmarPct') ?? 0,
            'tasa_prestamo_pct' => $this->input('tasaPrestamoPct') ?? 0,
            'inflacion_pct' => $this->input('inflacionPct') ?? 0,
            'vida_util_anios' => $this->input('vidaUtilAnios') ?? 1,
            'meses_cap_trabajo' => $this->input('mesesCapTrabajo') ?? 0,

            'gasto_renta' => $this->input('gastosFijos.renta') ?? 0,
            'gasto_nomina_ventas' => $this->input('gastosFijos.nominaVentas') ?? 0,
            'gasto_sueldos_admin' => $this->input('gastosFijos.sueldosAdmin') ?? 0,
            'gasto_contabilidad' => $this->input('gastosFijos.contabilidad') ?? 0,
            'gasto_servicios' => $this->input('gastosFijos.servicios') ?? 0,
            'gasto_marketing' => $this->input('gastosFijos.marketing') ?? 0,
            'gasto_mantenimiento' => $this->input('gastosFijos.mantenimiento') ?? 0,

            'producto_mp1' => $this->input('singleProduct.mp1') ?? 0,
            'producto_mp2' => $this->input('singleProduct.mp2') ?? 0,
            'producto_empaque' => $this->input('singleProduct.empaque') ?? 0,
            'producto_comision' => $this->input('singleProduct.comision') ?? 0,
            'producto_mano_obra' => $this->input('singleProduct.manoObra') ?? 0,
            'producto_precio' => $this->input('singleProduct.precio') ?? 0,
            'producto_volumen_anual' => $this->input('singleProduct.volumenAnual') ?? 0,

            'vpn' => $this->input('resumen_metricas.vpn') ?? 0,
            'tir' => $this->input('resumen_metricas.tir') ?? 0,
            'es_viable' => $this->boolean('resumen_metricas.viable'),
        ];
    }

    /**
     * Partidas de inversión en el formato de proyecto_activos.
     *
     * @return list<array{orden: int, categoria: string, concepto: ?string, cantidad: float|int, costo_unitario: float|int}>
     */
    public function partidasActivo(): array
    {
        return collect($this->input('assets', []))
            ->values()
            ->map(fn (array $activo, int $indice): array => [
                'orden' => $indice,
                'categoria' => $activo['cat'],
                'concepto' => $activo['concepto'] ?? null,
                'cantidad' => $activo['cant'] ?? 0,
                'costo_unitario' => $activo['costo'] ?? 0,
            ])
            ->all();
    }

    /**
     * Productos del catálogo en el formato de proyecto_productos.
     *
     * @return list<array{orden: int, nombre: ?string, costo_unitario: float|int, precio_publico: float|int, ventas_mes: float|int}>
     */
    public function productosCatalogo(): array
    {
        return collect($this->input('catalogItems', []))
            ->values()
            ->map(fn (array $producto, int $indice): array => [
                'orden' => $indice,
                'nombre' => $producto['nombre'] ?? null,
                'costo_unitario' => $producto['costoUnit'] ?? 0,
                'precio_publico' => $producto['precioPub'] ?? 0,
                'ventas_mes' => $producto['ventasMes'] ?? 0,
            ])
            ->all();
    }
}
