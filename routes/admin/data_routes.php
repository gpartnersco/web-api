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
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', 'ability:admin1,admin2,admin3']], function() {
    Route::controller(ImagesController::class)->group(function () {
        Route::get('/images', 'index');
        Route::post('/images', 'store');
        Route::put('/images/{id}', 'update');
        Route::delete('/images/{id}', 'destroy');
    });

    Route::controller(PDFController::class)->group(function () {
        Route::get('/pdf', 'index');
        Route::post('/pdf', 'store');
        Route::put('/pdf/{id}', 'update');
        Route::delete('/pdf/{id}', 'destroy');
    });

    Route::controller(AgentController::class)->group(function () {
        Route::get('/agent/transfer/{from}/{to}', 'transfer');
        Route::post('/agent', 'store');
        Route::put('/agent/{id}', 'update');
        Route::delete('/agent/{id}', 'destroy');
    });

    Route::controller(CategoryController::class)->group(function () {
        Route::get('/category/transfer/{from}/{to}', 'transfer');
        Route::post('/category', 'store');
        Route::put('/category/{id}', 'update');
        Route::delete('/category/{id}', 'destroy');
    });

    Route::controller(PropertyController::class)->group(function () {
        Route::post('/property', 'store');
        Route::put('/property/toggle_archive/{id}', 'toggleArchive');
        Route::put('/property/toggle_pin/{id}', 'togglePin');
        Route::put('/property/{id}', 'update');
        Route::delete('/property/{id}', 'destroy');
    });

    Route::controller(PropertyCarouselController::class)->group(function () {
        Route::post('/property_carousel', 'store');
        Route::put('/property_carousel/{ID_property}', 'update');
        Route::delete('/property_carousel/{id}', 'destroy');
        Route::delete('/property_carousel/{ID_property}/property', 'destroyByPropertyID');
    });

    Route::controller(CEOController::class)->group(function () {
        Route::post('/ceo', 'store');
        Route::put('/ceo/{ID_category}', 'update');
        Route::delete('/ceo/{id}', 'destroy');
    });

    Route::controller(MetadataController::class)->group(function () {
        Route::post('/metadata', 'store');
        Route::put('/metadata/property/{ID_property}', 'updateForProperty');
        Route::put('/metadata/category/{ID_category}', 'updateForCategory');
        Route::delete('/metadata/property/{ID_property}', 'destroyForProperty');
        Route::delete('/metadata/category/{ID_category}', 'destroyForCategory');
    });
});

Route::group(['middleware' => ['auth:sanctum', 'ability:admin1,admin2,admin4']], function() {
    Route::controller(LeadController::class)->group(function () {
        Route::get('/lead', 'index');
        Route::get('/lead/{id}', 'show');
        Route::put('/lead/toggle_archive/{id}', 'toggleArchive');
        Route::put('/lead/{id}', 'update');
    });

    Route::controller(LeadOriginController::class)->group(function () {
        Route::get('/lead_origin', 'index');
        Route::get('/lead_origin/{id}', 'show');
        Route::get('/lead_origin/lead/{ID_lead}', 'showByLead');
        Route::put('/lead_origin/{id}', 'update');
    });
});

Route::group(['middleware' => ['auth:sanctum', 'ability:admin1,admin2']], function() {
    Route::controller(LeadController::class)->group(function () {
        Route::delete('/lead/{id}', 'destroy');
    });

    Route::controller(LeadOriginController::class)->group(function () {
        Route::delete('/lead_origin/{id}', 'destroy');
    });

    Route::controller(SitemapController::class)->group(function () {
        Route::get('/sitemap', 'index');
        Route::post('/sitemap', 'store');
        Route::put('/sitemap/property/{ID_property}', 'updateByProperty');
        Route::put('/sitemap/category/{ID_category}', 'updateByCategory');
        Route::put('/sitemap/url', 'updateByURL');
        Route::delete('/sitemap/property/{ID_property}', 'destroyByProperty');
        Route::delete('/sitemap/category/{ID_category}', 'destroyByCategory');
        Route::delete('/sitemap/url', 'destroyByURL');
    });
});
