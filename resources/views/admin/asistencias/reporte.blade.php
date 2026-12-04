
@php
    use Carbon\Carbon;

    $registros = collect($asistencias ?? []);

    // Empleados únicos
    $empleadosUnicos = $registros
        ->map(fn($registro) => $registro->empleado)
        ->filter()
        ->unique('id')
        ->values();

    // Tipo de reporte
    $esReporteDepartamento = $esReporteDepartamento ?? false;

    $esIndividual = $empleadosUnicos->count() === 1
        && !$esReporteDepartamento;

    $empleadoUnico = $esIndividual
        ? $empleadosUnicos->first()
        : null;

    // Departamentos
    $departamentos = $empleadosUnicos
        ->map(fn($empleado) => $empleado->departamento->nombre ?? null)
        ->filter()
        ->unique()
        ->values();

    $nombreDepartamento = null;

    if (isset($departamento)) {
        $nombreDepartamento = is_object($departamento)
            ? ($departamento->nombre ?? null)
            : $departamento;
    } elseif ($departamentos->count() === 1) {
        $nombreDepartamento = $departamentos->first();
    }

    // Título
    $tituloReporte = $esIndividual
        ? 'Reporte Individual de Asistencias'
        : ($esReporteDepartamento
            ? 'Reporte de Asistencias por Departamento'
            : 'Reporte General de Asistencias');

    // Fechas
    $fechas = $registros->map(function ($registro) {
        $fecha = $registro->fecha ?? $registro->created_at;
        return $fecha ? Carbon::parse($fecha) : null;
    })->filter();

    $fechaInicioReporte = isset($fechaInicio)
        ? Carbon::parse($fechaInicio)
        : $fechas->min();

    $fechaFinReporte = isset($fechaFin)
        ? Carbon::parse($fechaFin)
        : $fechas->max();

    // Resumen
    $totalPresentes = $registros->where('estado', 'presente')->count();
    $totalRetardos = $registros->where('estado', 'retardo')->count();
    $totalFaltas = $registros->where('estado', 'falta')->count();
    $totalPermisos = $registros->where('estado', 'permiso')->count();
    $totalVacaciones = $registros->where('estado', 'vacaciones')->count();
    $totalIncapacidades = $registros->where('estado', 'incapacidad')->count();
    $totalLibres = $registros->where('estado', 'libre')->count();
    $totalFestivos = $registros->where('estado', 'festivo')->count();
    $totalSinRegistro = $registros->where('estado', 'sin registro')->count();

    $totalMinutosRetardo = $registros
        ->where('estado', 'retardo')
        ->sum('minutos_retardo');

    $totalHorasTrabajadas = $registros->sum('horas_trabajadas');
