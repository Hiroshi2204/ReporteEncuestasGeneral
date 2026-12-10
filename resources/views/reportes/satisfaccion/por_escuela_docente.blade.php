<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reporte - {{ $docente }}</title>

    <style>
        /* =========================
           PÁGINA
        ========================== */
        @page {
            size: A4;
            margin: 82px 18px 45px 18px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 7.3px;
            color: #1e293b;
            line-height: 1.05;
            margin: 0;
            padding: 0;
        }

        /* =========================
           HEADER
        ========================== */
        header {
            position: fixed;
            top: -80px;
            left: 0;
            right: 0;
            height: 75px;
            border-bottom: 2px solid #0f172a;
            background: #ffffff;
            padding-bottom: 4px;
        }

        .titulo {
            text-align: center;
            color: #0f172a;
        }

        .titulo h1 {
            margin: 0;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .titulo h2 {
            margin: 1px 0;
            font-size: 8px;
            color: #1e3a8a;
        }

        .titulo h3 {
            margin-top: 3px;
            font-size: 7px;
            background: #1e3a8a;
            color: white;
            display: inline-block;
            padding: 3px 10px;
            border-radius: 10px;
        }

        /* =========================
           FOOTER
        ========================== */
        footer {
            position: fixed;
            bottom: -38px;
            left: 0;
            right: 0;
            height: 32px;
            border-top: 1px solid #1e3a8a;
            text-align: center;
            font-size: 6.2px;
            padding-top: 4px;
            color: #475569;
            background: white;
        }

        .page-number:before {
            content: "Página " counter(page) " de " counter(pages);
        }

        /* =========================
           CONTENIDO
        ========================== */
        main {
            margin-top: 2px;
        }

        .contenedor {
            border: 1px solid #bfdbfe;
            border-radius: 5px;
            margin-bottom: 8px;
            page-break-inside: avoid;
        }

        /* =========================
           RESPONSABLE
        ========================== */
        .docente-bar {
            background: #1e3a8a;
            color: white;
            padding: 4px 8px;
            font-size: 8px;
            font-weight: bold;
            border-radius: 4px 4px 0 0;
        }

        /* =========================
           RESPONSABLE / INFO
        ========================== */
        .info {
            background: #eff6ff;
            padding: 6px 10px;
            border-bottom: 1px solid #bfdbfe;
            display: table;
            width: 100%;
        }

        .info-item {
            display: table-cell;
            text-align: center;
            padding: 3px 6px;
        }

        .info-item .label {
            font-size: 6.5px;
            color: #1e3a8a;
            font-weight: bold;
            text-transform: uppercase;
            display: block;
        }

        .info-item .valor {
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
        }

        .info-item.encuestados .valor {
            color: #16a34a;
        }

        .info-item.no-encuestados .valor {
            color: #dc2626;
        }

        /* =========================
           TABLA
        ========================== */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #1e3a8a;
            color: white;
            padding: 3px 2px;
            font-size: 6.5px;
            border: 1px solid #93c5fd;
            text-align: center;
        }

        tbody td {
            border: 1px solid #dbeafe;
            padding: 2px 3px;
            font-size: 6.5px;
            text-align: center;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background: #f8fbff;
        }

        .area {
            background: #dbeafe;
            color: #1e3a8a;
            font-weight: bold;
            text-align: center;
            font-size: 6.5px;
        }

        .pregunta {
            text-align: left;
            font-size: 6.3px;
            line-height: 1;
        }

        .nota {
            font-weight: bold;
            color: #0f172a;
            background: #f1f5f9;
        }

        .num-valor {
            font-weight: bold;
            color: #0f172a;
        }

        .num-porcentaje {
            display: block;
            font-size: 5.6px;
            color: #64748b;
            font-weight: normal;
        }

        /* =========================
           RESUMEN
        ========================== */
        .resumen {
            margin-top: 2px;
        }

        .resumen td {
            background: #dbeafe;
            border: 1px solid #93c5fd;
            padding: 4px 3px;
            text-align: center;
            font-size: 6.5px;
            font-weight: bold;
            color: #1e3a8a;
        }

        /* =========================
           GRÁFICO
        ========================== */
        .grafico {
            margin-top: 4px;
            text-align: center;
        }

        .grafico img {
            width: 100%;
            height: 290px;
            object-fit: contain;
        }

        /* =========================
           PROMEDIO FINAL
        ========================== */
        .promedio-final {
            margin-top: 4px;
            background: #0f172a;
            color: white;
            text-align: center;
            padding: 6px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 0 0 4px 4px;
        }

        .promedio-final span {
            color: #93c5fd;
            font-size: 11px;
        }

        /* =========================
           EVITAR CORTES
        ========================== */
        thead {
            display: table-header-group;
        }

        tr,
        td,
        th {
            page-break-inside: avoid;
        }
    </style>

