<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Puesto;
use App\Models\Asistencia;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * Los campos que se pueden asignar de forma masiva.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'puesto_id', // 👈 IMPORTANTE: agrega este campo
        'telefono',          // 👈 nuevo campo
        'numero_empleado'
    ];

    /**
     * Campos que deben permanecer ocultos.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Campos que deben ser convertidos a tipos nativos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relación con Puesto.
     */
    public function puesto()
    {
        return $this->belongsTo(Puesto::class);
    }

    /**
     * Relación con Asistencia.
     */
    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }
}
