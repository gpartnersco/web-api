<?php

namespace App\Http\Controllers\FilterControllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyDeveloperRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\LogService;
use App\Models\FilterModels\PropertyDeveloper;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PropertyDeveloperController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('property_developer')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PropertyDeveloperRequest $request): JsonResponse
    {
        $postData = $request->post();

        $propertyDeveloper = new PropertyDeveloper();
        $error = Validator::CheckRestrictedParameter($postData, $propertyDeveloper->getFillable());
        if ($error !== null) return $error;

        $id = PropertyDeveloper::create($postData)->ID;

        LogService::AddLog($request->user()->ID, "Created new Property developer ".$postData['name']);

        return ResponseMessage::Send("OK", 201, ['ID' => $id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $propertyDeveloper = PropertyDeveloper::find($id);

        if (empty($propertyDeveloper))
        {
            return ResponseMessage::Send("Property Developer not found", 404);
        }

        return ResponseMessage::Send("Retrieved data", 200, $propertyDeveloper->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PropertyDeveloperRequest $request, int $id): JsonResponse
    {
        $propertyDeveloper = PropertyDeveloper::find($id);

        if (empty($propertyDeveloper))
        {
            return ResponseMessage::Send("Property Developer not found", 404);
        }

        $requestData = $request->post();

        $error = Validator::CheckRestrictedParameter($requestData, $propertyDeveloper->getFillable());
        if ($error !== null) return $error;

        $propertyDeveloper->name = $input['name'] ?? $propertyDeveloper->name;

        $propertyDeveloper->save();

        LogService::AddLog($request->user()->ID, "Updated the Property developer $propertyDeveloper->name");

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $propertyDeveloper = PropertyDeveloper::find($id);

        if (empty($propertyDeveloper))
        {
            return ResponseMessage::Send("Property Developer not found", 404);
        }

        if (!empty(Property::where('ID_property_developer', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this property developer, while there are properties assigned to it", 400);
        }

        LogService::AddLog($request->user()->ID, "Deleted the Property developer $propertyDeveloper->name");

        $propertyDeveloper->delete();
        return ResponseMessage::Send("OK");
    }
}
