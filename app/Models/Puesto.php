<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Puesto extends Model
{
    protected $fillable = [
        'nombre',
        'salario_hora',
        'jornada_horas', // <- IMPORTANTE
    ];
}
