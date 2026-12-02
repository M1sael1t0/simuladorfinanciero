<?php

namespace App\Models;

use Database\Factories\ProyectoActivoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProyectoActivo extends Model
{
    /** @use HasFactory<ProyectoActivoFactory> */
    use HasFactory;

    protected $table = 'proyecto_activos';

    protected $fillable = [
        'proyecto_id',
        'orden',
        'categoria',
        'concepto',
        'cantidad',
        'costo_unitario',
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
