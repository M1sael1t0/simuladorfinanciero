<?php

namespace App\Models;

use Database\Factories\ProyectoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proyecto extends Model
{
    /** @use HasFactory<ProyectoFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'proyectos';

    protected $fillable = [
        'user_id',
        'nombre_empresa',
        'nombre_equipo',
        'integrantes',
        'categoria',
        'giro',
        'mercado',
        'modelo_ingresos',
        'necesidad',
        'escenario',
        'modalidad',
        'regimen',
        'empleados_nomina',
        'cap_propio_pct',
        'tmar_pct',
        'tasa_prestamo_pct',
        'inflacion_pct',
        'vida_util_anios',
        'meses_cap_trabajo',
        'gasto_renta',
        'gasto_nomina_ventas',
        'gasto_sueldos_admin',
        'gasto_contabilidad',
        'gasto_servicios',
        'gasto_marketing',
        'gasto_mantenimiento',
        'producto_mp1',
        'producto_mp2',
        'producto_empaque',
        'producto_comision',
        'producto_mano_obra',
        'producto_precio',
        'producto_volumen_anual',
        'vpn',
        'tir',
        'es_viable',
        'datos_simulador',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'datos_simulador' => 'array',
            'es_viable' => 'boolean',
            'empleados_nomina' => 'boolean',
            'vida_util_anios' => 'integer',
            'meses_cap_trabajo' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<ProyectoActivo, $this>
     */
    public function activos(): HasMany
    {
        return $this->hasMany(ProyectoActivo::class)->orderBy('orden');
    }

    /**
     * @return HasMany<ProyectoProducto, $this>
     */
    public function productos(): HasMany
    {
        return $this->hasMany(ProyectoProducto::class)->orderBy('orden');
    }
}
