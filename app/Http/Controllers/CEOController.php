<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\CEORequest;
use App\Http\Resources\GenericFilterCollection;
use App\Models\Category;
use App\Models\CEO;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CEOController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('ceo')->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CEORequest $request): JsonResponse
    {
        $postData = $request->post();

        $CEO = new CEO();
        $error =  Validator::CheckRestrictedParameter($postData, $CEO->getFillable());
        if ($error !== null) return $error;

        CEO::create($postData);

        return ResponseMessage::Send('OK', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $ID_category): JsonResponse
    {
        $CEO = CEO::where('ID_category', $ID_category)->first();

        if (empty($CEO))
        {
            return ResponseMessage::Send("CEO block not found", 404);
        }

        $data = $CEO->toArray();

        return ResponseMessage::Send('Retrieved data', 200, $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CEORequest $request, int $ID_category): JsonResponse
    {
        $requestData = $request->post();
        $CEO = new CEO();
        $error =  Validator::CheckRestrictedParameter($requestData, $CEO->getFillable());
        if ($error !== null) return $error;
        unset($requestData['_method']);

        $CEO = CEO::where('ID_category', $ID_category)->first();

        if (empty($CEO))
        {
            return ResponseMessage::Send("CEO block not found", 404);
        }

        $CEO->update($requestData);

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $CEO = CEO::find($id);

        if (empty($CEO))
        {
            return ResponseMessage::Send("CEO block not found", 404);
        }

        $CEO->delete();
        return ResponseMessage::Send("OK");
    }
}
