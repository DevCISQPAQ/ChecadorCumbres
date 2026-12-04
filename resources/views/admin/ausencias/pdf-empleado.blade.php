<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Ausencias</title>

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

        th,
        td {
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
            margin-bottom: 20px;
        }

        .subtitulo {
            font-size: 13px;
            text-align: center;
            margin: 0;
        }

        .detalle {
            table-layout: fixed;
        }

        .detalle th,
        .detalle td {
            padding: 7px 4px;
            font-size: 8px;
            vertical-align: middle;
        }

        .detalle th:nth-child(1) {
            width: 17%;
        }

        .detalle th:nth-child(2) {
            width: 15%;
        }

        .detalle th:nth-child(3) {
            width: 15%;
        }

        .detalle th:nth-child(4) {
            width: 10%;
        }

        .detalle th:nth-child(5) {
            width: 15%;
        }

        .detalle th:nth-child(6) {
            width: 28%;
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

        .footer {
            font-size: 8px;
            color: #7f8c8d;
            text-align: center;
            margin-top: 12px;
            padding: 0;
            line-height: 1.5;
            page-break-inside: avoid;
        }

        .saludo {
            margin: 7px 0;
        }

        .total {
            font-weight: bold;
            color: #2c3e50;
        }
    </style>
</head>

<body>

    {{-- ENCABEZADO CON LOGO --}}

    <table style="width: 100%; border: none; margin-bottom: 20px;">
        <tr>
            <td style="width: 50%; border: none; text-align: left;">

                <img
                    src="{{ public_path('img/logos/svg/logo-recuadro.svg') }}"
                    style="width: 10rem;">

            </td>

            <td style="width: 50%; border: none; text-align: right;">

                <h2 style="font-size: 18px; text-align: right;">
                    Cheko
                </h2>

            </td>
        </tr>

        <tr>
            <td colspan="2" style="border: none; text-align: center; padding-top: 10px;">

                <p style="font-size: 13px; text-align: center;">
                    Reporte de Ausencias
                </p>

            </td>
        </tr>
    </table>


    {{-- CÁLCULO DE DÍAS --}}

    @php

    $totalDias = 0;

    $totalVacaciones = 0;
    $totalPermisos = 0;
    $totalIncapacidades = 0;

    foreach ($ausencias as $ausencia) {

    $inicio = \Carbon\Carbon::parse($ausencia->fecha_inicio);
    $fin = \Carbon\Carbon::parse($ausencia->fecha_fin);

    $dias = $inicio->diffInDays($fin) + 1;

    $totalDias += $dias;

    switch (strtolower($ausencia->tipo)) {
    case 'vacaciones':
    $totalVacaciones += $dias;
    break;

    case 'permiso':
    $totalPermisos += $dias;
    break;

    case 'incapacidad':
    $totalIncapacidades += $dias;
    break;
    }

    }

    @endphp


    {{-- INFORMACIÓN DEL EMPLEADO --}}

    <h3>Datos del empleado</h3>

    <table>
        <tbody>

            <tr>
                <th>N. Empleado</th>

                <td>
                    {{ $empleado->n_empleado }}
                </td>

                <th>Departamento</th>

                <td>
                    {{ $empleado->departamento->nombre ?? 'N/A' }}
                </td>
            </tr>

            <tr>
                <th>Nombre</th>

                <td colspan="3">
                    {{ $empleado->nombres }}
                    {{ $empleado->apellido_paterno }}
                    {{ $empleado->apellido_materno }}
                </td>
            </tr>

            <tr>
                <th>Generado</th>

                <td>
                    {{ now()->format('d/m/Y H:i') }}
                </td>

                <th>Total de días</th>

                <td>
                    {{ $totalDias }} días
                </td>
            </tr>

        </tbody>
    </table>


    {{-- DESCRIPCIÓN --}}

    <p class="saludo">
        Hola, {{ $empleado->nombres }}.
    </p>

    <p>
        Este documento contiene el registro de tus ausencias,
        incluyendo vacaciones, permisos e incapacidades,
        así como sus respectivos periodos, duración y motivos.
    </p>


    {{-- DETALLE DE AUSENCIAS --}}

    <h3>Detalle de ausencias</h3>

    <table class="detalle">

        <thead>
            <tr>
                <th>Tipo</th>
                <th>Fecha de inicio</th>
                <th>Fecha de fin</th>
                <th>Días</th>
                <th>Estado</th>
                <th>Motivo</th>
            </tr>
        </thead>

        <tbody>

            @forelse($ausencias as $ausencia)

            @php

            $inicio = \Carbon\Carbon::parse(
            $ausencia->fecha_inicio
            );

            $fin = \Carbon\Carbon::parse(
            $ausencia->fecha_fin
            );

            $dias = $inicio->diffInDays($fin) + 1;

            if ($fin->lt(now()->startOfDay())) {

            $estado = 'Finalizada';
            $colorEstado = '#6b7280';

            } elseif (
            $inicio->lte(now()->startOfDay()) &&
            $fin->gte(now()->startOfDay())
            ) {

            $estado = 'En curso';
            $colorEstado = '#15803d';

            } else {

            $estado = 'Próxima';
            $colorEstado = '#2563eb';

            }

            $tipos = [
            'vacaciones' => 'Vacaciones',
            'permiso' => 'Permiso',
            'incapacidad' => 'Incapacidad',
            ];

            $tipo = $tipos[strtolower($ausencia->tipo)]
            ?? ucfirst($ausencia->tipo);

            @endphp

            <tr>

                <td>{{ $tipo }}</td>

                <td>
                    {{ $inicio->format('d/m/Y') }}
                </td>

                <td>
                    {{ $fin->format('d/m/Y') }}
                </td>

                <td>
                    {{ $dias }}
                </td>

                <td style="color: {{ $colorEstado }}; font-weight: bold;">
                    {{ $estado }}
                </td>

                <td>
                    {{ $ausencia->motivo ?: '-' }}
                </td>

            </tr>

            @empty

            <tr>
                <td colspan="6">
                    No tiene ausencias registradas.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>


    {{-- RESUMEN --}}

    <h3>Resumen de ausencias</h3>

    <table class="resumen">

        <tbody>

            <tr>
                <th>Total de días de ausencia</th>
                <td>{{ $totalDias }}</td>

                <th>Vacaciones</th>
                <td>{{ $totalVacaciones }}</td>
            </tr>

            <tr>
                <th>Permisos</th>
                <td>{{ $totalPermisos }}</td>

                <th>Incapacidades</th>
                <td>{{ $totalIncapacidades }}</td>
            </tr>

            <tr>
                <th>Total de registros</th>
                <td colspan="3">
                    {{ $ausencias->count() }}
                </td>
            </tr>

        </tbody>

    </table>


    {{-- OBSERVACIONES --}}

    <h3>Observaciones</h3>

    <table>

        <tr>
            <td class="observaciones">

                @php
                $hayObservaciones = false;
                @endphp

                @foreach($ausencias as $ausencia)

                @if(!empty($ausencia->motivo))

                @php
                $hayObservaciones = true;
                @endphp

                <strong>
                    {{ \Carbon\Carbon::parse($ausencia->fecha_inicio)->format('d/m/Y') }}
                    al
                    {{ \Carbon\Carbon::parse($ausencia->fecha_fin)->format('d/m/Y') }}:
                </strong>

                {{ $ausencia->motivo }}

                <br>

                @endif

                @endforeach

            </td>
        </tr>

    </table>


    {{-- ACUSE DE RECIBIDO --}}

    <h3>Acuse de recibido</h3>

    <p>
        Mediante mi firma hago constar que he recibido y revisado
        el presente reporte de ausencias correspondiente a los
        registros indicados. Mi firma acredita únicamente la
        recepción del documento y no implica necesariamente
        mi conformidad con todos los registros.
    </p>


    {{-- FIRMAS --}}

    <table style="margin-top: 25px; page-break-inside: avoid;">

        <tr>

            <td style="width: 45%; border: none; padding: 0 15px;">

                <div style="border-top: 1px solid #000; padding-top: 8px; text-align: center;">

                    {{ $empleado->nombres }}
                    {{ $empleado->apellido_paterno }}
                    {{ $empleado->apellido_materno }}

                    <br>

                    <strong>Firma del empleado</strong>

                </div>

            </td>

            <td style="width: 10%; border: none;"></td>

            <td style="width: 45%; border: none; padding: 0 15px;">

                <div style="border-top: 1px solid #000; padding-top: 8px; text-align: center;">

                    <strong>Nombre y firma</strong>

                    <br>

                    Recursos Humanos

                </div>

            </td>

        </tr>

    </table>


    {{-- PIE DE PÁGINA --}}

    <footer class="footer">

        <div>
            &copy; {{ date('Y') }} Cheko.
            Todos los derechos reservados.
        </div>

        <div>
            Documento generado automáticamente por el sistema.
        </div>

    </footer>

</body>

</html>