<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones'; // nombre exacto de la tabla

    protected $fillable = ['clave', 'valor'];

    // Método auxiliar para obtener configuraciones
    public static function obtener($clave, $default = null)
    {
        $config = self::where('clave', $clave)->first();
        return $config ? $config->valor : $default;
    }
}
