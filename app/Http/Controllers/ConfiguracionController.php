<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Configuracion;

class ConfiguracionController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:Administrador'); // Solo admins
    }

    public function edit()
    {
        $jornada = Configuracion::obtener('jornada_diaria', 8);
        return view('configuraciones.edit', compact('jornada'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'jornada_diaria' => 'required|numeric|min:1|max:24',
        ]);

        Configuracion::updateOrCreate(
            ['clave' => 'jornada_diaria'],
            ['valor' => $request->jornada_diaria]
        );

        return back()->with('success', 'Jornada laboral actualizada correctamente.');
    }
}
