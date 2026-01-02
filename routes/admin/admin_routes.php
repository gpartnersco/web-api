<?php

use App\Http\Controllers\AccessLevelController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LogController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::controller(AdminController::class)->group(function () {
        Route::get('/admin/role', 'getRole');
        Route::post('/admin/logout', 'logout');
        Route::post('/admin/terminate', 'terminate');
        Route::put('/admin/change-password', 'changePassword');
    });
});

Route::group(['middleware' => ['auth:sanctum', 'ability:admin1']], function () {
    Route::controller(AccessLevelController::class)->group(function () {
        Route::get('/access_level', 'index');
        Route::get('/access_level/{id}', 'show');
        Route::post('/access_level', 'store');
        Route::put('/access_level/{id}', 'update');
        Route::delete('/access_level/{id}', 'destroy');
    });

    Route::controller(AdminController::class)->group(function () {
        Route::get('/admin', 'index');
        Route::get('/admin/{id}', 'show');
        Route::post('/admin/register', 'register');
        Route::put('/admin/{id}', 'update');
        Route::delete('/admin/{id}', 'destroy');
    });

    Route::controller(LogController::class)->group(function () {
        Route::get('/log', 'index');
        Route::get('/log/{id}', 'show');
        Route::post('/log', 'store');
        Route::put('/log/{id}', 'update');
        Route::delete('/log/{id}', 'destroy');
    });
});

Route::controller(AdminController::class)->group(function () {
    Route::post('/admin/login', 'login');
});
