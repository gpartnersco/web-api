<?php

namespace App\Http\Services;

use App\Helpers\ResponseMessage;
use App\Models\Sitemap;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SitemapService
{
    public static function AddSitemap(?int $ID_property, ?int $ID_category, ?string $url): JsonResponse
    {
        Sitemap::create([
            'ID_property' => $ID_property,
            'ID_category' => $ID_category,
            'url' => $url
        ]);

        self::generateSitemap();
        return ResponseMessage::Send('OK', 201);
    }

    private static function TouchDB(string $whereKey, string|int $whereValue): void
    {
        $sitemap = Sitemap::where($whereKey, $whereValue)->first();

        if (empty($sitemap))
        {
            return;
        }

        $sitemap->touch();
    }

    public static function UpdateSitemap(?int $ID_property, ?int $ID_category, ?string $url, bool $generateSitemap = true): JsonResponse
    {
        if ($ID_property != null)
        {
            self::TouchDB('ID_property', $ID_property);
        }
        if ($ID_category != null)
        {
            self::TouchDB('ID_category', $ID_category);
        } elseif ($url != null)
        {
            self::TouchDB('url', $url);
        }

        if ($generateSitemap)
        {
            self::generateSitemap();
        }
        return ResponseMessage::Send("OK", 201);
    }

    public static function DeleteSitemap(?int $ID_property, ?int $ID_category, ?string $url): JsonResponse
    {
        $whereKey = 'ID_property';
        $whereValue = $ID_property;
        if ($ID_category != null)
        {
            $whereKey = 'ID_category';
            $whereValue = $ID_category;
        } elseif ($url != null)
        {
            $whereKey = 'url';
            $whereValue = $url;
        }

        $sitemap = Sitemap::where($whereKey, $whereValue);

        if (empty($sitemap))
        {
            return ResponseMessage::Send("There is no sitemap for the $whereKey: $whereValue", 404);
        }

        $sitemap->delete();

        self::generateSitemap();
        return ResponseMessage::Send("OK");
    }

    private static function getPropertySitemapData(): array
    {
        $propertyData = DB::table('sitemap')
            ->join('property', 'property.ID', '=', 'sitemap.ID_property')
            ->select('property.link_en as property_en', 'property.link_ro as property_ro',
                'property.link_ru as property_ru', 'last_modified')
            ->whereNotNull('ID_property')
            ->get();

        $sitemapData = array();
        foreach ($propertyData as $data)
        {
            $sitemapLine = array();
            $sitemapLine['date'] = $data->last_modified;
            $sitemapLine['link_en'] = '/en/property/'.$data->property_en;
            $sitemapLine['link_ro'] = '/ro/property/'.$data->property_ro;
            $sitemapLine['link_ru'] = '/ru/property/'.$data->property_ru;
            $sitemapData[] = $sitemapLine;
        }

        return $sitemapData;
    }

    private static function getCategorySitemapData(): array
    {
        $categoryData = DB::table('sitemap')
            ->join('category', 'category.ID', '=', 'sitemap.ID_category')
            ->select('category.link_en as category_en', 'category.link_ro as category_ro',
                'category.link_ru as category_ru', 'last_modified')
            ->whereNotNull('ID_category')
            ->get();

        $sitemapData = array();
        foreach ($categoryData as $data)
        {
            $sitemapLine = array();
            $sitemapLine['date'] = $data->last_modified;
            $sitemapLine['link_en'] = '/en/real-estate/'.$data->category_en;
            $sitemapLine['link_ro'] = '/ro/real-estate/'.$data->category_ro;
            $sitemapLine['link_ru'] = '/ru/real-estate/'.$data->category_ru;
            $sitemapData[] = $sitemapLine;
        }

        return $sitemapData;
    }

    private static function getURLSitemapData(): array
    {
        $urlData = DB::table('sitemap')
            ->select('url', 'last_modified')
            ->whereNotNull('url')
            ->get();

        $sitemapData = array();
        foreach ($urlData as $data)
        {
            $sitemapLine = array();
            $sitemapLine['date'] = $data->last_modified;
            $sitemapLine['link_en'] = '/en'.$data->url;
            $sitemapLine['link_ro'] = '/ro'.$data->url;
            $sitemapLine['link_ru'] = '/ru'.$data->url;
            $sitemapData[] = $sitemapLine;
        }

        return $sitemapData;
    }

    public static function generateSitemap(): void
    {
        $propertyData = self::getPropertySitemapData();
        $categoryData = self::getCategorySitemapData();
        $urlData = self::getURLSitemapData();

        $sitemapData = array_merge($propertyData, $categoryData, $urlData);

        echo Http::post(config('app.frontend_url').'/sitemap.php', $sitemapData);
    }
}
