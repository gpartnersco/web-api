<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\AccessLevelRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Models\AccessLevel;
use App\Models\Admin;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AccessLevelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('access_level')->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AccessLevelRequest $request): JsonResponse
    {
        $postData = $request->post();

        $accessLevel = new AccessLevel();
        $error =  Validator::CheckRestrictedParameter($postData, $accessLevel->getFillable());
        if ($error !== null) return $error;

        $accessLevelID = AccessLevel::create($postData)->ID;

        return ResponseMessage::Send('OK', 201, ['access_level_ID' => $accessLevelID]);
    }

    public function show(int $id): JsonResponse
    {
        $accessLevel = AccessLevel::find($id);

        if (empty($accessLevel))
        {
            return ResponseMessage::Send("There is not access level with ID: $id", 404);
        }

        return ResponseMessage::Send('Retrieved data', 200, $accessLevel->toArray());
    }

    public function update(AccessLevelRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $accessLevel = new AccessLevel();
        $error =  Validator::CheckRestrictedParameter($postData, $accessLevel->getFillable());
        if ($error !== null) return $error;

        $accessLevel = AccessLevel::find($id);

        if (empty($accessLevel))
        {
            return ResponseMessage::Send("There is not access level with ID: $id", 404);
        }

        $accessLevel->update([
            'name' => $postData['name'],
            'priority' => $postData['priority']
        ]);

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $accessLevel = AccessLevel::find($id);

        if (empty($accessLevel))
        {
            return ResponseMessage::Send("There is not access level with ID: $id", 404);
        }

        if (!empty(Admin::where('ID_access_level', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this access level, while there are admins assigned to it", 400);
        }

        $accessLevel->delete();
        return ResponseMessage::Send("OK");
    }
}
