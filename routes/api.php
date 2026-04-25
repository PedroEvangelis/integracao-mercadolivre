<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AuthenticateToken;
use App\Http\Middleware\ThirdPartyOnly;
use App\Http\Middleware\ThirdPartyOrSession;
use App\Http\Middleware\SessionOnly;

Route::post('/auth/login', [AuthController::class, 'login']);

// Rotas Abertas (accept thirdParty OU session)
Route::middleware(AuthenticateToken::class)->group(function () {
    Route::get('/vehicles', [\App\Vehicle\Http\Controllers\VehicleController::class, 'index'])
        ->middleware(ThirdPartyOrSession::class);
    Route::get('/vehicles/{vehicle}', [\App\Vehicle\Http\Controllers\VehicleController::class, 'show'])
        ->middleware(ThirdPartyOrSession::class);
});

// Rotas thirdParty (Sistema Integrador)
Route::middleware(AuthenticateToken::class)->group(function () {
    Route::post('/vehicles', [\App\Vehicle\Http\Controllers\VehicleController::class, 'store'])
        ->middleware(ThirdPartyOnly::class);
    Route::put('/vehicles/{vehicle}', [\App\Vehicle\Http\Controllers\VehicleController::class, 'update'])
        ->middleware(ThirdPartyOnly::class);
    Route::delete('/vehicles/{vehicle}', [\App\Vehicle\Http\Controllers\VehicleController::class, 'destroy'])
        ->middleware(ThirdPartyOnly::class);
    Route::post('/vehicles/{vehicle}/publish', [\App\Vehicle\Http\Controllers\VehicleController::class, 'publish'])
        ->middleware(ThirdPartyOnly::class);
});

    // Rotas session (Painel)
    Route::middleware(AuthenticateToken::class)->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout'])
            ->middleware(SessionOnly::class);

        Route::post('/vehicles/{vehicle}/publish', [\App\Vehicle\Http\Controllers\VehicleController::class, 'publish'])
            ->middleware(SessionOnly::class);

        // Atributos de categorias (protegido)
        Route::get('/attributes/ml/{categoryId}', [\App\Integration\Http\Controllers\AttributeController::class, 'ml'])
            ->middleware(SessionOnly::class);
        Route::get('/attributes/olx/{categoryId}', [\App\Integration\Http\Controllers\AttributeController::class, 'olx'])
            ->middleware(SessionOnly::class);
        Route::post('/attributes/ml/{categoryId}/validate', [\App\Integration\Http\Controllers\AttributeController::class, 'validateMl'])
            ->middleware(SessionOnly::class);
        Route::post('/attributes/ml/{categoryId}/refresh', [\App\Integration\Http\Controllers\AttributeController::class, 'refreshMl'])
            ->middleware(SessionOnly::class);
        Route::post('/attributes/olx/{categoryId}/refresh', [\App\Integration\Http\Controllers\AttributeController::class, 'refreshOlx'])
            ->middleware(SessionOnly::class);

        Route::get('/integrations', [\App\Integration\Http\Controllers\IntegrationController::class, 'index'])
            ->middleware(SessionOnly::class);
    Route::post('/integrations/auth-url', [\App\Integration\Http\Controllers\IntegrationController::class, 'authUrl'])
        ->middleware(SessionOnly::class);
    Route::get('/integrations/{integration}/auth-url', [\App\Integration\Http\Controllers\IntegrationController::class, 'authUrl'])
        ->middleware(SessionOnly::class);
    Route::patch('/integrations/{integration}', [\App\Integration\Http\Controllers\IntegrationController::class, 'update'])
        ->middleware(SessionOnly::class);
    Route::delete('/integrations/{integration}', [\App\Integration\Http\Controllers\IntegrationController::class, 'destroy'])
        ->middleware(SessionOnly::class);

    Route::get('/companies/me', [\App\Company\Http\Controllers\CompanyController::class, 'me'])
        ->middleware(SessionOnly::class);
    Route::patch('/companies/me', [\App\Company\Http\Controllers\CompanyController::class, 'updateMe'])
        ->middleware(SessionOnly::class);
    Route::get('/companies/{company}/publications', [\App\Company\Http\Controllers\CompanyController::class, 'publications'])
        ->middleware(SessionOnly::class);

    Route::middleware(\App\Http\Middleware\AdminOnly::class)->group(function () {
        Route::get('/admin/companies', [\App\Company\Http\Controllers\Admin\AdminCompanyController::class, 'index']);
        Route::post('/admin/companies', [\App\Company\Http\Controllers\Admin\AdminCompanyController::class, 'store']);
        Route::get('/admin/companies/{company}', [\App\Company\Http\Controllers\Admin\AdminCompanyController::class, 'show']);
        Route::patch('/admin/companies/{company}', [\App\Company\Http\Controllers\Admin\AdminCompanyController::class, 'update']);
        Route::delete('/admin/companies/{company}', [\App\Company\Http\Controllers\Admin\AdminCompanyController::class, 'destroy']);
        Route::post('/admin/companies/{company}/reset-token', [\App\Company\Http\Controllers\Admin\AdminCompanyController::class, 'resetThirdPartyToken']);
        Route::patch('/admin/companies/{company}/block', [\App\Company\Http\Controllers\Admin\AdminCompanyController::class, 'block']);
        Route::patch('/admin/companies/{company}/unblock', [\App\Company\Http\Controllers\Admin\AdminCompanyController::class, 'unblock']);
    });
});

// Public Routes (OAuth Callbacks)
Route::get('/integrations/ml/callback', [\App\Integration\Http\Controllers\IntegrationController::class, 'callback']);
Route::get('/integrations/olx/callback', [\App\Integration\Http\Controllers\IntegrationController::class, 'callback']);

// Documentation (Scribe)
Route::view('/api/docs', 'scribe.index')->name('scribe');