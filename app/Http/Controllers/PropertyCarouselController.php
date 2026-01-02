<?php

namespace App\Http\Controllers;

use App\Helpers\Constants;
use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\PropertyCarouselRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\ImageService;
use App\Http\Services\PropertyCarouselService;
use App\Http\Services\SitemapService;
use App\Models\Property;
use App\Models\PropertyCarousel;
use Illuminate\Http\JsonResponse;

class PropertyCarouselController extends Controller
{
    private function CheckRestrictedParameters($data): ?JsonResponse
    {
        $propertyCarousel = new PropertyCarousel();
        $whitelist = $propertyCarousel->getFillable();
        $whitelist[] = Constants::IMAGES_FILE_KEY_NAME;
        $whitelist[] = 'carousel_alt';
        $whitelist[] = 'carousel_title';
        $whitelist[] = 'ID_property_carousel';
        return Validator::CheckRestrictedParameter($data, $whitelist);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PropertyCarouselRequest $request): JsonResponse
    {
        $postData = $request->post();

        $error = $this->CheckRestrictedParameters($postData);
        if ($error !== null) return $error;

        SitemapService::UpdateSitemap($postData['ID_property'], null, null);
        return PropertyCarouselService::AddPropertyCarouselItems(
            $postData['ID_property'],
            $request->file(Constants::IMAGES_FILE_KEY_NAME),
            $postData['carousel_alt'],
            $postData['carousel_title'],
            $postData['carousel_position']
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(int $ID_property): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            PropertyCarouselService::GetPropertyCarouselItems($ID_property)
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PropertyCarouselRequest $request, int $ID_property): JsonResponse
    {
        $postData = $request->post();
        $error = $this->CheckRestrictedParameters($postData);
        if ($error !== null) return $error;

        if (empty(Property::find($request['ID_property'])))
        {
            return ResponseMessage::Send("There is no property with ID: ".$request['ID_property'], 404);
        }

        if (isset($postData['carousel_alt']))
        {
            SitemapService::UpdateSitemap($ID_property, null, null);
            return PropertyCarouselService::UpdatePropertyCarouselItems(
                $ID_property,
                $postData['carousel_IDs'],
                $request->file(Constants::IMAGES_FILE_KEY_NAME),
                $postData['carousel_alt'],
                $postData['carousel_title'],
                $postData['carousel_position'],
                $postData['carousel_toDelete']
            );
        }

        return ResponseMessage::Send("OK");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $propertyCarousel = PropertyCarousel::find($id);

        if (empty($propertyCarousel))
        {
            return ResponseMessage::Send("Property carousel image not found", 404);
        }

        $ID_image = $propertyCarousel->ID_image;
        $propertyCarousel->delete();
        ImageService::DeleteImage($ID_image);
        SitemapService::UpdateSitemap($propertyCarousel->ID_property, null, null);
        return ResponseMessage::Send("OK");
    }

    public function destroyByPropertyID(int $ID_property): JsonResponse
    {
        PropertyCarouselService::DeleteCarouselByPropertyID($ID_property);
        SitemapService::UpdateSitemap($ID_property, null, null);

        return ResponseMessage::Send("OK");
    }
}
