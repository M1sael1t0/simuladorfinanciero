<?php

namespace App\Models;

use Database\Factories\ProyectoProductoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProyectoProducto extends Model
{
    /** @use HasFactory<ProyectoProductoFactory> */
    use HasFactory;

    protected $table = 'proyecto_productos';

    protected $fillable = [
        'proyecto_id',
        'orden',
        'nombre',
        'costo_unitario',
        'precio_publico',
        'ventas_mes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'orden' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Proyecto, $this>
     */
    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class);
    }
}
