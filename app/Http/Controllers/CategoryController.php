<?php

namespace App\Http\Controllers;

use App\Helpers\ArrayProcessingHelper;
use App\Helpers\Constants;
use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\ImageService;
use App\Http\Services\LogService;
use App\Http\Services\MetadataService;
use App\Http\Services\SitemapService;
use App\Models\Category;
use App\Models\CEO;
use App\Models\Image;
use App\Models\Images;
use App\Models\LeadOrigin;
use App\Models\Metadata;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    private function CheckRestrictedParameters($data): ?JsonResponse
    {
        $images = new Images();
        $category = new Category();
        // $pdf = new PDF();
        $metadata = new Metadata();
        $whitelist = $images->getFillable();
        // $whitelist = array_merge($whitelist, $pdf->getFillable());
        $whitelist = array_merge($whitelist, $category->getFillable());
        $whitelist = array_merge($whitelist, $metadata->getFillable());
        $whitelist[] = Constants::IMAGE_FILE_KEY_NAME;
        // $whitelist[] = Constants::PDF_FILE_KEY_NAME;
        return Validator::CheckRestrictedParameter($data, $whitelist);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('category')
            ->join('images', 'images.ID', '=', 'category.ID_image')
            // ->join('pdf', 'pdf.ID', '=', 'category.ID_pdf')
            ->select('category.ID as ID', 'name_en', 'name_ro', 'name_ru',
                'link_en', 'link_ro', 'link_ru', 'images.path as image_path', 'alt', 'title',
                'building_purpose_type', 'building_type', 'housing_condition_type',
                'industrial_purpose_type', 'land_type', 'location', 'renovation_type',
                'area', 'number_of_rooms', 'property_developer'
            )
            ->get()
        ));
    }

    public function indexWithPropertyCount(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            DB::table('category')
                ->leftJoin('property', 'property.ID_category', '=', 'category.ID')
                ->join('images', 'images.ID', '=', 'category.ID_image')
                ->select( 'category.ID', 'category.name_en', 'category.name_ro', 'category.name_ru',
                    'category.link_en', 'category.link_ro', 'category.link_ru', 'images.path as image_path',
                    DB::raw('count(property.ID) as property_count')
                )
                ->groupBy('category.ID', 'category.name_en', 'category.name_ro', 'category.name_ru',
                    'category.link_en', 'category.link_ro', 'category.link_ru', 'images.path')
                ->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        $postData = $request->post();

        $error = $this->CheckRestrictedParameters($postData);
        if ($error !== null) return $error;

        $image = new Image($request->file(Constants::IMAGE_FILE_KEY_NAME), $postData['alt'], $postData['title']);
        $responseImage = ImageService::AddImage($image)->getData();

        if (!$responseImage->success)
        {
            return ResponseMessage::Send($responseImage->message, 400);
        }

        // $responsePDF = PDFService::AddPDF($request->file(Constants::PDF_FILE_KEY_NAME))->getData();

//        if (!$responsePDF->success)
//        {
//            return ResponseMessage::Send($responsePDF->message, 400);
//        }

        $propertyData = [
            'name_en' => $postData['name_en'],
            'name_ro' => $postData['name_ro'],
            'name_ru' => $postData['name_ru'],
            'link_en' => Str::slug($postData['name_en']),
            'link_ro' => Str::slug($postData['name_ro']),
            'link_ru' => Str::slug($postData['name_ru']),
            'ID_image' => $responseImage->data->ID,
            'building_purpose_type' => $postData['building_purpose_type'],
            'building_type' => $postData['building_type'],
            'housing_condition_type' => $postData['housing_condition_type'],
            'industrial_purpose_type' => $postData['industrial_purpose_type'],
            'land_type' => $postData['land_type'],
            'location' => $postData['location'],
            'renovation_type' => $postData['renovation_type'],
            'area' => $postData['area'],
            'number_of_rooms' => $postData['number_of_rooms'],
            'property_developer' => $postData['property_developer']
        ];
        // $postData['ID_pdf'] = $responsePDF->data->ID;
        $propertyData = ArrayProcessingHelper::ConvertBoolToInt($propertyData);
        $categoryID = Category::create($propertyData)->ID;

        $responseMetadata = MetadataService::AddMetadata(null, $categoryID, $postData['meta_title_en'],
            $postData['meta_title_ro'], $postData['meta_title_ru'], $postData['meta_description_en'],
            $postData['meta_description_ro'], $postData['meta_description_ru'])->getData();

        if (!$responseMetadata->success)
        {
            return ResponseMessage::Send($responseMetadata->message, 400);
        }

        SitemapService::UpdateSitemap(null, null, '/real-estate', false);
        SitemapService::AddSitemap(null, $categoryID, null);

        LogService::AddLog($request->user()->ID, "Created new category ".$postData['name_en']." (ID: $categoryID)");

        return ResponseMessage::Send('OK', 201, ['ID' => $categoryID]);
    }

    private function show(mixed $category): JsonResponse
    {
        $image = Images::find($category->ID_image);

        if (empty($image))
        {
            return ResponseMessage::Send("Category image not found", 404);
        }

        // $pdf = PDF::find($category->ID_pdf);

//        if (empty($pdf))
//        {
//            return ResponseMessage::Send("Category pdf not found", 404);
//        }

        $metadata = Metadata::where('ID_category', $category->ID)->first();

        if (empty($metadata))
        {
            return ResponseMessage::Send("Category metadata not found", 404);
        }

        $data = array_merge($category->toArray(), $image->toArray());
        $data['image_path'] = $data['path'];
        unset($data['path']);
//        if (!empty($pdf))
//        {
//            $data['pdf_path'] = $pdf->toArray()['path'];
//        }
        $metadata = $metadata->toArray();
        unset($metadata['ID_property']);
        unset($metadata['ID_category']);
        $data = array_merge($data, $metadata);
        $data['ID'] = $category->ID;

        return ResponseMessage::Send('Retrieved data', 200, $data);
    }

    /**
     * Display the specified resource.
     */
    public function showByID(int $id): JsonResponse
    {
        $category = Category::find($id);

        if (empty($category))
        {
            return ResponseMessage::Send("Category not found", 404);
        }

        return $this->show($category);
    }

    /**
     * Display the specified resource.
     */
    public function showByLinkName(string $linkName): JsonResponse
    {
        $category = Category::where('link_en', $linkName)
                            ->orWhere('link_ro', $linkName)
                            ->orWhere('link_ru', $linkName)->first();

        if (empty($category))
        {
            return ResponseMessage::Send("Category not found", 404);
        }

        return $this->show($category);
    }

    public function transfer(Request $request, int $from, int $to): JsonResponse
    {
        if (empty(Category::find($to)))
        {
            return ResponseMessage::Send("There is no category with ID: $to", 404);
        }

        $properties = Property::where('ID_category', $from)->get();

        foreach ($properties as $property)
        {
            $property->update([
                'ID_category' => $to
            ]);

            SitemapService::UpdateSitemap($property->ID, null, null, false);
        }

        LogService::AddLog($request->user()->ID, "Moved all the properties from the category (ID: $from) to the category (ID: $to)");

        SitemapService::UpdateSitemap(null, $from, '/real-estate', false);
        SitemapService::UpdateSitemap(null, $to, null);

        return ResponseMessage::Send("OK");
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, int $id): JsonResponse
    {
        $category = Category::find($id);

        if (empty($category))
        {
            return ResponseMessage::Send("Category not found", 404);
        }

        $requestData = $request->post();
        $error = $this->CheckRestrictedParameters($requestData);
        if ($error !== null) return $error;

        $image = new Image($request->file(Constants::IMAGE_FILE_KEY_NAME), $requestData['alt'], $requestData['title']);
        ImageService::UpdateImage($image, $category->ID_image)->getData();

        // PDFService::UpdatePDF($request->file(Constants::PDF_FILE_KEY_NAME), $category->ID_pdf)->getData();

        $responseMetadata = MetadataService::UpdateMetadata(null, $id, $requestData['meta_title_en'],
            $requestData['meta_title_ro'], $requestData['meta_title_ru'], $requestData['meta_description_en'],
            $requestData['meta_description_ro'], $requestData['meta_description_ru'])->getData();

        if (!$responseMetadata->success)
        {
            return ResponseMessage::Send($responseMetadata->message, 400);
        }

        $properties = Property::where('ID_category', $id)->get();
        foreach ($properties as $property)
        {
            SitemapService::UpdateSitemap($property->ID, null, null, false);
        }
        SitemapService::UpdateSitemap(null, $id, '/real-estate');

        $requestData = ArrayProcessingHelper::ConvertBoolToInt($requestData);
        $category->name_en = $requestData['name_en'];
        $category->name_ro = $requestData['name_ro'];
        $category->name_ru = $requestData['name_ru'];
        $category->link_en = Str::slug($requestData['name_en']);
        $category->link_ro = Str::slug($requestData['name_ro']);
        $category->link_ru = Str::slug($requestData['name_ru']);
        $category->building_purpose_type = $requestData['building_purpose_type'];
        $category->building_type = $requestData['building_type'];
        $category->housing_condition_type = $requestData['housing_condition_type'];
        $category->industrial_purpose_type = $requestData['industrial_purpose_type'];
        $category->land_type = $requestData['land_type'];
        $category->location = $requestData['location'];
        $category->renovation_type = $requestData['renovation_type'];
        $category->area = $requestData['area'];
        $category->number_of_rooms = $requestData['number_of_rooms'];
        $category->property_developer = $requestData['property_developer'];
        $category->save();

        LogService::AddLog($request->user()->ID, "Updated the category $category->name_en (ID: $category->ID)");

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $category = Category::find($id);

        if (empty($category))
        {
            return ResponseMessage::Send("Category not found", 404);
        }

        if (!empty(Property::where('ID_category', $id)->first()))
        {
            return ResponseMessage::Send("You can't remove this category, while there are properties assigned to it", 400);
        }

        $imageID = $category->ID_image;
        $pdfID = $category->ID_pdf;
        MetadataService::DeleteMetadata(null, $id);
        LeadOrigin::where('ID_category', $id)->delete();
        SitemapService::UpdateSitemap(null, null, '/real-estate', false);
        SitemapService::DeleteSitemap(null, $id, null);
        CEO::where('ID_category', $id)->delete();

        LogService::AddLog($request->user()->ID, "Deleted the category $category->name_en (ID: $category->ID)");

        $category->delete();
        ImageService::DeleteImage($imageID);
        // PDFService::DeletePDF($pdfID);
        return ResponseMessage::Send("OK");
    }
}
