<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nómina de {{ $usuario->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
    </style>
</head>
<body>
<h2>Nómina de {{ $usuario->name }}</h2>
<p><strong>Empleado:</strong> {{ $usuario->numero_empleado }}</p>
<p><strong>Puesto:</strong> {{ $usuario->puesto ? $usuario->puesto->nombre : '-' }}</p>
<p><strong>Horas trabajadas:</strong> {{ $horas_trabajadas }}</p>
<p><strong>Total a pagar:</strong> ${{ number_format($total, 2) }}</p>
<p><strong>Periodo:</strong> {{ request('fecha_inicio') }} a {{ request('fecha_fin') }}</p>
</body>
</html>
