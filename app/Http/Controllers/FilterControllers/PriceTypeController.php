<?php

namespace App\Http\Controllers\FilterControllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\FilterService;
use App\Http\Services\LogService;
use App\Models\FilterModels\PriceType;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PriceTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('price_type')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FilterRequest $request): JsonResponse
    {
        $postData = $request->post();

        $priceType = new PriceType();
        $error = Validator::CheckRestrictedParameter($postData, $priceType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Created new Price type ".$postData['name_en']);

        return FilterService::AddFilter(PriceType::class, $postData);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $priceType = PriceType::find($id);

        if (empty($priceType))
        {
            return ResponseMessage::Send("Price Type not found", 404);
        }

        return ResponseMessage::Send("Retrieved data", 200, $priceType->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FilterRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $priceType = new PriceType();
        $error = Validator::CheckRestrictedParameter($postData, $priceType->getFillable());
        if ($error !== null) return $error;

        LogService::AddLog($request->user()->ID, "Updated the Price type ".$postData['name_en']);

        return FilterService::UpdateFilter(PriceType::class, $id, $postData['name_en'], $postData['name_ro'], $postData['name_ru']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $priceType = PriceType::find($id);

        if (empty($priceType))
        {
            return ResponseMessage::Send("Price Type not found", 404);
        }

        if (!empty(Property::where('ID_price_type', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this price type, while there are properties assigned to it", 400);
        }

        LogService::AddLog($request->user()->ID, "Deleted the Price type $priceType->name_en");

        $priceType->delete();
        return ResponseMessage::Send("OK");
    }
}
