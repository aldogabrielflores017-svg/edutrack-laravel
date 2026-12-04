<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Materia extends Model
{
    public const DIAS_PARA_REABRIR = 7;

    protected $table = 'materias';
    protected $primaryKey = 'id_materia';
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'descripcion', 'id_docente', 'id_institucion',
        'dia', 'hora_inicio', 'hora_fin', 'aula',
        'cerrado_hasta', 'cerrado_p1_en', 'cerrado_p2_en', 'cerrado_p3_en',
    ];

    protected $casts = [
        'cerrado_p1_en' => 'datetime',
        'cerrado_p2_en' => 'datetime',
        'cerrado_p3_en' => 'datetime',
    ];

    // Detiene cualquier cambio en un parcial cerrado y avisa en la misma pantalla
    public static function exigirAbierto($idMateria, $parcial)
    {
        $materia = static::find($idMateria);

        if ($materia && $parcial <= $materia->cerrado_hasta) {
            throw ValidationException::withMessages([
                'parcial' => "El parcial $parcial ya está cerrado. No se puede modificar.",
            ]);
        }
    }

    // El último parcial cerrado se puede reabrir solo dentro del plazo
    public function puedeReabrir(): bool
    {
        if ($this->cerrado_hasta < 1) {
            return false;
        }

        $fecha = $this->{'cerrado_p' . $this->cerrado_hasta . '_en'};

        return $fecha === null || now()->lte($fecha->copy()->addDays(self::DIAS_PARA_REABRIR));
    }

    public function docente()
    {
        return $this->belongsTo(User::class, 'id_docente', 'id_usuario');
    }

    public function institucion()
    {
        return $this->belongsTo(Institucion::class, 'id_institucion', 'id_institucion');
    }
}