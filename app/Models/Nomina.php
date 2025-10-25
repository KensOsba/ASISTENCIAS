<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nomina extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fecha_inicio',
        'fecha_fin',
        'horas_trabajadas',
        'total_pagar',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
