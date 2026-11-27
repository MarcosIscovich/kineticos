<?php

use App\Http\Controllers\Api\v1\AdaptationHitlController;
use App\Http\Controllers\Api\v1\AdminManagementController;
use App\Http\Controllers\Api\v1\AthleteController;
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\RoomSessionController;
use App\Http\Controllers\Api\v1\TenantController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ================= KINETICOS API V1 =================
Route::prefix('v1')->group(function () {

    // 0. Autenticación Real por DNI / Correo y Registro Legal
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);

    // 1. Tenants (Multi-Tenant Core)
    Route::get('/tenants', [AdminManagementController::class, 'getTenants']);
    Route::post('/tenants', [AdminManagementController::class, 'storeTenant']);
    Route::get('/tenant', [TenantController::class, 'show']);

    // 2. Panel Admin: Dashboard, Padrón y Fichas Clínicas
    Route::get('/admin/dashboard', [AdminManagementController::class, 'getDashboard']);
    Route::get('/admin/members', [AdminManagementController::class, 'getMembers']);
    Route::post('/admin/members/{id}/pricing', [AdminManagementController::class, 'updateMemberPricing']);

    // 3. Módulo 4: Membresías & Historial de Pagos
    Route::get('/admin/payments', [AdminManagementController::class, 'getPayments']);
    Route::post('/admin/payments', [AdminManagementController::class, 'storePayment']);

    // 4. Módulo 5: Ejercicios y Prescripción de Rutinas (Planilla Matías)
    Route::get('/exercises', [AdminManagementController::class, 'getExercises']);
    Route::post('/routines', [AdminManagementController::class, 'storeRoutine']);

    // 5. Módulo 6: ABM de Profesores / Staff
    Route::get('/admin/staff', [AdminManagementController::class, 'getStaff']);
    Route::post('/admin/staff', [AdminManagementController::class, 'storeStaff']);

    // 6. Módulo 7: Avisos y Reconocimientos a Atletas
    Route::get('/admin/notices', [AdminManagementController::class, 'getNotices']);
    Route::post('/admin/notices', [AdminManagementController::class, 'storeNotice']);
    Route::get('/recognitions', [AdminManagementController::class, 'getRecognitions']);
    Route::post('/admin/recognitions', [AdminManagementController::class, 'storeRecognition']);

    // 7. Sala en Vivo & Aforo
    Route::get('/room/live', [RoomSessionController::class, 'getLiveStatus']);
    Route::post('/room/overcapacity', [RoomSessionController::class, 'approveOvercapacity']);

    // 8. Portal del Atleta / Socio
    Route::get('/athlete/{id}/routine', [AthleteController::class, 'getActiveRoutine']);
    Route::post('/athlete/log-series', [AthleteController::class, 'logSeries']);

    // 9. Adaptación Clínica & HITL (Kinesiología)
    Route::post('/rutinas/evaluar-adaptacion', [AdaptationHitlController::class, 'evaluarAdaptacion']);
    Route::post('/kinesiologia/aprobar-sustitucion', [AdaptationHitlController::class, 'aprobarSustitucion']);

});
