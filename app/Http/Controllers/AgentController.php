<?php

namespace App\Http\Controllers;

use App\Helpers\Constants;
use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\AgentRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\ImageService;
use App\Http\Services\LogService;
use App\Http\Services\SitemapService;
use App\Models\Agent;
use App\Models\Image;
use App\Models\Images;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgentController extends Controller
{
    private function CheckRestrictedParameters($data): ?JsonResponse
    {
        $images = new Images();
        $agent = new Agent();
        $whitelist = $images->getFillable();
        $whitelist = array_merge($whitelist, $agent->getFillable());
        $whitelist[] = Constants::IMAGE_FILE_KEY_NAME;
        return Validator::CheckRestrictedParameter($data, $whitelist);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('agent')
            ->join('images', 'images.ID', '=', 'agent.ID_image')
            ->select('agent.ID', 'name_ro', 'name_ru', 'phone', 'agent.ID_image', 'path', 'alt', 'title')
            ->get()
        ));
    }

    public function indexWithPropertyCount(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('agent')
                ->leftJoin('property', 'property.ID_agent', '=', 'agent.ID')
                ->join('images', 'images.ID', '=', 'agent.ID_image')
                ->select('agent.*', 'images.path', 'images.alt', 'images.title', DB::raw('count(property.ID) as property_count'))
                ->groupBy('agent.ID', 'agent.name_ro', 'agent.name_ru', 'agent.phone', 'agent.ID_image', 'path', 'alt', 'title')
                ->get()
        ));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AgentRequest $request): JsonResponse
    {
        $postData = $request->post();

        $error = $this->CheckRestrictedParameters($postData);
        if ($error !== null) return $error;

        $image = new Image($request->file(Constants::IMAGE_FILE_KEY_NAME), $postData['alt'], $postData['title']);
        $response = ImageService::AddImage($image)->getData();

        SitemapService::UpdateSitemap(null, null, '/partners');

        if (!$response->success)
        {
            return ResponseMessage::Send($response->message, 400);
        }

        $postData = [
            'name_ro' => $postData['name_ro'],
            'name_ru' => $postData['name_ru'],
            'phone' => $postData['phone'],
            'ID_image' => $response->data->ID
        ];
        $agentID = Agent::create($postData)->ID;

        LogService::AddLog($request->user()->ID, "Created new agent ".$postData['name_ro']." (ID: $agentID)");

        return ResponseMessage::Send('OK', 201, ['ID' => $agentID]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $agent = Agent::find($id);

        if (empty($agent))
        {
            return ResponseMessage::Send("Agent not found", 404);
        }

        $image = Images::find($agent->ID_image);

        if (empty($image))
        {
            return ResponseMessage::Send("Agent image not found", 404);
        }

        $data = array_merge($agent->toArray(), $image->toArray());
        $data['ID'] = $agent->ID;

        return ResponseMessage::Send('Retrieved data', 200, $data);
    }

    public function transfer(Request $request, int $from, int $to): JsonResponse
    {
        if (empty(Agent::find($to)))
        {
            return ResponseMessage::Send("There is no agent with ID: $to", 404);
        }

        $properties = Property::where('ID_agent', $from)->get();

        foreach ($properties as $property)
        {
            $property->update([
                'ID_agent' => $to
            ]);

            SitemapService::UpdateSitemap($property->ID, null, null, false);
        }

        LogService::AddLog($request->user()->ID, "Moved all properties from agent (ID: $from) to agent (ID: $to)");

        SitemapService::UpdateSitemap(null, null, '/partners');

        return ResponseMessage::Send("OK");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AgentRequest $request, int $id): JsonResponse
    {
        $agent = Agent::find($id);

        if (empty($agent))
        {
            return ResponseMessage::Send("Agent not found", 404);
        }

        $requestData = $request->post();
        $error = $this->CheckRestrictedParameters($requestData);
        if ($error !== null) return $error;

        $image = new Image($request->file(Constants::IMAGE_FILE_KEY_NAME), $requestData['alt'], $requestData['title']);
        ImageService::UpdateImage($image, $agent->ID_image);

        $agent->name_ro = $requestData['name_ro'];
        $agent->name_ru = $requestData['name_ru'];
        $agent->phone = $requestData['phone'];
        $agent->save();

        LogService::AddLog($request->user()->ID, "Update the agent ".$requestData['name_ro']." (ID: $agent->ID)");

        $properties = Property::where('ID_agent', $id)->get();
        foreach ($properties as $property)
        {
            SitemapService::UpdateSitemap($property->ID, null, null, false);
        }

        SitemapService::UpdateSitemap(null, null, '/partners');

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $agent = Agent::find($id);

        if (empty($agent))
        {
            return ResponseMessage::Send("Agent not found", 404);
        }

        if (!empty(Property::where('ID_agent', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this agent, while there are properties assigned to them", 400);
        }

        LogService::AddLog($request->user()->ID, "Deleted the agent $agent->name_ro (ID: $agent->ID)");
        SitemapService::UpdateSitemap(null, null, '/partners');

        $imageID = $agent->ID_image;
        $agent->delete();
        ImageService::DeleteImage($imageID);
        return ResponseMessage::Send("OK");
    }
}
