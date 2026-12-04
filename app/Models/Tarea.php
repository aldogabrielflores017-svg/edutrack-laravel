<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';
    protected $primaryKey = 'id_tarea';
    public $timestamps = false;

    protected $fillable = ['titulo', 'descripcion', 'fecha_limite', 'hora_cierre', 'parcial', 'id_materia'];

    protected static function booted()
    {
        $revisar = function ($t) {
            Materia::exigirAbierto($t->id_materia, $t->parcial ?? 1);
            if ($t->exists) {
                Materia::exigirAbierto($t->id_materia, $t->getOriginal('parcial'));
            }
        };

        static::saving($revisar);
        static::deleting($revisar);
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'id_materia', 'id_materia');
    }
}