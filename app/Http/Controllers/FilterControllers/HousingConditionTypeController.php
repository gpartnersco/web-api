<?php

namespace App\Http\Controllers\FilterControllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\FilterService;
use App\Http\Services\LogService;
use App\Models\FilterModels\HousingConditionType;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HousingConditionTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('housing_condition_type')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FilterRequest $request): JsonResponse
    {
        $postData = $request->post();

        $housingConditionType = new HousingConditionType();
        $error = Validator::CheckRestrictedParameter($postData, $housingConditionType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Created new Housing condition filter ".$postData['name_en']);

        return FilterService::AddFilter(HousingConditionType::class, $postData);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $housingConditionType = HousingConditionType::find($id);

        if (empty($housingConditionType))
        {
            return ResponseMessage::Send("House Condition Type not found", 404);
        }

        return ResponseMessage::Send("Retrieved data", 200, $housingConditionType->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FilterRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $housingConditionType = new HousingConditionType();
        $error = Validator::CheckRestrictedParameter($postData, $housingConditionType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Update the Housing condition filter ".$postData['name_en']);

        return FilterService::UpdateFilter(HousingConditionType::class, $id, $postData['name_en'], $postData['name_ro'], $postData['name_ru']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $housingConditionType = HousingConditionType::find($id);

        if (empty($housingConditionType))
        {
            return ResponseMessage::Send("House Condition Type not found", 404);
        }

        if (!empty(Property::where('ID_housing_condition_type', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this housing condition type, while there are properties assigned to it", 400);
        }

        LogService::AddLog($request->user()->ID, "Deleted the Housing condition filter $housingConditionType->name_en");

        $housingConditionType->delete();
        return ResponseMessage::Send("OK");
    }
}
