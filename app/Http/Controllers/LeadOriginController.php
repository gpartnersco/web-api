<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\LeadOriginRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\LogService;
use App\Models\Agent;
use App\Models\Category;
use App\Models\Lead;
use App\Models\LeadOrigin;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadOriginController extends Controller
{
    private function DataValidate(array $data): ?JsonResponse
    {
        $leadOrigin = new LeadOrigin();
        $error = Validator::CheckRestrictedParameter($data, $leadOrigin->getFillable());
        if ($error !== null) return $error;

        return null;
    }

    private function GetLeadOriginData(mixed $leadOrigin): array
    {
        $response = $leadOrigin->toArray();
        $response = array_merge($response, Lead::find($leadOrigin->ID_lead)->toArray());
        if($leadOrigin->ID_category) {
            $category = Category::find($leadOrigin->ID_category);
            $response['category_en'] = $category->name_en;
            $response['category_ro'] = $category->name_ro;
            $response['category_ru'] = $category->name_ru;
        }

        if($leadOrigin->ID_property) {
            $property = Property::find($leadOrigin->ID_property);
            $response['property_en'] = $property->name_en;
            $response['property_ro'] = $property->name_ro;
            $response['property_ru'] = $property->name_ru;
        }

        if($leadOrigin->ID_agent) {
            $agent = Agent::find($leadOrigin->ID_agent);
            $response['agent_ro'] = $agent->name_ro;
            $response['agent_ru'] = $agent->name_ru;
            $response['phone'] = $agent->phone;
        }

        return $response;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('lead_origin')
                ->join('lead', 'lead.ID', '=', 'lead_origin.ID_lead')
                ->leftJoin('property', 'property.ID', '=', 'lead_origin.ID_property')
                ->leftJoin('category', 'category.ID', '=', 'lead_origin.ID_category')
                ->leftJoin('agent', 'agent.ID', '=', 'lead_origin.ID_agent')
                ->select('lead_origin.ID', 'lead.ID as ID_lead', 'lead.name', 'lead.phone', 'lead_origin.ID_property',
                    'property.name_en as property_en', 'property.name_ro as property_ro', 'property.name_ru as property_ru',
                    'lead_origin.ID_category', 'category.name_en as category_en', 'category.name_ro as category_ro',
                    'category.name_ru as category_ru', 'lead_origin.ID_agent', 'agent.name_ro as agent_ro', 'agent.name_ru as agent_ru',
                    'agent.phone as agent_phone', 'source_name', 'comment', 'url', 'language', 'origin_date', 'lead.is_archived')
                ->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LeadOriginRequest $request): JsonResponse
    {
        $postData = $request->post();

        $error = $this->DataValidate($postData);
        if($error) return $error;

        $leadOriginID = LeadOrigin::create($postData)->ID;
        Lead::find($postData['ID_lead'])->update(['is_archived' => 0]);

        $admin = $request->user();
        if ($admin != null)
        {
            LogService::AddLog($admin->ID, "Created new lead origin (ID: $leadOriginID)");
        }

        return ResponseMessage::Send('OK', 201, ['ID' => $leadOriginID]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $leadOrigin = LeadOrigin::find($id);

        if (empty($leadOrigin))
        {
            return ResponseMessage::Send("Lead origin not found", 404);
        }

        $response = $this->GetLeadOriginData($leadOrigin);

        return ResponseMessage::Send('Retrieved data', 200, $response);
    }

    public function showByLead(int $ID_lead): JsonResponse
    {
        $leadOrigins = LeadOrigin::where('ID_lead', $ID_lead)->get();

        $response = array();
        foreach ($leadOrigins as $leadOrigin)
        {
            $response[] = $this->GetLeadOriginData($leadOrigin);
        }

        return ResponseMessage::Send('Retrieved data', 200, $response);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LeadOriginRequest $request, int $id): JsonResponse
    {
        $leadOrigin = LeadOrigin::find($id);

        if (empty($leadOrigin))
        {
            return ResponseMessage::Send("Lead origin not found", 404);
        }

        $postData = $request->post();
        $error = $this->DataValidate($postData);
        if($error) return $error;

        $leadOrigin->update($postData);

        LogService::AddLog($request->user()->ID, "Update the lead origin (ID: $leadOrigin->ID)");

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $leadOrigin = LeadOrigin::find($id);

        if (empty($leadOrigin))
        {
            return ResponseMessage::Send("Lead origin not found", 404);
        }

        LogService::AddLog($request->user()->ID, "Deleted the lead origin (ID: $leadOrigin->ID)");

        $leadOrigin->delete();
        return ResponseMessage::Send("OK");
    }
}
