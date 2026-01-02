<?php

namespace App\Http\Services;

use App\Helpers\ResponseMessage;
use App\Models\Image;
use App\Models\Property;
use App\Models\PropertyCarousel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PropertyCarouselService
{
    public static function AddPropertyCarouselItems(int $ID_property, array $files, array $alts, array $titles, array $positions): JsonResponse
    {
        if (empty(Property::find($ID_property)))
        {
            return ResponseMessage::Send("There is no property with ID: ".$ID_property, 404);
        }

        if (count($files) !== count($alts) || count($files) !== count($titles)
            || count($files) !== count($positions))
        {
            return ResponseMessage::Send("number of carousel_alt, carousel_position and carousel_title data does not coincide with the file count", 400);
        }

        foreach($files as $key => $file){
            $image = new Image($file, $alts[$key], $titles[$key]);
            $responseImage = ImageService::AddImage($image)->getData();

            if (!$responseImage->success)
            {
                return ResponseMessage::Send($responseImage->message, 400);
            }

            PropertyCarousel::create([
                'ID_property' => $ID_property,
                'ID_image' => $responseImage->data->ID,
                'carousel_position' => $positions[$key]
            ]);
        }

        return ResponseMessage::Send('OK', 201);
    }

    public static function UpdatePropertyCarouselItems(int $ID_property, array $carousel_IDs, ?array $files, array $alts, array $titles, array $positions, ?array $toDelete): JsonResponse
    {
        if (count($titles) !== count($alts) || count($titles) !== count($carousel_IDs))
        {
            return ResponseMessage::Send("number of items in array data does not coincide", 400);
        }

        function updateCarouselItemInternal(int $carousel_ID, ?UploadedFile $file, string $alt, string $title, int $position): JsonResponse
        {
            $propertyCarousel = PropertyCarousel::find($carousel_ID);

            if (empty($propertyCarousel))
            {
                return ResponseMessage::Send("Property Carousel with id ".$carousel_ID." not found", 404);
            }

            $propertyCarousel->carousel_position = $position;
            $propertyCarousel->save();

            $image = new Image($file, $alt, $title);
            $error = ImageService::UpdateImage($image, $propertyCarousel->ID_image)->getData();

            if (!$error->success)
            {
                return ResponseMessage::Send($error->message, 400);
            }

            return ResponseMessage::Send('OK');
        }

        function addCarouselItemInternal(int $property_ID, ?UploadedFile $file, string $alt, string $title, int $position): JsonResponse
        {
            $image = new Image($file, $alt, $title);
            $responseImage = ImageService::AddImage($image)->getData();

            if (!$responseImage->success)
            {
                return ResponseMessage::Send($responseImage->message, 400);
            }

            PropertyCarousel::create([
                'ID_property' => $property_ID,
                'ID_image' => $responseImage->data->ID,
                'carousel_position' => $position
            ]);

            return ResponseMessage::Send('OK');
        }

        // Update existing carousel items
        foreach($carousel_IDs as $key => $carousel_ID)
        {
            $file = null;
            if (isset($files[$key])) $file = $files[$key];

            if ($carousel_ID != -1)
            {
                $error = updateCarouselItemInternal($carousel_ID, $file, $alts[$key], $titles[$key], $positions[$key])->getData();

            } else
            {
                $error = addCarouselItemInternal($ID_property, $file, $alts[$key], $titles[$key], $positions[$key])->getData();
            }
            if (!$error->success)
            {
                return ResponseMessage::Send($error->message, 400);
            }
        }

        if ($toDelete != null)
        {
            $carouselItemsToDelete = PropertyCarousel::whereIn('ID', $toDelete)->get();
            if (!$carouselItemsToDelete->isEmpty())
            {
                foreach ($carouselItemsToDelete->toArray() as $item)
                {
                    $ID_image = $item['ID_image'];
                    ImageService::DeleteImage($ID_image);
                }
                $carouselItemsToDelete->map->delete();
            }
        }

        return ResponseMessage::Send('OK', 201);
    }

    public static function GetPropertyCarouselItems(int $ID_property): Collection
    {
        return DB::table('property_carousel')
            ->join('images', 'images.ID', '=', 'property_carousel.ID_image')
            ->select('property_carousel.ID as ID', 'ID_property', 'ID_image', 'images.path', 'alt', 'title', 'carousel_position')
            ->where('ID_property', '=', $ID_property)
            ->get();
    }

    public static function DeleteCarouselByPropertyID(int $ID_property): void
    {
        $carouselItems = PropertyCarousel::where('ID_property', '=', $ID_property)->get()->toArray();

        DB::table('property_carousel')->where('ID_property', '=', $ID_property)->delete();

        foreach ($carouselItems as $item)
        {
            $ID_image = $item['ID_image'];
            ImageService::DeleteImage($ID_image);
        }
    }
}
