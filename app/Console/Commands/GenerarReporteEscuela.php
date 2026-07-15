<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class GenerarReporteEscuela extends Command
{
    protected $signature   = 'reporte:escuela {codEscuela} {token}';
    protected $description = 'Genera PDFs por docente de una escuela y los comprime en ZIP';

    public function handle()
    {
        $codEscuela = $this->argument('codEscuela');
        $token      = $this->argument('token');
        $cacheKey   = 'reporte_progreso_' . $token;

        try {

            // ================================================
            // DATOS ESCUELA
            // ================================================
            Cache::put($cacheKey, [
                'estado'  => 'procesando',
                'mensaje' => 'Consultando base de datos...',
                'actual'  => 0,
                'total'   => 0,
                'token'   => $token,
            ], now()->addMinutes(30));

            $escuela = DB::table('matricula')
                ->where('COD_ESCUELA', $codEscuela)
                ->value('NOM_ESCUELA');

            if (!$escuela) {
                Cache::put($cacheKey, [
                    'estado'  => 'error',
                    'mensaje' => 'La escuela no existe.',
                    'actual'  => 0,
                    'total'   => 0,
                    'token'   => $token,
                ], now()->addMinutes(5));
                return;
            }

            $facultad = DB::table('matricula')
                ->where('COD_ESCUELA', $codEscuela)
                ->value('FACULTAD') ?? 'FACULTAD NO REGISTRADA';

            // ================================================
            // QUERY
            // ================================================
            Cache::put($cacheKey, [
                'estado'  => 'procesando',
                'mensaje' => 'Obteniendo respuestas de encuestas...',
                'actual'  => 0,
                'total'   => 0,
                'token'   => $token,
            ], now()->addMinutes(30));

            $datos = DB::table('enc_respuestas as r')
                ->join('matricula as m', function ($join) {
                    $join->on('r.cod_alu', '=', 'm.COD_ALUMNO')
                        ->on('r.cod_cur', '=', 'm.COD_CURSO')
                        ->on('r.cod_pro', '=', 'm.COD_PRO')
                        ->on(DB::raw('TRIM(r.turno)'), '=', DB::raw('TRIM(m.COD_TURNO)'));
                })
                ->join('enc_pregunta as p', 'r.cod_pre', '=', 'p.cod_pre')
                ->join('enc_area as a', 'p.cod_area', '=', 'a.cod_area')
                ->select(
                    'm.COD_PRO',
                    'm.PROFESOR as docente',
                    'm.DES_CURSO as curso',
                    'm.COD_TURNO as turno',
                    'a.cod_area',
                    'a.nom_area',
                    'p.nom_pre as pregunta',
                    DB::raw('SUM(r.cod_alt = 1) as n1'),
                    DB::raw('SUM(r.cod_alt = 2) as n2'),
                    DB::raw('SUM(r.cod_alt = 3) as n3'),
                    DB::raw('SUM(r.cod_alt = 4) as n4'),
                    DB::raw('SUM(r.cod_alt = 5) as n5'),
                    DB::raw('COUNT(r.cod_alt) as total_respuestas'),
                    DB::raw('ROUND(
                        (
                            (
                                SUM(r.cod_alt = 1) * 1 +
                                SUM(r.cod_alt = 2) * 2 +
                                SUM(r.cod_alt = 3) * 3 +
                                SUM(r.cod_alt = 4) * 4 +
                                SUM(r.cod_alt = 5) * 5
                            )
                            /
                            NULLIF(
                                SUM(r.cod_alt = 1) +
                                SUM(r.cod_alt = 2) +
                                SUM(r.cod_alt = 3) +
                                SUM(r.cod_alt = 4) +
                                SUM(r.cod_alt = 5),
                            0)
                        ) * 4
                    , 2) as nota_item_20')
                )
                ->where('m.COD_ESCUELA', $codEscuela)
                ->groupBy(
                    'm.COD_PRO', 'm.PROFESOR', 'm.DES_CURSO', 'm.COD_TURNO',
                    'a.cod_area', 'a.nom_area', 'p.nom_pre'
                )
                ->orderBy('m.PROFESOR')
                ->orderBy('m.DES_CURSO')
                ->orderBy('m.COD_TURNO')
                ->orderBy('a.cod_area')
                ->orderBy('p.nom_pre')
                ->get();

            // ================================================
            // AGRUPACIÓN
            // ================================================
            $agrupado = $datos
                ->groupBy('COD_PRO')
                ->map(function ($itemsPorDocente) {

                    $docente = $itemsPorDocente->first()->docente;

                    $cursos = $itemsPorDocente->groupBy('curso')->map(function ($itemsCurso) {

                        return $itemsCurso->groupBy('turno')->map(function ($itemsTurno) {

                            $preguntasPorArea = $itemsTurno->groupBy('nom_area');
                            $encuestados      = $itemsTurno->first()->total_respuestas ?? 0;

                            $dataCurso = app(\App\Http\Controllers\ReportePDFController::class)
                                ->calcularPromedioCurso($preguntasPorArea, $encuestados);

                            $labels = [];
                            $notas  = [];

                            foreach ($itemsTurno as $item) {
                                $labels[] = mb_strimwidth($item->pregunta, 0, 55, '...');
                                $notas[]  = round($item->nota_item_20, 2);
                            }

                            $alturaChart = max(260, count($labels) * 22);

                            $chartConfig = [
                                'type' => 'horizontalBar',
                                'data' => [
                                    'labels'   => $labels,
                                    'datasets' => [[
                                        'data'            => $notas,
                                        'backgroundColor' => '#2563eb',
                                        'borderColor'     => '#1e40af',
                                        'borderWidth'     => 1,
                                        'barThickness'    => 12,
                                    ]]
                                ],
                                'options' => [
                                    'responsive' => false,
                                    'legend'     => ['display' => false],
                                    'layout'     => ['padding' => ['right' => 25, 'left' => 5, 'top' => 5, 'bottom' => 0]],
                                    'scales' => [
                                        'xAxes' => [['ticks' => ['beginAtZero' => true, 'max' => 20, 'fontSize' => 9], 'gridLines' => ['color' => '#dbeafe']]],
                                        'yAxes' => [['ticks' => ['fontSize' => 8], 'gridLines' => ['display' => false]]],
                                    ],
                                    'plugins' => [
                                        'datalabels' => [
                                            'display' => true, 'anchor' => 'end', 'align' => 'right',
                                            'offset' => 2, 'color' => '#111827',
                                            'font' => ['size' => 8, 'weight' => 'bold'],
                                            'formatter' => 'function(value){ return value.toFixed(1); }',
                                        ]
                                    ],
                                ],
                            ];

                            $url = 'https://quickchart.io/chart?width=700&height='
                                . $alturaChart
                                . '&backgroundColor=white&format=png&c='
                                . urlencode(json_encode($chartConfig));

                            try {
                                $imgData       = file_get_contents($url);
                                $graficoBarras = 'data:image/png;base64,' . base64_encode($imgData);
                            } catch (\Exception $e) {
                                $graficoBarras = null;
                            }

                            $dataCurso['graficoBarras'] = $graficoBarras;

                            return $dataCurso;
                        });
                    });

                    return ['docente' => $docente, 'cursos' => $cursos];
                });

            // ================================================
            // GENERAR PDFs CON PROGRESO
            // ================================================
            $tmpFolder     = storage_path('app/temp_reportes/' . $codEscuela . '_' . time());
            $totalDocentes = $agrupado->count();
            $actual        = 0;

            File::makeDirectory($tmpFolder, 0755, true, true);

            foreach ($agrupado as $codPro => $info) {

                $docente     = $info['docente'];
                $docenteFile = strtoupper(str_replace(
                    [' ', 'Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ'],
                    ['_', 'A', 'E', 'I', 'O', 'U', 'N'],
                    $docente
                ));

                $actual++;

                Cache::put($cacheKey, [
                    'estado'  => 'pdfs',
                    'mensaje' => 'Generando PDF: ' . $docente,
                    'actual'  => $actual,
                    'total'   => $totalDocentes,
                    'token'   => $token,
                ], now()->addMinutes(30));

                $pdf = Pdf::loadView('reportes.estudiantes.por_escuela_docente', [
                    'escuela'     => $escuela,
                    'cod_escuela' => $codEscuela,
                    'docente'     => $docente,
                    'facultad'    => $facultad,
                    'cursos'      => $info['cursos'],
                ]);

                File::put(
                    $tmpFolder . '/REPORTE_' . $docenteFile . '_' . $codPro . '_' . $codEscuela . '.pdf',
                    $pdf->output()
                );
            }

            // ================================================
            // CREAR ZIP
            // ================================================
            Cache::put($cacheKey, [
                'estado'  => 'zip',
                'mensaje' => 'Comprimiendo archivos...',
                'actual'  => $totalDocentes,
                'total'   => $totalDocentes,
                'token'   => $token,
            ], now()->addMinutes(30));

            $zipName = 'REPORTES_' . strtoupper($codEscuela) . '_' . date('Ymd_His') . '.zip';
            $zipPath = storage_path('app/temp_reportes/' . $zipName);

            $zip = new \ZipArchive();
            $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

            foreach (File::files($tmpFolder) as $file) {
                $zip->addFile($file->getPathname(), $file->getFilename());
            }
            $zip->close();

            File::deleteDirectory($tmpFolder);

            // ================================================
            // LISTO
            // ================================================
            Cache::put($cacheKey, [
                'estado'  => 'listo',
                'mensaje' => '¡Reporte listo para descargar!',
                'actual'  => $totalDocentes,
                'total'   => $totalDocentes,
                'token'   => $token,
                'zipName' => $zipName,
            ], now()->addMinutes(10));

        } catch (\Exception $e) {

            Cache::put($cacheKey, [
                'estado'  => 'error',
                'mensaje' => 'Error: ' . $e->getMessage(),
                'actual'  => 0,
                'total'   => 0,
                'token'   => $token,
            ], now()->addMinutes(5));
        }
    }
}