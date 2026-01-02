<?php

namespace App\Http\Services;

use App\Helpers\ResponseMessage;
use Illuminate\Http\JsonResponse;

class FilterService
{
    public static function AddFilter(mixed $filterClass, array $data): JsonResponse
    {
        $id = $filterClass::create($data)->ID;
        return ResponseMessage::Send("OK", 201, ['ID' => $id]);
    }

    public static function UpdateFilter(mixed $filterClass, int $id, string $nameEn, string $nameRo, string $nameRu): JsonResponse
    {
        $filter = $filterClass::find($id);

        if (empty($filter))
        {
            return ResponseMessage::Send($filter->getTable()." not found", 404);
        }

        $filter->name_en = $nameEn;
        $filter->name_ro = $nameRo;
        $filter->name_ru = $nameRu;

        $filter->save();

        return ResponseMessage::Send("OK", 201);
    }
}
