<?php

namespace App\Http\Controllers\FilterControllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\FilterService;
use App\Http\Services\LogService;
use App\Models\FilterModels\Location;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('location')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FilterRequest $request): JsonResponse
    {
        $postData = $request->post();

        $location = new Location();
        $error = Validator::CheckRestrictedParameter($postData, $location->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Created new Location ".$postData['name_en']);

        return FilterService::AddFilter(Location::class, $postData);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $location = Location::find($id);

        if (empty($location))
        {
            return ResponseMessage::Send("Location Type not found", 404);
        }

        return ResponseMessage::Send("Retrieved data", 200, $location->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FilterRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $location = new Location();
        $error = Validator::CheckRestrictedParameter($postData, $location->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Updated the Location ".$postData['name_en']);

        return FilterService::UpdateFilter(Location::class, $id, $postData['name_en'], $postData['name_ro'], $postData['name_ru']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $location = Location::find($id);

        if (empty($location))
        {
            return ResponseMessage::Send("Location Type not found", 404);
        }

        if (!empty(Property::where('ID_location', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this location, while there are properties assigned to it", 400);
        }

        LogService::AddLog($request->user()->ID, "Deleted the Location $location->name_en");

        $location->delete();
        return ResponseMessage::Send("OK");
    }
}
