<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MedicoController;
use App\Http\Controllers\Api\PacienteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Sin sesiones)
|--------------------------------------------------------------------------
*/

// Rutas públicas de autenticación
Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

// Rutas privadas protegidas por token
Route::middleware('api.token')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    // Endpoints de paciente
    Route::prefix('paciente')->group(function () {
        Route::get('/datos', [PacienteController::class, 'show'])->name('api.paciente.datos');
        Route::match(['put', 'patch'], '/biometria', [PacienteController::class, 'updateBiometrics'])
            ->name('api.paciente.biometria');
    });

    // Endpoints exclusivos de médico (token + rol médico)
    Route::prefix('medico')
        ->middleware('role:medico')
        ->group(function () {
            Route::get('/pacientes', [MedicoController::class, 'index'])->name('api.medico.pacientes.index');
            Route::get('/pacientes/{paciente}', [MedicoController::class, 'showPatient'])
                ->name('api.medico.pacientes.show');
            Route::post('/pacientes/{paciente}/historial', [MedicoController::class, 'storeHistory'])
                ->name('api.medico.pacientes.historial.store');
            Route::match(['put', 'patch'], '/pacientes/{paciente}/alergias', [MedicoController::class, 'updateAllergies'])
                ->name('api.medico.pacientes.alergias');
        });
});
