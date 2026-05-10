<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\EventosController;
use App\Http\Controllers\Admin\EditorialesController;
use App\Http\Controllers\Admin\TipoEditorialesController;
use App\Http\Controllers\Admin\StandsController;
use App\Http\Controllers\Admin\LibrosController;
use App\Http\Controllers\Admin\InventarioFeriaController;
use App\Http\Controllers\Admin\CortesCajaController;
use App\Http\Controllers\Admin\CortesHistorialController;
use App\Http\Controllers\Admin\VentasController;
use App\Http\Controllers\Admin\DevolucionesController;
use App\Http\Controllers\Admin\DevProcesadasController;
use App\Http\Livewire\CorteCaja;
use App\Models\InventarioFeria;

Route::get('', [HomeController::class, 'index'])->name('admin.home');
Route::resource('eventos', EventosController::class)->names('admin.eventos');
Route::resource('editoriales', EditorialesController::class)->names('admin.editoriales');
Route::resource('tipo_editoriales', TipoEditorialesController::class)->names('admin.tipo_editoriales');
Route::resource('stands', StandsController::class)->names('admin.stands');
Route::resource('libros', LibrosController::class)->names('admin.libros');
Route::resource('inventario_ferias', InventarioFeriaController::class)->names('admin.inventario_ferias');
Route::resource('corte_caja', CortesCajaController::class)->names('admin.corte_caja');
Route::resource('corte_historial', CortesHistorialController::class)->names('admin.corte_historial');
Route::resource('ventas', VentasController::class)->names('admin.ventas');
Route::resource('devoluciones', DevolucionesController::class)->names('admin.devoluciones');
//Route::resource('dev_procesadas', DevProcesadasController::class)->names('admin.dev_procesadas');
Route::get('/dev_procesadas/{evento}', [DevProcesadasController::class, 'index'])->name('admin.dev_procesadas');
Route::get('/update-inventario', [DevProcesadasController::class, 'updateInvGeneral'])->name('update.inventario');