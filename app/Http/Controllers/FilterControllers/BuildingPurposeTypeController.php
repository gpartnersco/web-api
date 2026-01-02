<?php

namespace App\Http\Controllers\FilterControllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\FilterService;
use App\Http\Services\LogService;
use App\Models\FilterModels\BuildingPurposeType;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BuildingPurposeTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('building_purpose_type')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FilterRequest $request): JsonResponse
    {
        $postData = $request->post();

        $buildingPurposeType = new BuildingPurposeType();
        $error = Validator::CheckRestrictedParameter($postData, $buildingPurposeType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Created new Building purpose filter ".$postData['name_en']);

        return FilterService::AddFilter(BuildingPurposeType::class, $postData);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $buildingPurposeType = BuildingPurposeType::find($id);

        if (empty($buildingPurposeType))
        {
            return ResponseMessage::Send("Building Purpose Type not found", 404);
        }

        return ResponseMessage::Send("Retrieved data", 200, $buildingPurposeType->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FilterRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $buildingPurposeType = new BuildingPurposeType();
        $error = Validator::CheckRestrictedParameter($postData, $buildingPurposeType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Update the Building purpose filter ".$postData['name_en']);

        return FilterService::UpdateFilter(BuildingPurposeType::class, $id, $postData['name_en'], $postData['name_ro'], $postData['name_ru']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $buildingPurposeType = BuildingPurposeType::find($id);

        if (empty($buildingPurposeType))
        {
            return ResponseMessage::Send("Building Purpose Type not found", 404);
        }

        if (!empty(Property::where('ID_building_purpose_type', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this building purpose type, while there are properties assigned to it", 400);
        }

        LogService::AddLog($request->user()->ID, "Delete the Building purpose filter $buildingPurposeType->name_en");

        $buildingPurposeType->delete();
        return ResponseMessage::Send("OK");
    }
}
