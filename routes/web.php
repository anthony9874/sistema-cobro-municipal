<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContribuyenteController;
use App\Http\Controllers\PeriodoController;
use App\Http\Controllers\CobroController;
use App\Http\Controllers\ReciboController;
use App\Http\Controllers\ReporteController;

Route::get('/',        [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Contribuyentes
    Route::resource('contribuyentes', ContribuyenteController::class);
    Route::get ('contribuyentes/{id}/cortes',                [ContribuyenteController::class, 'cortes'])->name('contribuyentes.cortes');
    Route::post('contribuyentes/{id}/cortes',                [ContribuyenteController::class, 'storeCorte'])->name('contribuyentes.cortes.store');
    Route::put ('contribuyentes/{id}/cortes/{corteId}',      [ContribuyenteController::class, 'cerrarCorte'])->name('contribuyentes.cortes.cerrar');
    Route::get ('contribuyentes/{id}/exoneraciones',         [ContribuyenteController::class, 'exoneraciones'])->name('contribuyentes.exoneraciones');
    Route::post('contribuyentes/{id}/exoneraciones',         [ContribuyenteController::class, 'storeExoneracion'])->name('contribuyentes.exoneraciones.store');
    Route::put ('contribuyentes/{id}/exoneraciones/{exoId}', [ContribuyenteController::class, 'cerrarExoneracion'])->name('contribuyentes.exoneraciones.cerrar');

    // Períodos
    Route::get ('periodos',             [PeriodoController::class, 'index'])->name('periodos.index');
    Route::get ('periodos/crear',       [PeriodoController::class, 'create'])->name('periodos.create');
    Route::post('periodos',             [PeriodoController::class, 'store'])->name('periodos.store');
    Route::post('periodos/masivo',      [PeriodoController::class, 'generarMasivo'])->name('periodos.masivo');
    Route::put ('periodos/{id}/cerrar', [PeriodoController::class, 'cerrar'])->name('periodos.cerrar');
    Route::put ('periodos/{id}/abrir',  [PeriodoController::class, 'abrir'])->name('periodos.abrir');

    // Cobro
    Route::get ('cobro/buscar',       [CobroController::class, 'buscar'])->name('cobro.buscar');
    Route::get ('cobro/{id}/deuda',   [CobroController::class, 'deuda'])->name('cobro.deuda');
    Route::post('cobro/{id}/generar', [CobroController::class, 'generarRecibo'])->name('cobro.generar');
    Route::get ('cobro/recibo/{id}',  [CobroController::class, 'verRecibo'])->name('cobro.recibo');

    // Historial y recibos
    Route::get ('historial',           [ReciboController::class, 'index'])->name('historial.index');
    Route::get ('historial/{id}',      [ReciboController::class, 'show'])->name('historial.show');
    Route::post('historial/{id}/anular',    [ReciboController::class, 'anular'])->name('historial.anular');
    Route::post('historial/{id}/confirmar', [ReciboController::class, 'confirmarPago'])->name('historial.confirmar');

// Reportes
    Route::get('reportes',            [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('reportes/morosidad',  [ReporteController::class, 'morosidad'])->name('reportes.morosidad');
    
});