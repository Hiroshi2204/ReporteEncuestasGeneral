<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReporteDocenteController;
use App\Http\Controllers\ReportePDFController;
use App\Http\Controllers\ReporteSatisfaccionController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|


Route::get('/', function () {
    return view('welcome');
});
*/

//Mostrar inicio
Route::get('', [ReportePDFController::class, 'mostrarInicio'])->name('reportes');

//Mostrar listado de escuelas
Route::get('/reportes/estudiantes', [ReportePDFController::class, 'listaEscuelas'])->name('reportes.escuelas');
Route::get('/reportes/docentes', [ReportePDFController::class, 'listaEscuelasDocente'])->name('reportes.escuelas.docente');
Route::get('/reportes/satisfaccion', [ReporteSatisfaccionController::class, 'listaEscuelas'])->name('reportes.escuelas.satisfaccion');
//------------------------------ESTUDIANTES------------------------------//
//Descargar PDF por escuela
Route::get('/reportes/estudiantes/escuela/{cod}', [ReportePDFController::class, 'reportePorEscuela'])->name('reportes.estudiantes.por_escuela');
Route::get('reportes/estudiantes/escuela/{cod}/progreso', [ReportePDFController::class, 'progresoReporte']);
Route::get('reportes/estudiantes/escuela/{cod}/descargar/{token}', [ReportePDFController::class, 'descargarZip']);
Route::get('/reportes/estudiantes/escuela/{cod}/iniciar', [ReportePDFController::class, 'iniciarReporte']);

//Grafico por escuela
Route::get('/reportes/estudiantes/escuela/grafico/{cod}', [ReportePDFController::class, 'reporteGraficoPorEscuela'])->name('reportes.estudiantes.grafico');

//Grafico general
Route::get('/reportes/estudiantes/general/grafico', [ReportePDFController::class, 'reporteGraficoGeneral'])->name('reportes.estudiantes.grafico_general');

//Ranking general
Route::get('/reportes/estudiantes/escuela/ranking/{cod}', [ReportePDFController::class, 'rankingGeneralPorEscuela']);

//------------------------------DOCENTES------------------------------//
//Descargar PDF por escuela
Route::get('/reportes/docentes/escuela/{cod}', [ReportePDFController::class, 'reportePorEscuelaDocente'])->name('reportes.docentes.por_escuela');

//Grafico por escuela
Route::get('/reportes/docentes/escuela/grafico/{cod}', [ReportePDFController::class, 'reporteGraficoPorEscuelaDocente'])->name('reportes.docentes.grafico');

//Grafico general
Route::get('/reportes/docentes/general/grafico', [ReportePDFController::class, 'reporteGraficoGeneralDocente'])->name('reportes.docentes.grafico_general');




// REPORTE DE QUIENES HICIERON LA ENCUESTA Y QUIENES NO
Route::get('/reporte-encuestas', [ReportePDFController::class, 'index'])->name('reporte.encuestas');
Route::get('/reporte-escuela/{nombre}', [ReportePDFController::class, 'reporteEscuela'])->name('reporte.escuela');
Route::get('/reporte-escuela/{nombre}/pdf', [ReportePDFController::class, 'reportePDF'])->name('reporte.escuela.pdf');




Route::get('/reportes/generar', [ReportePDFController::class, 'generarPorEscuelas']);




Route::group(['middleware' => ['cors']], function () {
});
//Route::group(['middleware' => ['cors']], function () {
//Route::group(['middleware' => ['jwt.verify', 'cors']], function () {
Route::middleware(['web'])->group(function () {
    // Rutas aquí
});
Route::group(['middleware' => ['jwt.verify', 'cors']], function () {
});
