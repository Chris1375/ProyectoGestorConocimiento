<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DeportistaController;
use App\Http\Controllers\NutricionistaController;
use App\Http\Controllers\Nutricionista\DietaController as NutricionistaDietaController;
use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RevisarRol;


Route::get('/', function () {
    if (Auth::check()) {
        $usuario_logueado = Auth::user();
        switch ($usuario_logueado->rol) {
            case 'administrador':
                return redirect()->route('admin.menu');
            case 'nutricionista':
                return redirect()->route('nutricionista.menu');
            case 'deportista':
                return redirect()->route('deportista.menu');
            default:
                 Auth::logout();
                 return redirect()->route('login')->with('error', 'Tu rol de usuario no es valido.');
        }
    }
    return redirect()->route('login');
});


Route::middleware(['guest'])->group(function () {
    Route::get('/registro', [AuthController::class, 'mostrarFormularioRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'procesarRegistro']);

    Route::get('/login', [AuthController::class, 'mostrarFormularioLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'procesarLogin']);
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'cerrarSesion'])->name('logout');
});


Route::middleware([Authenticate::class, RevisarRol::class . ':administrador'])->prefix('administrador')->group(function () {
    Route::get('/menu', [AdminController::class, 'mostrarMenuAdmin'])->name('admin.menu');

    Route::get('/reportes', [AdminController::class, 'mostrarReportes'])->name('admin.reportes');

    Route::get('/nutricionistas', [AdminController::class, 'mostrarGestionNutricionistas'])->name('admin.gestionar_nutricionistas');
    Route::post('/nutricionistas/buscar', [AdminController::class, 'buscarNutricionista'])->name('admin.nutricionistas.buscar');

});


Route::middleware([Authenticate::class, RevisarRol::class . ':deportista'])->prefix('deportista')->group(function () {
    Route::get('/menu', [DeportistaController::class, 'mostrarMenuDeportista'])->name('deportista.menu');

    Route::get('/calculadora', [DeportistaController::class, 'mostrarCalculadora'])->name('deportista.calculadora');
    Route::post('/calculadora/calcular', [DeportistaController::class, 'calcularImcYDieta'])->name('deportista.calculadora.calcular');

    Route::get('/actualizar-informacion', [DeportistaController::class, 'mostrarActualizarInfo'])->name('deportista.actualizar_info');
    Route::post('/actualizar-informacion', [DeportistaController::class, 'guardarActualizarInfo'])->name('deportista.actualizar_info.guardar');

});


Route::middleware([Authenticate::class, RevisarRol::class . ':nutricionista'])->prefix('nutricionista')->name('nutricionista.')->group(function () {
    Route::get('/menu', [NutricionistaController::class, 'mostrarMenuNutricionista'])->name('menu');

    Route::resource('dietas', NutricionistaDietaController::class)->except(['show']);

});