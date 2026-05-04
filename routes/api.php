<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\ThirdPartyToken;
use App\Http\Middleware\AuthenticateSession;
use App\Http\Controllers\AuthController;

Route::post('/auth/token', [AuthController::class, 'login']);

Route::middleware(ThirdPartyToken::class)->group(function () {
    Route::post('/vehicles', [\App\Vehicle\Http\Controllers\VehicleController::class, 'store']);
    Route::put('/vehicles/{vehicle}', [\App\Vehicle\Http\Controllers\VehicleController::class, 'update']);
    Route::delete('/vehicles/{vehicle}', [\App\Vehicle\Http\Controllers\VehicleController::class, 'destroy']);
    Route::post('/vehicles/{vehicle}/publish', [\App\Vehicle\Http\Controllers\VehicleController::class, 'publish']);
});

Route::middleware(AuthenticateSession::class)->group(function () {
    Route::get('/vehicles', [\App\Vehicle\Http\Controllers\VehicleController::class, 'index']);
    Route::get('/vehicles/{vehicle}', [\App\Vehicle\Http\Controllers\VehicleController::class, 'show']);

    Route::get('/integrations', [\App\Integration\Http\Controllers\IntegrationController::class, 'index']);
    Route::post('/integrations/auth-url', [\App\Integration\Http\Controllers\IntegrationController::class, 'authUrl']);
    Route::get('/integrations/{integration}/auth-url', [\App\Integration\Http\Controllers\IntegrationController::class, 'authUrl']);
    Route::patch('/integrations/{integration}', [\App\Integration\Http\Controllers\IntegrationController::class, 'update']);
    Route::delete('/integrations/{integration}', [\App\Integration\Http\Controllers\IntegrationController::class, 'destroy']);

    Route::get('/companies/me', [\App\Company\Http\Controllers\CompanyController::class, 'me']);
    Route::patch('/companies/me', [\App\Company\Http\Controllers\CompanyController::class, 'updateMe']);
    Route::get('/companies/{company}/publications', [\App\Company\Http\Controllers\CompanyController::class, 'publications']);

    Route::middleware(AdminOnly::class)->group(function () {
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

Route::get('/integrations/ml/callback', [\App\Integration\Http\Controllers\IntegrationController::class, 'callback']);
Route::get('/integrations/olx/callback', [\App\Integration\Http\Controllers\IntegrationController::class, 'callback']);

Route::view('/api/docs', 'scribe.index')->name('scribe');