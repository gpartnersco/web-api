<?php

namespace App\Http\Controllers;

use App\Helpers\Constants;
use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\PDFRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\PDFService;
use App\Models\PDF;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PDFController extends Controller
{
    private function CheckRestrictedParameters($data): ?JsonResponse
    {
        $pdf = new PDF();
        $whitelist = $pdf->getFillable();
        $whitelist[] = Constants::PDF_FILE_KEY_NAME;
        return Validator::CheckRestrictedParameter($data, $whitelist);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('pdf')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PDFRequest $request): JsonResponse
    {
        $postData = $request->post();

        $error = $this->CheckRestrictedParameters($postData);
        if ($error !== null) return $error;

        return PDFService::AddPDF($request->file(Constants::PDF_FILE_KEY_NAME));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $pdf = PDF::find($id);

        if (empty($pdf))
        {
            return ResponseMessage::Send("PDF not found", 404);
        }

        return ResponseMessage::Send('Retrieved data', 200, $pdf->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PDFRequest $request, int $id): JsonResponse
    {
        $requestData = $request->post();
        $error = $this->CheckRestrictedParameters($requestData);
        if ($error !== null) return $error;

        return PDFService::UpdatePDF($request->file(Constants::PDF_FILE_KEY_NAME), $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        return PDFService::DeletePDF($id);
    }
}
