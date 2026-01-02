<?php

namespace App\Http\Controllers;

use App\Helpers\Validator;
use App\Http\Requests\SitemapRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\SitemapService;
use App\Models\Sitemap;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class SitemapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('sitemap')
                ->join('property', 'sitemap.ID_property', '=', 'property.ID')
                ->join('category', 'sitemap.ID_category', '=', 'category.ID')
                ->select('property.ID as ID', 'property.name_en as `property_en`',
                    'property.name_ro as `property_ro`', 'property.name_ru as `property_ru`',
                    'category.name_en as `category_en`', 'category.name_ro as `category_ro`',
                    'category.name_ru as `category_ru`', 'url', 'last_modified'
                )
                ->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SitemapRequest $request): JsonResponse
    {
        $postData = $request->post();

        $sitemap = new Sitemap();
        $error =  Validator::CheckRestrictedParameter($postData, $sitemap->getFillable());
        if ($error !== null) return $error;

        $ID_property = $postData['ID_property'] ?? null;
        $ID_category = $postData['ID_category'] ?? null;
        $url = $postData['url'] ?? null;
        return SitemapService::AddSitemap($ID_property, $ID_category, $url);
    }

    public function updateByProperty(SitemapRequest $request, int $ID_property): JsonResponse
    {
        $postData = $request->post();

        $sitemap = new Sitemap();
        $error =  Validator::CheckRestrictedParameter($postData, $sitemap->getFillable());
        if ($error !== null) return $error;

        return SitemapService::UpdateSitemap($ID_property, null, null);
    }

    public function updateByCategory(SitemapRequest $request, int $ID_category): JsonResponse
    {
        $postData = $request->post();

        $sitemap = new Sitemap();
        $error =  Validator::CheckRestrictedParameter($postData, $sitemap->getFillable());
        if ($error !== null) return $error;

        return SitemapService::UpdateSitemap(null, $ID_category, null);
    }

    public function updateByURL(SitemapRequest $request): JsonResponse
    {
        $postData = $request->post();

        $sitemap = new Sitemap();
        $error =  Validator::CheckRestrictedParameter($postData, $sitemap->getFillable());
        if ($error !== null) return $error;

        return SitemapService::UpdateSitemap(null, null, $postData['url']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyByProperty(int $ID_property): JsonResponse
    {
        return SitemapService::DeleteSitemap($ID_property, null, null);
    }

    public function destroyByCategory(int $ID_category): JsonResponse
    {
        return SitemapService::DeleteSitemap(null, $ID_category, null);
    }

    public function destroyByURL(SitemapRequest $request): JsonResponse
    {
        $postData = $request->post();

        $sitemap = new Sitemap();
        $error =  Validator::CheckRestrictedParameter($postData, $sitemap->getFillable());
        if ($error !== null) return $error;

        return SitemapService::DeleteSitemap(null, null, $postData['url']);
    }
}