@endphp

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <title>{{ $tituloReporte }}</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 25px 28px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #000;
            margin: 0;
            padding: 0;
            line-height: 1.3;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            font-size: 19px;
            margin: 0 0 4px 0;
        }

        h3 {
            color: #2c3e50;
            font-size: 11px;
            margin: 12px 0 7px 0;
        }

        p {
            margin: 5px 0;
            line-height: 1.3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 9px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 6px 5px;
            color: #000;
        }

        th {
            background-color: #ecf0f1;
            color: #2c3e50;
            text-align: center;
            font-size: 9px;
        }

        td {
            text-align: center;
            font-size: 9px;
        }

        .encabezado,
        .encabezado td {
            border: none;
            padding: 0;
        }

        .encabezado {
            margin-bottom: 15px;
        }

        .detalle {
            table-layout: fixed;
        }

        .detalle th,
        .detalle td {
            padding: 7px 3px;
            font-size: 8px;
            vertical-align: middle;
        }

        .detalle-general th,
        .detalle-general td {
            font-size: 7px;
            padding: 6px 2px;
        }

        .resumen {
            margin-top: 4px;
        }

        .resumen th,
        .resumen td {
            padding: 6px;
            font-size: 9px;
        }

        .resumen th {
            text-align: left;
        }

        .observaciones {
            text-align: left;
            padding: 8px;
            line-height: 1.4;
        }

        .firma-container {
            margin-top: 25px;
            margin-bottom: 5px;
            page-break-inside: avoid;
        }

        .firma {
            width: 45%;
            border: none;
            text-align: center;
            padding: 0 15px;
        }

        .linea-firma {
            border-top: 1px solid #000;
            padding-top: 8px;
        }

        .footer {
            font-size: 8px;
            color: #7f8c8d;
            text-align: center;
            margin-top: 12px;
            padding: 0;
            line-height: 1.5;
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    {{-- ENCABEZADO --}}

    <table class="encabezado">
        <tr>
            <td style="width: 50%; text-align: left;">
                <img
                    src="{{ public_path('img/logos/svg/logo-recuadro.svg') }}"
                    style="width: 10rem;">
            </td>

            <td style="width: 50%; text-align: right;">
                <h2 style="font-size: 18px; text-align: right;">
                    Cheko
                </h2>
            </td>
        </tr>

        <tr>
            <td colspan="2" style="text-align: center; padding-top: 10px;">
                <p style="font-size: 13px;">
                    {{ $tituloReporte }}
                </p>
            </td>
        </tr>
    </table>


    {{-- INFORMACIÓN DEL REPORTE --}}

    <h3>
        {{ $esIndividual ? 'Datos del empleado' : 'Información del reporte' }}
    </h3>

    <table>
        <tbody>

            @if($esIndividual && $empleadoUnico)

                <tr>
                    <th>N. Empleado</th>
                    <td>{{ $empleadoUnico->n_empleado }}</td>

                    <th>Departamento</th>
                    <td>
                        {{ $empleadoUnico->departamento->nombre ?? 'N/A' }}
                    </td>
                </tr>

                <tr>
                    <th>Nombre</th>
                    <td colspan="3">
                        {{ $empleadoUnico->nombres }}
                        {{ $empleadoUnico->apellido_paterno }}
                        {{ $empleadoUnico->apellido_materno }}
                    </td>
                </tr>

            @else

                <tr>
                    <th>Tipo de reporte</th>
                    <td>
                        {{ $esReporteDepartamento ? 'Por departamento' : 'General' }}
                    </td>

                    <th>
                        {{ $esReporteDepartamento ? 'Departamento' : 'Empleados' }}
                    </th>

                    <td>
                        {{ $esReporteDepartamento
                            ? ($nombreDepartamento ?? 'Departamento')
                            : $empleadosUnicos->count() . ' empleados' }}
                    </td>
                </tr>

            @endif

            <tr>
                <th>Periodo</th>
                <td>
                    @if($fechaInicioReporte && $fechaFinReporte)
                        {{ $fechaInicioReporte->format('d/m/Y') }}
                        al
                        {{ $fechaFinReporte->format('d/m/Y') }}
                    @else
                        No especificado
                    @endif
                </td>

                <th>Generado</th>
                <td>{{ now()->format('d/m/Y H:i') }}</td>
            </tr>

        </tbody>
    </table>


    {{-- DESCRIPCIÓN --}}

    @if($esIndividual && $empleadoUnico)

        <p>
            Hola, {{ $empleadoUnico->nombres }}.
        </p>

        <p>
            Este documento contiene el registro de tus asistencias,
            entradas, salidas, retardos, faltas, permisos, vacaciones
            e incapacidades correspondientes al periodo indicado.
        </p>

    @else

        <p>
            Este documento contiene el concentrado de registros de
            asistencia correspondientes al periodo indicado.

            @if($esReporteDepartamento)
                Los registros corresponden al departamento de
                {{ $nombreDepartamento ?? 'seleccionado' }}.
            @else
                Se incluyen los empleados contemplados en los filtros
                seleccionados para generar este reporte.
            @endif
        </p>

    @endif

    {{-- DETALLE DE ASISTENCIAS --}}

    <h3>Detalle de asistencias</h3>

    <table class="detalle {{ !$esIndividual ? 'detalle-general' : '' }}">

        <thead>
            <tr>

                @if(!$esIndividual)
                    <th>N. Empleado</th>
                    <th>Nombre</th>
                    <th>Departamento</th>
                @endif

                <th>Fecha</th>
                <th>Día</th>
                <th>Hora de entrada</th>
                <th>Hora de salida</th>
                <th>Estado</th>
                <th>Minutos de retardo</th>

            </tr>
        </thead>

        <tbody>

            @forelse($registros as $asistencia)

                @php
                    $empleado = $asistencia->empleado;

                    $fechaRegistro = $asistencia->fecha
                        ?? $asistencia->created_at;

                    $fecha = $fechaRegistro
                        ? Carbon::parse($fechaRegistro)
                        : null;

                    $estado = strtolower(trim($asistencia->estado ?? ''));

                    $finDeSemana = $estado === 'libre'
                        && !$asistencia->hora_entrada
                        && !$asistencia->hora_salida
                        && $fecha
                        && in_array($fecha->dayOfWeekIso, [6, 7]);

                    $colorEstado = match($estado) {
                        'presente' => 'green',
                        'retardo' => '#ca8a04',
                        'falta', 'sin registro' => 'red',
                        'vacaciones' => 'blue',
                        'permiso' => 'purple',
                        'incapacidad' => '#0891b2',
                        'libre' => '#0891b2',
                        'festivo' => 'gray',
                        default => '#6b7280',
                    };

                    $textoEstado = match($estado) {
                        'presente' => 'Presente',
                        'retardo' => 'Retardo',
                        'falta' => 'Falta',
                        'vacaciones' => 'Vacaciones',
                        'permiso' => 'Permiso',
                        'incapacidad' => 'Incapacidad',
                        'libre' => 'Libre',
                        'festivo' => 'Festivo',
                        'sin registro' => 'Sin registro',
                        default => ucfirst($estado),
                    };
                @endphp

                <tr>

                    @if(!$esIndividual)

                        <td>{{ $empleado->n_empleado ?? '-' }}</td>

                        <td>
                            {{ $empleado
                                ? $empleado->nombres . ' ' .
                                  $empleado->apellido_paterno . ' ' .
                                  $empleado->apellido_materno
                                : 'N/A' }}
                        </td>

                        <td>
                            {{ $empleado->departamento->nombre ?? 'N/A' }}
                        </td>

                    @endif

                    <td>
                        {{ $fecha ? $fecha->format('d/m/Y') : '-' }}
                    </td>

                    <td>
                        {{ $fecha
                            ? $fecha->locale('es')->translatedFormat('l')
                            : '-' }}
                    </td>

                    <td>
                        @if($estado === 'libre')
                            {{ $finDeSemana ? 'Fin de semana' : 'Libre' }}
                        @elseif($asistencia->hora_entrada)
                            {{ Carbon::parse($asistencia->hora_entrada)->format('H:i') }}
                        @else
                            <span style="color: red;">Sin registro</span>
                        @endif
                    </td>

                    <td>
                        @if($estado === 'libre')
                            {{ $finDeSemana ? 'Fin de semana' : 'Libre' }}
                        @elseif($asistencia->hora_salida)
                            {{ Carbon::parse($asistencia->hora_salida)->format('H:i') }}
                        @else
                            <span style="color: red;">Sin registro</span>
                        @endif
                    </td>

                    <td style="color: {{ $colorEstado }}; font-weight: bold;">
                        {{ $textoEstado }}
                    </td>

                    <td>
                        @if($estado === 'retardo')
                            {{ $asistencia->minutos_retardo ?? 0 }} min
                        @else
                            -
                        @endif
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="{{ $esIndividual ? 6 : 9 }}">
                        No se encontraron registros de asistencia.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    {{-- RESUMEN INDIVIDUAL --}}

    @if($esIndividual)

        <h3>Resumen de asistencia</h3>

        <table class="resumen">
            <tbody>

                <tr>
                    <th>Asistencias normales</th>
                    <td>{{ $totalPresentes }}</td>
                    <th>Retardos</th>
                    <td>{{ $totalRetardos }}</td>
                </tr>

                <tr>
                    <th>Faltas registradas</th>
                    <td>{{ $totalFaltas }}</td>
                    <th>Días sin registro</th>
                    <td>{{ $totalSinRegistro }}</td>
                </tr>

                <tr>
                    <th>Permisos</th>
                    <td>{{ $totalPermisos }}</td>
                    <th>Vacaciones</th>
                    <td>{{ $totalVacaciones }}</td>
                </tr>

                <tr>
                    <th>Incapacidades</th>
                    <td>{{ $totalIncapacidades }}</td>
                    <th>Días libres</th>
                    <td>{{ $totalLibres }}</td>
                </tr>

                <tr>
                    <th>Días festivos</th>
                    <td>{{ $totalFestivos }}</td>
                    <th>Minutos de retardo</th>
                    <td>{{ $totalMinutosRetardo }} min</td>
                </tr>

            </tbody>
        </table>

    @else

        {{-- RESUMEN GENERAL --}}

        <h3>Resumen general de asistencia</h3>

        <table class="resumen">
            <tbody>

                <tr>
                    <th>Total de registros</th>
                    <td>{{ $registros->count() }}</td>
                    <th>Empleados incluidos</th>
                    <td>{{ $empleadosUnicos->count() }}</td>
                </tr>

                <tr>
                    <th>Asistencias normales</th>
                    <td>{{ $totalPresentes }}</td>
                    <th>Retardos</th>
                    <td>{{ $totalRetardos }}</td>
                </tr>

                <tr>
                    <th>Faltas registradas</th>
                    <td>{{ $totalFaltas }}</td>
                    <th>Días sin registro</th>
                    <td>{{ $totalSinRegistro }}</td>
                </tr>

                <tr>
                    <th>Permisos</th>
                    <td>{{ $totalPermisos }}</td>
                    <th>Vacaciones</th>
                    <td>{{ $totalVacaciones }}</td>
                </tr>

                <tr>
                    <th>Incapacidades</th>
                    <td>{{ $totalIncapacidades }}</td>
                    <th>Días libres</th>
                    <td>{{ $totalLibres }}</td>
                </tr>

                <tr>
                    <th>Días festivos</th>
                    <td>{{ $totalFestivos }}</td>
                    <th>Minutos de retardo</th>
                    <td>{{ $totalMinutosRetardo }} min</td>
                </tr>

            </tbody>
        </table>

    @endif
