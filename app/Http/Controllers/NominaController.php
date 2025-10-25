<?php

namespace App\Http\Controllers;

use App\Models\Nomina;
use App\Models\User;
use App\Models\Asistencia;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class NominaController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:Administrador');
    }

    // Listado de usuarios
    public function index()
    {
        $usuarios = User::role('Empleado')->with('puesto')->get();
        return view('nomina.index', compact('usuarios'));
    }

    // Generar y previsualizar nómina individual
    public function generar(Request $request)
    {
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'user_id' => 'required|exists:users,id',
        ]);

        $usuario = User::with('puesto')->findOrFail($request->user_id);

        $asistencias = Asistencia::where('user_id', $usuario->id)
            ->whereBetween('fecha', [$request->fecha_inicio, $request->fecha_fin])
            ->get();

        $horas_trabajadas = 0;
        foreach ($asistencias as $a) {
            if ($a->hora_entrada && $a->hora_salida) {
                $entrada = strtotime($a->hora_entrada);
                $salida = strtotime($a->hora_salida);
                $horas_trabajadas += ($salida - $entrada) / 3600;
            }
        }

        $total = $usuario->puesto ? $horas_trabajadas * $usuario->puesto->salario_hora : 0;

        // Guardar nómina en BD
        $nomina = Nomina::create([
            'user_id' => $usuario->id,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'horas_trabajadas' => $horas_trabajadas,
            'total_pagar' => $total,
        ]);

        $nomina->load('user.puesto');

        return view('nomina.resultado_individual', compact('nomina'));
    }

    // Generar PDF individual
    public function exportarPDF(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
        ]);

        $usuario = User::with('puesto')->findOrFail($request->user_id);
        $horas_trabajadas = Asistencia::where('user_id', $usuario->id)
            ->whereBetween('fecha', [$request->fecha_inicio, $request->fecha_fin])
            ->get()
            ->reduce(function ($carry, $a) {
                if ($a->hora_entrada && $a->hora_salida) {
                    $entrada = strtotime($a->hora_entrada);
                    $salida = strtotime($a->hora_salida);
                    $carry += ($salida - $entrada) / 3600;
                }
                return $carry;
            }, 0);

        $total = $usuario->puesto ? $horas_trabajadas * $usuario->puesto->salario_hora : 0;

        $pdf = Pdf::loadView('nomina.pdf_individual', compact(
            'usuario', 'horas_trabajadas', 'total'
        ));

        return $pdf->download('nomina_'.$usuario->name.'_'.$request->fecha_inicio.'_a_'.$request->fecha_fin.'.pdf');
    }
}
