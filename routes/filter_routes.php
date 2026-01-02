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

Route::controller(HousingConditionTypeController::class)->group(function () {
    Route::get('/house_condition_type', 'index');
    Route::get('/house_condition_type/{id}', 'show');
});

Route::controller(RenovationTypeController::class)->group(function () {
    Route::get('/renovation_type', 'index');
    Route::get('/renovation_type/{id}', 'show');
});

Route::controller(PriceTypeController::class)->group(function () {
    Route::get('/price_type', 'index');
    Route::get('/price_type/{id}', 'show');
});

Route::controller(BuildingPurposeTypeController::class)->group(function () {
    Route::get('/building_purpose_type', 'index');
    Route::get('/building_purpose_type/{id}', 'show');
});

Route::controller(BuildingTypeController::class)->group(function () {
    Route::get('/building_type', 'index');
    Route::get('/building_type/{id}', 'show');
});

Route::controller(IndustrialPurposeTypeController::class)->group(function () {
    Route::get('/industrial_purpose_type', 'index');
    Route::get('/industrial_purpose_type/{id}', 'show');
});

Route::controller(LandTypeController::class)->group(function () {
    Route::get('/land_type', 'index');
    Route::get('/land_type/{id}', 'show');
});

Route::controller(LocationController::class)->group(function () {
    Route::get('/location', 'index');
    Route::get('/location/{id}', 'show');
});

Route::controller(PropertyDeveloperController::class)->group(function () {
    Route::get('/property_developer', 'index');
    Route::get('/property_developer/{id}', 'show');
});
