<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideojuegoController;
use App\Http\Controllers\GeneroController;
use App\Http\Controllers\GeneroVideojuegoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('videojuegos', VideojuegoController::class);
Route::apiResource('generos', GeneroController::class);

Route::prefix('videojuegos/{id}')->group(function () {
    Route::get('generos/principal',        [GeneroVideojuegoController::class, 'generoPrincipalPorVideojuego']);
    Route::get('generos',                  [GeneroVideojuegoController::class, 'generosPorVideojuego']);
    Route::post('generos',                 [GeneroVideojuegoController::class, 'asociarGenero']);
    Route::put('generos/{generoId}',       [GeneroVideojuegoController::class, 'actualizarRelacion']);
    Route::delete('generos/{generoId}',    [GeneroVideojuegoController::class, 'desasociarGenero']);
});

Route::prefix('generos/{id}')->group(function () {
    Route::get('videojuegos/principales',  [GeneroVideojuegoController::class, 'videojuegosPrincipalesPorGenero']);
    Route::get('videojuegos',              [GeneroVideojuegoController::class, 'videojuegosPorGenero']);
});