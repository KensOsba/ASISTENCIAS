<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asistencia;
use App\Models\Configuracion;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AsistenciaController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Administrador y supervisor ven todo
        if ($user->hasRole(['Administrador', 'Supervisor'])) {
            $asistencias = Asistencia::with('user')->orderBy('fecha', 'desc')->paginate(10);
        } else {
            // Empleado solo ve sus asistencias
            $asistencias = Asistencia::where('user_id', $user->id)
                ->orderBy('fecha', 'desc')
                ->paginate(10);
        }

        return view('asistencias.index', compact('asistencias'));
    }

    public function registrar(Request $request)
    {
        $user = Auth::user();
        $fecha = Carbon::today()->toDateString();
        $horaActual = Carbon::now()->toTimeString();

        // Buscar asistencia del día
        $asistencia = Asistencia::where('user_id', $user->id)
            ->where('fecha', $fecha)
            ->first();

        // Obtener jornada laboral configurada (por defecto 8 horas)
        $jornada_diaria = Configuracion::obtener('jornada_diaria', 8);

        if (!$asistencia) {
            // Registrar entrada
            Asistencia::create([
                'user_id' => $user->id,
                'fecha' => $fecha,
                'hora_entrada' => $horaActual,
                'latitud' => $request->latitud,
                'longitud' => $request->longitud,
                'estado' => 'Pendiente'
            ]);

            return back()->with('success', 'Entrada registrada correctamente.');
        } elseif (!$asistencia->hora_salida) {
            // Registrar salida
            $asistencia->update([
                'hora_salida' => $horaActual,
                'estado' => 'Completada',
                'latitud' => $request->latitud,
                'longitud' => $request->longitud,
            ]);

            // Calcular horas trabajadas
            $hora_entrada = strtotime($asistencia->hora_entrada);
            $hora_salida = strtotime($horaActual);
            $horas_trabajadas = ($hora_salida - $hora_entrada) / 3600;

            // Calcular horas extra
            $horas_extra = max(0, $horas_trabajadas - $jornada_diaria);

            // Guardar horas trabajadas y extra
            $asistencia->update([
                'horas_trabajadas' => $horas_trabajadas,
                'horas_extra' => $horas_extra,
            ]);

            return back()->with('success', "Salida registrada correctamente. Horas trabajadas: {$horas_trabajadas}, Horas extra: {$horas_extra}");
        } else {
            return back()->with('info', 'Ya registraste tu entrada y salida hoy.');
        }
    }
}
