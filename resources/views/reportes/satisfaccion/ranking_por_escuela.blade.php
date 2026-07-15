<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ranking Docentes – {{ $escuela }}</title>

    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #1f2937;
        }

        h1 {
            font-size: 15px;
            margin: 0;
            color: #003366;
        }

        h2 {
            font-size: 13px;
            color: #0b0c0c;
            margin: 2px 0;
            font-weight: normal;
        }

        h3 {
            font-size: 13px;
            margin: 18px 0 6px;
            border-bottom: 2px solid #003366;
            padding-bottom: 4px;
            color: #003366;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        th {
            background: #003366;
            color: #fff;
            padding: 7px 10px;
            text-align: left;
            font-size: 12px;
        }

        td {
            padding: 5px 6px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 11px;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        .pos {
            width: 25px;
            text-align: center;
            font-weight: bold;
        }

        .docente {
            width: 25%;
        }

        .curso {
            width: 38%;
        }

        .turno {
            width: 50px;
            text-align: center;
        }

        .nota {
            width: 55px;
            text-align: center;
            font-weight: bold;
        }

        .enc {
            width: 65px;
            text-align: center;
        }

        .seccion-baja {
            margin-top: 30px;
        }

        .aviso {
            background: #fef9c3;
            border-left: 4px solid #eab308;
            padding: 8px 12px;
            font-size: 12px;
            margin-bottom: 10px;
            border-radius: 4px;
        }

        .codigo-escuela {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 12px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 15px;
            font-size: 11px;
            font-weight: bold;
        }

        .encabezado {
            margin-bottom: 15px;
        }

        .linea-unac {
            border-top: 3px solid #003366;
            border-bottom: 1px solid #93c5fd;
            margin-top: 10px;
            margin-bottom: 15px;
        }

        .titulo-reporte {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 75px;
        }
    </style>
</head>

<body>

    <!-- ENCABEZADO INSTITUCIONAL -->
    <table style="border:none; margin-bottom:0;">
        <tr>
            <td style="width:90px; border:none; text-align:center;">
                <img src="{{ resource_path('views/img/logo_original.png') }}" class="logo">
            </td>

            <td style="border:none; text-align:center;">
                <div style="font-size:16px; font-weight:bold; color:#003366;">
                    UNIVERSIDAD NACIONAL DEL CALLAO
                </div>

                <div style="font-size:12px; font-weight:bold; color:#003366;">
                    Oficina de tecnología de la información (OTI)
                </div>
            </td>
        </tr>
    </table>

    <!-- <div class="linea-unac"></div> -->

    <!-- TITULO -->
    <div class="titulo-reporte">
        <h1>EVALUACIÓN ELECTRÓNICA DE ESTUDIANTES DE PREGRADO A LOS DOCENTES 2026-A</h1>

        <h2>{{ $facultad }}</h2>

        <h2>Escuela Profesional de {{ $escuela }}</h2>

        <!-- <div class="codigo-escuela">
            Periodo Académico 2026-A
        </div> -->
    </div>

    <!-- RANKING PRINCIPAL -->

    @if($rankingValido->isEmpty())
        <p>No hay docentes con 10 o más encuestados.</p>
    @else

    <table>
        <thead>
            <tr>
                <th class="pos">#</th>
                <th class="docente">Docente</th>
                <th style="width:50%;">Curso</th>
                <th class="nota">Nota /20</th>
                <th class="enc">Encuestados</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rankingValido as $i => $d)
            <tr>
                <td class="pos">{{ $i + 1 }}</td>
                <td class="docente">{{ $d['docente'] }}</td>
                <td>{{ $d['curso'] }} - {{ $d['turno'] }}  (<span style="font-size:9px;">{{ $d['cod_cur'] }}</span>)</td>
                <td class="nota">{{ number_format($d['nota'], 2) }}</td>
                <td class="enc">{{ $d['total_encuestados'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- @endif -->

    <!-- DOCENTES CON MUESTRA BAJA -->
    <!-- <div class="seccion-baja">

        <h3>Docentes con muestra baja (menos de 10 encuestados)</h3>

        <div class="aviso">
            Los siguientes docentes tienen menos de 10 alumnos encuestados.
            Sus resultados son referenciales y no forman parte del ranking oficial.
        </div>

        @if($rankingBajo->isEmpty())

        <p>No hay docentes en esta categoría.</p>

        @else

        <table>
            <thead>
                <tr>
                    <th class="docente">Docente</th>
                    <th style="width:50%;">Curso</th>
                    <th class="nota">Nota /20</th>
                    <th class="enc">Encuestados</th>
                </tr>
            </thead>

            <tbody>
                @foreach($rankingBajo as $d)
                <tr>
                    <td>{{ $d['docente'] }}</td>
                    <td>{{ $d['curso'] }} - {{ $d['turno'] }}  (<span style="font-size:9px;">{{ $d['cod_cur'] }}</span>)</td>
                    <td class="nota">{{ number_format($d['nota'], 2) }}</td>
                    <td class="enc">{{ $d['total_encuestados'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @endif

    </div> -->

    <div style="
        margin-top:30px;
        border-top:1px solid #d1d5db;
        padding-top:8px;
        text-align:center;
        font-size:10px;
        color:#6b7280;
    ">
        Universidad Nacional del Callao – Sistema desarrollado por la Oficina de Tecnología de la Información (OTI)<br>
    </div>

</body>
</html>