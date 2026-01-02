<?php

namespace App\Http\Controllers\FilterControllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\FilterService;
use App\Http\Services\LogService;
use App\Models\FilterModels\BuildingType;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BuildingTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('building_type')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FilterRequest $request): JsonResponse
    {
        $postData = $request->post();

        $buildingType = new BuildingType();
        $error = Validator::CheckRestrictedParameter($postData, $buildingType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Created new Building type filter ".$postData['name_en']);

        return FilterService::AddFilter(BuildingType::class, $postData);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $buildingType = BuildingType::find($id);

        if (empty($buildingType))
        {
            return ResponseMessage::Send("Building Type not found", 404);
        }

        return ResponseMessage::Send("Retrieved data", 200, $buildingType->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FilterRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $buildingType = new BuildingType();
        $error = Validator::CheckRestrictedParameter($postData, $buildingType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Updated the Building type filter ".$postData['name_en']);

        return FilterService::UpdateFilter(BuildingType::class, $id, $postData['name_en'], $postData['name_ro'], $postData['name_ru']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $buildingType = BuildingType::find($id);

        if (empty($buildingType))
        {
            return ResponseMessage::Send("Building Type not found", 404);
        }

        if (!empty(Property::where('ID_building_type', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this building type, while there are properties assigned to it", 400);
        }

        LogService::AddLog($request->user()->ID, "Deleted the Building type filter $buildingType->name_en");

        $buildingType->delete();
        return ResponseMessage::Send("OK");
    }
}
