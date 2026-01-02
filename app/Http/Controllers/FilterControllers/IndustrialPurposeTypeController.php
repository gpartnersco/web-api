<?php

namespace App\Http\Controllers\FilterControllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\FilterService;
use App\Http\Services\LogService;
use App\Models\FilterModels\IndustrialPurposeType;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndustrialPurposeTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('industrial_purpose_type')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FilterRequest $request): JsonResponse
    {
        $postData = $request->post();

        $industrialPurposeType = new IndustrialPurposeType();
        $error = Validator::CheckRestrictedParameter($postData, $industrialPurposeType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Created new Industrial purpose filter ".$postData['name_en']);

        return FilterService::AddFilter(IndustrialPurposeType::class, $postData);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $industrialPurposeType = IndustrialPurposeType::find($id);

        if (empty($industrialPurposeType))
        {
            return ResponseMessage::Send("Industrial Purpose Type not found", 404);
        }

        return ResponseMessage::Send("Retrieved data", 200, $industrialPurposeType->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FilterRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $industrialPurposeType = new IndustrialPurposeType();
        $error = Validator::CheckRestrictedParameter($postData, $industrialPurposeType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Updated the Industrial purpose filter ".$postData['name_en']);

        return FilterService::UpdateFilter(IndustrialPurposeType::class, $id, $postData['name_en'], $postData['name_ro'], $postData['name_ru']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $industrialPurposeType = IndustrialPurposeType::find($id);

        if (empty($industrialPurposeType))
        {
            return ResponseMessage::Send("Industrial Purpose Type not found", 404);
        }

        if (!empty(Property::where('ID_industrial_purpose_type', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this industrial purpose type, while there are properties assigned to it", 400);
        }

        LogService::AddLog($request->user()->ID, "Deleted the Industrial purpose filter $industrialPurposeType->name_en");

        $industrialPurposeType->delete();
        return ResponseMessage::Send("OK");
    }
}
