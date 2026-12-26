<?php

use App\Http\Controllers\Api\v1\AdaptationHitlController;
use App\Http\Controllers\Api\v1\AdminManagementController;
use App\Http\Controllers\Api\v1\AthleteController;
use App\Http\Controllers\Api\v1\AuthController;
use App\Http\Controllers\Api\v1\RoomSessionController;
use App\Http\Controllers\Api\v1\TenantController;
use Illuminate\Support\Facades\Route;

// ================= KINETICOS API V1 =================
Route::prefix('v1')->group(function () {

    // 0. Rutas Públicas con Rate Limiting (OWASP API4)
    Route::middleware('throttle:30,1')->group(function () {
        Route::post('/auth/login', [AuthController::class, 'login']);
        Route::post('/auth/register', [AuthController::class, 'register']);
        Route::get('/tenant', [TenantController::class, 'show']);
        Route::get('/tenants/{slug}/manifest.webmanifest', [TenantController::class, 'manifest']);
        Route::get('/recognitions', [AdminManagementController::class, 'getRecognitions']);
        Route::get('/room/live', [RoomSessionController::class, 'getLiveStatus']);
    });

    // 1. Rutas Autenticadas Generales (Socios, Staff, Admin, SuperAdmin)
    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/change-password', [AuthController::class, 'changePassword']);

        // Portal del Atleta / Socio (con control BOLA/IDOR en AthleteController)
        Route::get('/athlete/{id}/routine', [AthleteController::class, 'getActiveRoutine']);
        Route::post('/athlete/log-series', [AthleteController::class, 'logSeries']);
    });

    // 2. Rutas Operativas y Clínicas (Exclusivo Admin / Staff / SuperAdmin — OWASP API5)
    Route::middleware(['auth:sanctum', 'role:admin,staff,superadmin', 'throttle:60,1'])->group(function () {
        // Panel Admin: Dashboard, Padrón y Fichas Clínicas
        Route::get('/admin/dashboard', [AdminManagementController::class, 'getDashboard']);
        Route::post('/admin/tenant/branding', [TenantController::class, 'updateBranding']);
        Route::get('/admin/members', [AdminManagementController::class, 'getMembers']);
        Route::post('/admin/members', [AdminManagementController::class, 'storeMember']);
        Route::post('/admin/members/{id}/pricing', [AdminManagementController::class, 'updateMemberPricing']);

        // Membresías & Historial de Pagos
        Route::get('/admin/payments', [AdminManagementController::class, 'getPayments']);
        Route::post('/admin/payments', [AdminManagementController::class, 'storePayment']);

        // Ejercicios y Prescripción de Rutinas
        Route::get('/exercises', [AdminManagementController::class, 'getExercises']);
        Route::post('/routines', [AdminManagementController::class, 'storeRoutine']);

        // ABM de Profesores / Staff
        Route::get('/admin/staff', [AdminManagementController::class, 'getStaff']);
        Route::post('/admin/staff', [AdminManagementController::class, 'storeStaff']);

        // Avisos y Reconocimientos a Atletas
        Route::get('/admin/notices', [AdminManagementController::class, 'getNotices']);
        Route::post('/admin/notices', [AdminManagementController::class, 'storeNotice']);
        Route::post('/admin/recognitions', [AdminManagementController::class, 'storeRecognition']);

        // Sala en Vivo (Operación Admin/Staff)
        Route::post('/room/overcapacity', [RoomSessionController::class, 'approveOvercapacity']);

        // Adaptación Clínica & HITL (Kinesiología)
        Route::post('/rutinas/evaluar-adaptacion', [AdaptationHitlController::class, 'evaluarAdaptacion']);
        Route::post('/rutinas/sugerir-progresion', [AdaptationHitlController::class, 'sugerirProgresion']);
        Route::post('/kinesiologia/aprobar-sustitucion', [AdaptationHitlController::class, 'aprobarSustitucion']);
    });

    // 3. Rutas Exclusivas SuperAdmin SaaS
    Route::middleware(['auth:sanctum', 'role:superadmin', 'throttle:60,1'])->group(function () {
        Route::get('/tenants', [AdminManagementController::class, 'getTenants']);
        Route::post('/tenants', [AdminManagementController::class, 'storeTenant']);
    });

});
