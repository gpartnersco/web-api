<?php

use App\Http\Services\SitemapService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('sitemap', function () {
    SitemapService::generateSitemap();
})->purpose('Send the request to regenerate the sitemap');

Schedule::call(function() {
    SitemapService::generateSitemap();
})->daily();
