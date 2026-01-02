<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\LeadRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\LogService;
use App\Models\Lead;
use App\Models\LeadOrigin;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('lead')->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeadRequest $request): JsonResponse
    {
        $postData = $request->post();

        $lead = new Lead();
        $error = Validator::CheckRestrictedParameter($postData, $lead->getFillable());
        if ($error !== null) return $error;

        if (isset($postData['is_archived']))
        {
            $postData['is_archived'] = $postData['is_archived'] ? 1 : 0;
        }

        $leadID = Lead::create($postData)->ID;

        LogService::AddLog(NULL, "Created new lead ".$postData['name']." (ID: $leadID)");

        return ResponseMessage::Send('OK', 201, ['ID' => $leadID]);
    }

    public function toggleArchive(Request $request, int $id): JsonResponse
    {
        $lead = Lead::find($id);

        if (empty($lead))
        {
            return ResponseMessage::Send("There is no lead with ID: $id", 404);
        }

        $lead->is_archived = 1 - $lead->is_archived;
        $lead->save();

        LogService::AddLog($request->user()->ID, "Archived the lead $lead->name (ID: $lead->ID)");

        return ResponseMessage::Send("OK");
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $lead = Lead::find($id);

        if (empty($lead))
        {
            return ResponseMessage::Send("Lead not found", 404);
        }

        return ResponseMessage::Send('Retrieved data', 200, $lead->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeadRequest $request, int $id): JsonResponse
    {
        $lead = Lead::find($id);

        if (empty($lead))
        {
            return ResponseMessage::Send("Lead not found", 404);
        }

        $requestData = $request->post();
        $error = Validator::CheckRestrictedParameter($requestData, $lead->getFillable());
        if ($error !== null) return $error;

        $lead->name = $requestData['name'];
        $lead->phone = $requestData['phone'];
        if (isset($requestData['is_archived']))
        {
            $lead->is_archived = $requestData['is_archived'] ? 1 : 0;
        }
        $lead->save();

        LogService::AddLog($request->user()->ID, "Updated the lead $lead->name (ID: $lead->ID)");

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $lead = Lead::find($id);

        if (empty($lead))
        {
            return ResponseMessage::Send("Lead not found", 404);
        }

        LeadOrigin::where('ID_lead', $id)->delete();

        LogService::AddLog($request->user()->ID, "Deleted the lead and all its origins $lead->name (ID: $lead->ID)");

        $lead->delete();
        return ResponseMessage::Send("OK");
    }
}
