<?php

namespace App\Http\Services;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Models\Category;
use App\Models\Metadata;
use App\Models\Property;
use Illuminate\Http\JsonResponse;

class MetadataService
{
    public static function DataValidate(array $data): ?JsonResponse
    {
        $metadata = new Metadata();
        $error = Validator::CheckRestrictedParameter($data, $metadata->getFillable());
        if ($error !== null) return $error;

        return null;
    }

    public static function AddMetadata(?int $ID_property, ?int $ID_category, ?string $meta_title_en, ?string $meta_title_ro, ?string $meta_title_ru,
                                       ?string $meta_description_en, ?string $meta_description_ro, ?string $meta_description_ru): JsonResponse
    {
        $metadataID = Metadata::create([
            'ID_property' => $ID_property,
            'ID_category' => $ID_category,
            'meta_title_en' => $meta_title_en,
            'meta_title_ro' => $meta_title_ro,
            'meta_title_ru' => $meta_title_ru,
            'meta_description_en' => $meta_description_en,
            'meta_description_ro' => $meta_description_ro,
            'meta_description_ru' => $meta_description_ru,
        ])->ID;

        return ResponseMessage::Send('OK', 201, ['ID' => $metadataID]);
    }

    public static function UpdateMetadata(?int $ID_property, ?int $ID_category, ?string $meta_title_en, ?string $meta_title_ro, ?string $meta_title_ru,
                                          ?string $meta_description_en, ?string $meta_description_ro, ?string $meta_description_ru): JsonResponse
    {
        $whereKey = 'ID_property';
        $whereValue = $ID_property;
        if ($ID_category != null)
        {
            $whereKey = 'ID_category';
            $whereValue = $ID_category;
        }

        $metadata = Metadata::where($whereKey, $whereValue)->first();

        if (empty($metadata))
        {
            return ResponseMessage::Send("Metadata not found", 404);
        }

        $metadata->update([
            'meta_title_en' => $meta_title_en,
            'meta_title_ro' => $meta_title_ro,
            'meta_title_ru' => $meta_title_ru,
            'meta_description_en' => $meta_description_en,
            'meta_description_ro' => $meta_description_ro,
            'meta_description_ru' => $meta_description_ru,
        ]);

        return ResponseMessage::Send("OK", 201);
    }

    public static function DeleteMetadata(?int $ID_property, ?int $ID_category): JsonResponse
    {
        $whereKey = 'ID_property';
        $whereValue = $ID_property;
        if ($ID_category != null)
        {
            $whereKey = 'ID_category';
            $whereValue = $ID_category;
        }

        $metadata = Metadata::where($whereKey, $whereValue);

        if (empty($metadata))
        {
            return ResponseMessage::Send("Metadata not found", 404);
        }

        $metadata->delete();
        return ResponseMessage::Send("OK");
    }
}
