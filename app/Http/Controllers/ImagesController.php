<?php

namespace App\Http\Controllers;

use App\Helpers\Constants;
use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\ImageRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\ImageService;
use App\Models\Image;
use App\Models\Images;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ImagesController extends Controller
{
    private function CheckRestrictedParameters($data): ?JsonResponse
    {
        $images = new Images();
        $whitelist = $images->getFillable();
        $whitelist[] = Constants::IMAGE_FILE_KEY_NAME;
        return Validator::CheckRestrictedParameter($data, $whitelist);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(DB::table('images')->get()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ImageRequest $request): JsonResponse
    {
        $postData = $request->post();

        $error = $this->CheckRestrictedParameters($postData);
        if ($error !== null) return $error;

        $image = new Image($request->file(Constants::IMAGE_FILE_KEY_NAME), $postData['alt'], $postData['title']);
        return ImageService::AddImage($image);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $image = Images::find($id);

        if (empty($image))
        {
            return ResponseMessage::Send("Image not found", 404);
        }

        return ResponseMessage::Send("Retrieved data", 200, $image->toArray());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ImageRequest $request, int $id): JsonResponse
    {
        $postData = $request->post();
        $error = $this->CheckRestrictedParameters($postData);
        if ($error !== null) return $error;

        $image = new Image($request->file(Constants::IMAGE_FILE_KEY_NAME), $postData['alt'], $postData['title']);
        return ImageService::UpdateImage($image, $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        return ImageService::DeleteImage($id);
    }
}
