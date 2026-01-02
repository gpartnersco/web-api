<?php

namespace App\Http\Services;

use App\Helpers\FileProcessingHelper;
use App\Helpers\ResponseMessage;
use App\Models\Agent;
use App\Models\Category;
use App\Models\Image;
use App\Models\Images;
use App\Models\Property;
use App\Models\PropertyCarousel;
use Illuminate\Http\JsonResponse;

class ImageService
{
    public static function AddImage(Image $imageInfo): JsonResponse
    {
        $path = FileProcessingHelper::UploadFile($imageInfo->getFile(), 'images');

        if (!$path) {
            return ResponseMessage::Send("You didn't provide an image", 400);
        }
        $postData = [
            'path' => 'storage/'.$path,
            'alt' => $imageInfo->getAlt(),
            'title' => $imageInfo->getTitle()
        ];

        $imageID = Images::create($postData)->ID;

        return ResponseMessage::Send('OK', 201, ['ID' => $imageID]);
    }

    public static function UpdateImage(Image $imageInfo, int $id): JsonResponse
    {
        $image = Images::find($id);

        if (empty($image))
        {
            return ResponseMessage::Send("Image not found", 404);
        }

        $path = FileProcessingHelper::UploadFile($imageInfo->getFile(), 'images', $image->path);
        if ($path) $image->path = 'storage/'.$path;
        $image->alt = $imageInfo->getAlt();
        $image->title = $imageInfo->getTitle();
        $image->save();

        return ResponseMessage::Send("OK", 201);
    }

    public static function DeleteImage(int $id): JsonResponse
    {
        $image = Images::find($id);

        if (empty($image))
        {
            return ResponseMessage::Send("Image not found", 404);
        }

        if (!empty(Property::where('ID_main_image', $id)))
        {
            return ResponseMessage::Send("You can't remove this image, while there are properties using it", 400);
        }

        if (!empty(PropertyCarousel::where('ID_image', $id)))
        {
            return ResponseMessage::Send("You can't remove this image, while there are properties using it", 400);
        }

        if (!empty(Category::where('ID_image', $id)))
        {
            return ResponseMessage::Send("You can't remove this image, while there are categories using it", 400);
        }

        if (!empty(Agent::where('ID_image', $id)))
        {
            return ResponseMessage::Send("You can't remove this image, while there are agents using it", 400);
        }

        FileProcessingHelper::DeleteFile($image->path);
        $image->delete();
        return ResponseMessage::Send("OK");
    }
}