</head>

<body>

    <!-- HEADER -->
    <header>
        <div class="titulo">
            <h1>UNIVERSIDAD NACIONAL DEL CALLAO</h1>
            <h2>{{ $facultad }}</h2>
            <h2>Escuela Profesional de {{ $escuela }}</h2>
            <h3>ENCUESTA DE SATISFACCION ESTUDIANTIL UNAC 2026-B</h3>
        </div>
    </header>

    <!-- FOOTER -->
    <footer>

        <strong>LEYENDA:</strong>

        1 = Muy insatisfecho |
        2 = Insatisfecho |
        3 = Ni satisfecho ni insatisfecho |
        4 = Satisfecho |
        5 = Muy satisfecho

        <!-- &nbsp;&nbsp;&nbsp;

        <span class="page-number"></span> -->

    </footer>

    <!-- CONTENIDO -->
    <main>

        @foreach($cursos as $curso => $turnos)
        @foreach($turnos as $turno => $data)

        <div class="contenedor">

            <!-- DOCENTE -->
            <div class="docente-bar">
                RESPONSABLE: {{ $docente }}
            </div>

            <!-- INFO -->
            <div class="info">

                <div class="info-item">
                    <span class="label">Total</span>
                    <span class="valor">{{ $data['totalMatriculados'] }}</span>
                </div>

                <div class="info-item encuestados">
                    <span class="label">Encuestados</span>
                    <span class="valor">
                        {{ $data['totalEncuestados'] }}
                        ({{ $data['porcentajeEncuestados'] }}%)
                    </span>
                </div>

                <div class="info-item no-encuestados">
                    <span class="label">No Encuestados</span>
                    <span class="valor">
                        {{ $data['totalNoEncuestados'] }}
                        ({{ $data['porcentajeNoEncuestados'] }}%)
                    </span>
                </div>

            </div>

            <!-- TABLA -->
            <table>

                <thead>
                    <tr>
                        <th width="13%">Área</th>
                        <th width="45%">Pregunta</th>
                        <th width="8.4%">1</th>
                        <th width="8.4%">2</th>
                        <th width="8.4%">3</th>
                        <th width="8.4%">4</th>
                        <th width="8.4%">5</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($data['areas'] as $area => $infoArea)
                    @foreach($infoArea['preguntas'] as $i => $p)

                    <tr>

                        @if($i == 0)
                        <td class="area"
                            rowspan="{{ count($infoArea['preguntas']) }}">

                            {{ $area }}

                        </td>
                        @endif

                        <td class="pregunta">
                            {{ $p->pregunta }}
                        </td>

                        <td>
                            <span class="num-valor">{{ $p->n1 }}</span>
                            <span class="num-porcentaje">({{ $p->p1 }}%)</span>
                        </td>

                        <td>
                            <span class="num-valor">{{ $p->n2 }}</span>
                            <span class="num-porcentaje">({{ $p->p2 }}%)</span>
                        </td>

                        <td>
                            <span class="num-valor">{{ $p->n3 }}</span>
                            <span class="num-porcentaje">({{ $p->p3 }}%)</span>
                        </td>

                        <td>
                            <span class="num-valor">{{ $p->n4 }}</span>
                            <span class="num-porcentaje">({{ $p->p4 }}%)</span>
                        </td>

                        <td>
                            <span class="num-valor">{{ $p->n5 }}</span>
                            <span class="num-porcentaje">({{ $p->p5 }}%)</span>
                        </td>

                    </tr>

                    @endforeach
                    @endforeach

                </tbody>

            </table>

            <!-- RESUMEN -->
            <!-- <table class="resumen">

                <tr>

                    @foreach($data['areas'] as $area => $infoArea)

                    <td>

                        {{ $area }}

                        <br><br>

                        <span style="font-size:8px; color:#0f172a;">

                            {{ number_format($infoArea['promedio'], 2) }}

                        </span>

                    </td>

                    @endforeach

                </tr>

            </table> -->

            <!-- GRÁFICO -->
            <!-- @if(isset($data['graficoBarras']))
            <div class="grafico">

                <img src="{{ $data['graficoBarras'] }}">

            </div>
            @endif -->

            <!-- PROMEDIO FINAL -->
            <!-- <div class="promedio-final">

                PROMEDIO GENERAL:

                <span>

                    {{ number_format($data['promedioFinal'], 2) }}

                </span>

            </div> -->

        </div>

        @endforeach
        @endforeach

    </main>

</body>

</html>