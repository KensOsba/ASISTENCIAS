<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nómina del {{ $request->fecha_inicio }} al {{ $request->fecha_fin }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h3>Nómina del {{ $request->fecha_inicio }} al {{ $request->fecha_fin }}</h3>
    <table>
        <thead>
            <tr>
                <th>Empleado</th>
                <th>Puesto</th>
                <th>Horas Trabajadas</th>
                <th>Salario por Hora</th>
                <th>Total a Pagar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nominas as $nomina)
            <tr>
                <td>{{ $nomina['usuario']->name }}</td>
                <td>{{ $nomina['usuario']->puesto ? $nomina['usuario']->puesto->nombre : '-' }}</td>
                <td>{{ number_format($nomina['horas_trabajadas'], 2) }}</td>
                <td>${{ $nomina['usuario']->puesto ? number_format($nomina['usuario']->puesto->salario_hora, 2) : '0.00' }}</td>
                <td>${{ number_format($nomina['total'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
