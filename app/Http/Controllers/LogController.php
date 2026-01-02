<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\LogRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Models\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class LogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('logs')
                ->join('admin', 'admin.ID', '=', 'logs.ID_admin')
                ->select('logs.ID as ID', 'log_description', 'log_date', 'ID_admin', 'username')
                ->orderBy('log_date', 'desc')
                ->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LogRequest $request): JsonResponse
    {
        $postData = $request->post();

        $log = new Log();
        $error =  Validator::CheckRestrictedParameter($postData, $log->getFillable());
        if ($error !== null) return $error;

        $logID = Log::create($postData)->ID;

        return ResponseMessage::Send('OK', 201, ['log_ID' => $logID]);
    }

    public function show(int $id): JsonResponse
    {
        $log = Log::find($id);

        if (empty($log))
        {
            return ResponseMessage::Send("There is no log with ID: $id", 404);
        }

        return ResponseMessage::Send('Retrieved data', 200, $log->toArray());
    }

    public function update(LogRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();

        $log = new Log();
        $error =  Validator::CheckRestrictedParameter($postData, $log->getFillable());
        if ($error !== null) return $error;

        $log = Log::find($id);

        if (empty($log))
        {
            return ResponseMessage::Send("There is no log with ID: $id", 404);
        }

        $log->update([
            'ID_admin' => $postData['ID_admin'],
            'log_description' => $postData['log_description']
        ]);

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $log = Log::find($id);

        if (empty($log))
        {
            return ResponseMessage::Send("There is no log with ID: $id", 404);
        }

        $log->delete();
        return ResponseMessage::Send("OK");
    }
}
