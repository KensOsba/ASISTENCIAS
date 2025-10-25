<?php

namespace App\Http\Controllers;

use App\Models\Puesto;
use Illuminate\Http\Request;

class PuestoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:Administrador']);
    }

    public function index()
    {
        $puestos = Puesto::all();
        return view('puestos.index', compact('puestos'));
    }

    public function create()
    {
        return view('puestos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'salario_hora' => 'required|numeric|min:0',
            'jornada_horas' => 'required|integer|min:1|max:24', // Validación de jornada
        ]);

        Puesto::create([
            'nombre' => $request->nombre,
            'salario_hora' => $request->salario_hora,
            'jornada_horas' => $request->jornada_horas,
        ]);

        return redirect()->route('puestos.index')->with('success', 'Puesto creado correctamente.');
    }

    public function edit(Puesto $puesto)
    {
        return view('puestos.edit', compact('puesto'));
    }

    public function update(Request $request, Puesto $puesto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'salario_hora' => 'required|numeric|min:0',
            'jornada_horas' => 'required|integer|min:1|max:24', // Validación de jornada
        ]);

        $puesto->update([
            'nombre' => $request->nombre,
            'salario_hora' => $request->salario_hora,
            'jornada_horas' => $request->jornada_horas,
        ]);

        return redirect()->route('puestos.index')->with('success', 'Puesto actualizado correctamente.');
    }

    public function destroy(Puesto $puesto)
    {
        $puesto->delete();
        return redirect()->route('puestos.index')->with('success', 'Puesto eliminado correctamente.');
    }
}
