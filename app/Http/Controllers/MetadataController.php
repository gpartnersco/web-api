<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseMessage;
use App\Http\Requests\MetadataRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\MetadataService;
use App\Models\Metadata;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class MetadataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('metadata')->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MetadataRequest $request): JsonResponse
    {
        $postData = $request->post();

        $error = MetadataService::DataValidate($postData);
        if ($error) return $error;

        if (!isset($postData['ID_property'])) {
            $postData['ID_property'] = null;
        }
        if (!isset($postData['ID_category'])) {
            $postData['ID_category'] = null;
        }

        return MetadataService::AddMetadata($postData['ID_property'], $postData['ID_category'], $postData['meta_title_en'],
            $postData['meta_title_ro'], $postData['meta_title_ru'], $postData['meta_description_en'], $postData['meta_description_ro'],
            $postData['meta_description_ru']);
    }

    /**
     * Display the specified resource.
     */
    public function showForProperty(int $ID_property): JsonResponse
    {
        $metadata = Metadata::where('ID_property', $ID_property)->first();

        if (empty($metadata))
        {
            return ResponseMessage::Send("Metadata not found", 404);
        }

        return ResponseMessage::Send('Retrieved data', 200, $metadata->toArray());
    }

    public function showForCategory(int $ID_category): JsonResponse
    {
        $metadata = Metadata::where('ID_category', $ID_category)->first();

        if (empty($metadata))
        {
            return ResponseMessage::Send("Metadata not found", 404);
        }

        return ResponseMessage::Send('Retrieved data', 200, $metadata->toArray());
    }

    public function updateForProperty(MetadataRequest $request, int $ID_property): JsonResponse
    {
        $postData = $request->post();

        $error = MetadataService::DataValidate($postData);
        if ($error) return $error;

        return MetadataService::UpdateMetadata($ID_property, null, $postData['meta_title_en'],
            $postData['meta_title_ro'], $postData['meta_title_ru'], $postData['meta_description_en'], $postData['meta_description_ro'],
            $postData['meta_description_ru']);
    }

    public function updateForCategory(MetadataRequest $request, int $ID_category): JsonResponse
    {
        $postData = $request->post();
        $error = MetadataService::DataValidate($postData);
        if ($error) return $error;

        return MetadataService::UpdateMetadata(null, $ID_category, $postData['meta_title_en'],
            $postData['meta_title_ro'], $postData['meta_title_ru'], $postData['meta_description_en'], $postData['meta_description_ro'],
            $postData['meta_description_ru']);
    }

    public function destroyForProperty(int $ID_property): JsonResponse
    {
        return MetadataService::DeleteMetadata($ID_property, null);
    }

    public function destroyForCategory(int $ID_category): JsonResponse
    {
        return MetadataService::DeleteMetadata(null, $ID_category);
    }
}
