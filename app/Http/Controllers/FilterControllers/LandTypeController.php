<?php

namespace App\Http\Controllers\FilterControllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\FilterService;
use App\Http\Services\LogService;
use App\Models\FilterModels\LandType;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('land_type')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FilterRequest $request): JsonResponse
    {
        $postData = $request->post();

        $landType = new LandType();
        $error = Validator::CheckRestrictedParameter($postData, $landType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Created new Land type filter ".$postData['name_en']);

        return FilterService::AddFilter(LandType::class, $postData);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $landType = LandType::find($id);

        if (empty($landType))
        {
            return ResponseMessage::Send("Land Type not found", 404);
        }

        return ResponseMessage::Send("Retrieved data", 200, $landType->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FilterRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $landType = new LandType();
        $error = Validator::CheckRestrictedParameter($postData, $landType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Updated the Land type filter ".$postData['name_en']);

        return FilterService::UpdateFilter(LandType::class, $id, $postData['name_en'], $postData['name_ro'], $postData['name_ru']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $landType = LandType::find($id);

        if (empty($landType))
        {
            return ResponseMessage::Send("Land Type not found", 404);
        }

        if (!empty(Property::where('ID_land_type', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this land type, while there are properties assigned to it", 400);
        }

        LogService::AddLog($request->user()->ID, "Deleted the Land type filter $landType->name_en");

        $landType->delete();
        return ResponseMessage::Send("OK");
    }
}
