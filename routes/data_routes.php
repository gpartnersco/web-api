<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CEOController;
use App\Http\Controllers\ImagesController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadOriginController;
use App\Http\Controllers\MetadataController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\PropertyCarouselController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/unlink-storage', function () {
    Artisan::call('storage:unlink');
});

Route::get('/link-storage', function () {
    Artisan::call('storage:link');
});

Route::controller(ImagesController::class)->group(function () {
    Route::get('/images/{id}', 'show');
});

Route::controller(PDFController::class)->group(function () {
    Route::get('/pdf/{id}', 'show');
});

Route::controller(AgentController::class)->group(function () {
    Route::get('/agent', 'index');
    Route::get('/agent/property_count', 'indexWithPropertyCount');
    Route::get('/agent/{id}', 'show');
});

Route::controller(CategoryController::class)->group(function () {
    Route::get('/category', 'index');
    Route::get('/category/property_count', 'indexWithPropertyCount');
    Route::get('/category/{id}', 'showByID');
    Route::get('/category/link_name/{link_name}', 'showByLinkName');
});

Route::controller(PropertyController::class)->group(function () {
    Route::get('/property', 'index');
    Route::get('/property/pin', 'indexPinned');
    Route::get('/property/agent/{id}', 'indexByAgent');
    Route::get('/property/category/{id}', 'indexByCategory');
    Route::get('/property/{id}', 'showByID');
    Route::get('/property/link_name/{link_name}', 'showByLinkName');
});

Route::controller(PropertyCarouselController::class)->group(function () {
    Route::get('/property_carousel/{ID_property}', 'show');
});

Route::controller(CEOController::class)->group(function () {
    Route::get('/ceo', 'index');
    Route::get('/ceo/{ID_category}', 'show');
});

Route::controller(LeadController::class)->group(function () {
    Route::post('/lead', 'store');
});

Route::controller(LeadOriginController::class)->group(function () {
    Route::post('/lead_origin', 'store');
});

Route::controller(MetadataController::class)->group(function () {
    Route::get('/metadata', 'index');
    Route::get('/metadata/property/{ID_property}', 'showForProperty');
    Route::get('/metadata/category/{ID_category}', 'showForCategory');
});
