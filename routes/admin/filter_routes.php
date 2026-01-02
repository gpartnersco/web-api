<?php

use App\Http\Controllers\FilterControllers\BuildingPurposeTypeController;
use App\Http\Controllers\FilterControllers\BuildingTypeController;
use App\Http\Controllers\FilterControllers\HousingConditionTypeController;
use App\Http\Controllers\FilterControllers\IndustrialPurposeTypeController;
use App\Http\Controllers\FilterControllers\LandTypeController;
use App\Http\Controllers\FilterControllers\LocationController;
use App\Http\Controllers\FilterControllers\PriceTypeController;
use App\Http\Controllers\FilterControllers\PropertyDeveloperController;
use App\Http\Controllers\FilterControllers\RenovationTypeController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'ability:admin1,admin2']], function () {
    Route::controller(HousingConditionTypeController::class)->group(function () {
        Route::post('/house_condition_type', 'store');
        Route::put('/house_condition_type/{id}', 'update');
        Route::delete('/house_condition_type/{id}', 'destroy');
    });

    Route::controller(RenovationTypeController::class)->group(function () {
        Route::post('/renovation_type', 'store');
        Route::put('/renovation_type/{id}', 'update');
        Route::delete('/renovation_type/{id}', 'destroy');
    });

    Route::controller(PriceTypeController::class)->group(function () {
        Route::post('/price_type', 'store');
        Route::put('/price_type/{id}', 'update');
        Route::delete('/price_type/{id}', 'destroy');
    });

    Route::controller(BuildingPurposeTypeController::class)->group(function () {
        Route::post('/building_purpose_type', 'store');
        Route::put('/building_purpose_type/{id}', 'update');
        Route::delete('/building_purpose_type/{id}', 'destroy');
    });

    Route::controller(BuildingTypeController::class)->group(function () {
        Route::post('/building_type', 'store');
        Route::put('/building_type/{id}', 'update');
        Route::delete('/building_type/{id}', 'destroy');
    });

    Route::controller(IndustrialPurposeTypeController::class)->group(function () {
        Route::post('/industrial_purpose_type', 'store');
        Route::put('/industrial_purpose_type/{id}', 'update');
        Route::delete('/industrial_purpose_type/{id}', 'destroy');
    });

    Route::controller(LandTypeController::class)->group(function () {
        Route::post('/land_type', 'store');
        Route::put('/land_type/{id}', 'update');
        Route::delete('/land_type/{id}', 'destroy');
    });

    Route::controller(LocationController::class)->group(function () {
        Route::post('/location', 'store');
        Route::put('/location/{id}', 'update');
        Route::delete('/location/{id}', 'destroy');
    });

    Route::controller(PropertyDeveloperController::class)->group(function () {
        Route::post('/property_developer', 'store');
        Route::put('/property_developer/{id}', 'update');
        Route::delete('/property_developer/{id}', 'destroy');
    });
});
