<?php

use App\Http\Controllers\FacturaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| MÓDULO FACTURACIÓN
|--------------------------------------------------------------------------
*/

/**
 * MENÚ PRINCIPAL DE FACTURACIÓN
 * Punto de entrada del módulo (OBLIGATORIO por flujo)
 * Caso base para F5.x
 */


Route::prefix('facturas')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | F5.4.1 – Consulta general de facturas (PANTALLA PRINCIPAL)
    |--------------------------------------------------------------------------
    */
    Route::get('/', [FacturaController::class, 'index'])
        ->name('facturas.index');

    /*
    |--------------------------------------------------------------------------
    | F5.1 – Generar factura
    |--------------------------------------------------------------------------
    */
    Route::get('/crear', [FacturaController::class, 'create'])
        ->name('facturas.create');

    Route::post('/', [FacturaController::class, 'store'])
        ->name('facturas.store');

    /*
|--------------------------------------------------------------------------
| F5.x – Aprobar factura
|--------------------------------------------------------------------------
*/
    Route::post('/{idFactura}/aprobar', [FacturaController::class, 'aprobar'])
        ->name('facturas.aprobar');


    /*
    |--------------------------------------------------------------------------
    | F5.2 – Modificar factura
    |--------------------------------------------------------------------------
    */
    Route::get('/{idFactura}/editar', [FacturaController::class, 'edit'])
        ->name('facturas.edit');

    Route::put('/{idFactura}', [FacturaController::class, 'update'])
        ->name('facturas.update');

    /*
    |--------------------------------------------------------------------------
    | F5.3 – Anular factura
    |--------------------------------------------------------------------------
    | GET  -> pantalla de confirmación
    | DELETE -> ejecución de anulación
    */

    Route::delete('/{idFactura}/anular', [FacturaController::class, 'destroy'])
        ->name('facturas.anular.ejecutar');



    /*
    |--------------------------------------------------------------------------
    | F5.4.2 – Consultar factura por parámetros
    |--------------------------------------------------------------------------
    */
    Route::get('/buscar', [FacturaController::class, 'buscar'])
        ->name('facturas.buscar');

    Route::post('/buscar', [FacturaController::class, 'ejecutarBusqueda'])
        ->name('facturas.buscar.ejecutar');
});
