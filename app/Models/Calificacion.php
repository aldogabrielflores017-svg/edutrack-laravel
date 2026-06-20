<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    protected $table = 'calificaciones';
    protected $primaryKey = 'id_calificacion';
    public $timestamps = false;

    protected $fillable = ['id_estudiante', 'id_materia', 'parcial', 'nota', 'fecha'];

    public function estudiante()
    {
        return $this->belongsTo(User::class, 'id_estudiante', 'id_usuario');
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'id_materia', 'id_materia');
    }
}