<?php

namespace App\Http\Controllers;

use App\Helpers\Constants;
use App\Helpers\ResponseMessage;
use App\Helpers\Validator;
use App\Http\Requests\PropertyRequest;
use App\Http\Resources\GenericFilterCollection;
use App\Http\Services\ImageService;
use App\Http\Services\LogService;
use App\Http\Services\MetadataService;
use App\Http\Services\PDFService;
use App\Http\Services\PropertyCarouselService;
use App\Http\Services\SitemapService;
use App\Models\Agent;
use App\Models\Category;
use App\Models\FilterModels\BuildingPurposeType;
use App\Models\FilterModels\BuildingType;
use App\Models\FilterModels\HousingConditionType;
use App\Models\FilterModels\IndustrialPurposeType;
use App\Models\FilterModels\LandType;
use App\Models\FilterModels\Location;
use App\Models\FilterModels\PropertyDeveloper;
use App\Models\FilterModels\RenovationType;
use App\Models\Image;
use App\Models\Images;
use App\Models\LeadOrigin;
use App\Models\Metadata;
use App\Models\PDF;
use App\Models\Property;
use App\Models\PropertyCarousel;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    private function CheckRestrictedParameters($data): ?JsonResponse
    {
        $images = new Images();
        $property = new Property();
        $pdf = new PDF();
        $metadata = new Metadata();
        $propertyCarousel = new PropertyCarousel();
        $whitelist = $images->getFillable();
        $whitelist = array_merge($whitelist, $pdf->getFillable());
        $whitelist = array_merge($whitelist, $property->getFillable());
        $whitelist = array_merge($whitelist, $metadata->getFillable());
        $whitelist = array_merge($whitelist, $propertyCarousel->getFillable());
        $whitelist[] = Constants::IMAGES_FILE_KEY_NAME;
        $whitelist[] = 'carousel_alt';
        $whitelist[] = 'carousel_title';
        $whitelist[] = 'carousel_position';
        $whitelist[] = 'carousel_IDs';
        $whitelist[] = 'carousel_toDelete';
        $whitelist[] = Constants::IMAGE_FILE_KEY_NAME;
        $whitelist[] = Constants::PDF_FILE_KEY_NAME;
        return Validator::CheckRestrictedParameter($data, $whitelist);
    }

    private function FeatureAssemble($features): string
    {
        $result = '';
        foreach ($features as $feature) {
            $result .= $feature . '$$$';
        }
        return trim($result, '$');
    }

    private function indexHelper(): Builder
    {
        return DB::table('property')
                ->join('images', 'images.ID', '=', 'property.ID_main_image')
                ->join('pdf', 'pdf.ID', '=', 'property.ID_pdf')
                ->join('category', 'category.ID', '=', 'property.ID_category')
                ->leftJoin('location', 'location.ID', '=', 'property.ID_location')
                ->select('property.ID as ID', 'property.name_en as property_en', 'property.name_ro as property_ro', 'property.name_ru as property_ru',
                    'property.link_en as link_en', 'property.link_ro as link_ro', 'property.link_ru as link_ru',
                    'description_en', 'description_ro', 'description_ru','images.path as main_image_path', 'alt', 'title',
                    'pdf.path as pdf_path', 'ID_agent', 'property.ID_category', 'category.name_en as category_en',
                    'category.name_ro as category_ro', 'category.name_ru as category_ru', 'price', 'ID_price_type', 'property.area',
                    'property.number_of_rooms', 'ID_building_purpose_type', 'ID_building_type', 'ID_housing_condition_type',
                    'ID_industrial_purpose_type', 'ID_land_type', 'ID_location', 'location.name_en as location_en',
                    'location.name_ro as location_ro', 'location.name_ru as location_ru', 'ID_renovation_type',
                    'ID_property_developer', 'pin', 'is_archived'
                );
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            $this->indexHelper()
                ->get()
        ));
    }

    public function indexPinned(): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            $this->indexHelper()
                ->where('pin', 1)
                ->get()
        ));
    }

    public function indexByAgent(int $agentID): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            $this->indexHelper()
                ->where("ID_agent", "=", $agentID)
                ->get()
        ));
    }

    public function indexByCategory(int $categoryID): JsonResponse
    {
        return response()->json(new GenericFilterCollection(
            $this->indexHelper()
                ->where("ID_category", "=", $categoryID)
                ->get()
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PropertyRequest $request): JsonResponse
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

        $responsePDF = PDFService::AddPDF($request->file(Constants::PDF_FILE_KEY_NAME))->getData();

        if (!$responsePDF->success)
        {
            return ResponseMessage::Send($responsePDF->message, 400);
        }

        $postData['ID_main_image'] = $responseImage->data->ID;
        $postData['ID_pdf'] = $responsePDF->data->ID;
        $postData['link_en'] = Str::slug($postData['name_en']);
        $postData['link_ro'] = Str::slug($postData['name_ro']);
        $postData['link_ru'] = Str::slug($postData['name_ru']);
        unset($postData['alt']);
        unset($postData['title']);
        unset($postData[Constants::IMAGE_FILE_KEY_NAME]);
        unset($postData[Constants::PDF_FILE_KEY_NAME]);

        if (isset($postData['features_en']))
        {
            $postData['features_en'] = $this->FeatureAssemble($postData['features_en']);
        }
        if (isset($postData['features_ro']))
        {
            $postData['features_ro'] = $this->FeatureAssemble($postData['features_ro']);
        }
        if (isset($postData['features_ru']))
        {
            $postData['features_ru'] = $this->FeatureAssemble($postData['features_ru']);
        }

        if (isset($postData['is_archived']))
        {
            $postData['is_archived'] = $postData['is_archived'] ? 1 : 0;
        }

        $url = null;
        if (isset($postData['pin']))
        {
            $url = $postData['pin'] ? '/' : null;
            $postData['pin'] = $postData['pin'] ? 1 : 0;
        }

         $propertyID = Property::create($postData)->ID;

        $responseMetadata = MetadataService::AddMetadata($propertyID, null, $postData['meta_title_en'],
            $postData['meta_title_ro'], $postData['meta_title_ru'], $postData['meta_description_en'],
            $postData['meta_description_ro'], $postData['meta_description_ru'])->getData();

        if (!$responseMetadata->success)
        {
            return ResponseMessage::Send($responseMetadata->message, 400);
        }

        SitemapService::UpdateSitemap(null, $postData['ID_category'], $url, false);
        SitemapService::AddSitemap($propertyID, null, null);

        if (isset($postData['carousel_alt']))
        {
            $responseCarousel = PropertyCarouselService::AddPropertyCarouselItems(
                $propertyID,
                $request->file(Constants::IMAGES_FILE_KEY_NAME),
                $postData['carousel_alt'],
                $postData['carousel_title'],
                $postData['carousel_position']
            )->getData();

            if (!$responseCarousel->success)
            {
                return ResponseMessage::Send($responseCarousel->message, 400);
            }
        }

        LogService::AddLog($request->user()->ID, "Created new property ".$postData['name_en']." (ID: $propertyID)");

        return ResponseMessage::Send('OK', 201, ['ID' => $propertyID]);
    }

    public function toggleArchive(Request $request, int $id): JsonResponse
    {
        $property = Property::find($id);

        if (empty($property))
        {
            return ResponseMessage::Send("There is no property with ID: $id", 404);
        }

        $property->pin = 0;
        $property->is_archived = 1 - $property->is_archived;
        $property->save();

        LogService::AddLog($request->user()->ID, "Archived the property $property->name_en (ID: $property->ID)");

        $url = $property->pin ? '/' : null;
        SitemapService::UpdateSitemap($id, $property->ID_category, $url);

        return ResponseMessage::Send("OK");
    }

    public function togglePin(Request $request, int $id): JsonResponse
    {
        $property = Property::find($id);

        if (empty($property))
        {
            return ResponseMessage::Send("There is no property with ID: $id", 404);
        }

        $property->is_archived = 0;
        $property->pin = 1 - $property->pin;
        $property->save();

        LogService::AddLog($request->user()->ID, "Pinned the property $property->name_en (ID: $property->ID)");

        SitemapService::UpdateSitemap(null, null, '/');

        return ResponseMessage::Send("OK");
    }

    /**
     * Display the specified resource.
     */
    private function show(mixed $property): JsonResponse
    {
        $image = Images::find($property->ID_main_image);

        if (empty($image))
        {
            return ResponseMessage::Send("Property image not found", 404);
        }

        $pdf = PDF::find($property->ID_pdf);

        if (empty($pdf))
        {
            return ResponseMessage::Send("Property pdf not found", 404);
        }

        $agent = Agent::find($property->ID_agent);

        if (empty($agent))
        {
            return ResponseMessage::Send("Property agent not found", 404);
        }

        $agentImage = Images::find($agent->ID_image);

        if (empty($agentImage))
        {
            return ResponseMessage::Send("Agent image not found", 404);
        }

        $category = Category::find($property->ID_category);

        if (empty($category))
        {
            return ResponseMessage::Send("Property category not found", 404);
        }

        $metadata = Metadata::where('ID_property', $property->ID)->first();

        if (empty($metadata))
        {
            return ResponseMessage::Send("Property metadata not found", 404);
        }

        $buildingPurposeType = BuildingPurposeType::find($property->ID_building_purpose_type);
        $buildingType = BuildingType::find($property->ID_building_type);
        $housingConditionType = HousingConditionType::find($property->ID_housing_condition_type);
        $industrialPurposeType = IndustrialPurposeType::find($property->ID_industrial_purpose_type);
        $landType = LandType::find($property->ID_land_type);
        $renovationType = RenovationType::find($property->ID_renovation_type);
        $location = Location::find($property->ID_location);
        $propertyDeveloper = PropertyDeveloper::find($property->ID_property_developer);

        $dataDB = [$category, $buildingPurposeType, $buildingType, $housingConditionType,
            $industrialPurposeType, $landType, $renovationType, $location];
        $dataDBName = ['category', 'building_purpose_type', 'building_type', 'housing_condition_type', 'industrial_purpose_type',
            'land_type', 'renovation_type', 'location'];

        $data = $property->toArray();

        $data['main_image_path'] = $image->path;
        $data['main_image_alt'] = $image->alt;
        $data['main_image_title'] = $image->title;

        $data['pdf_path'] = $pdf->path;

        $data['agent_ro'] = $agent->name_ro;
        $data['agent_ru'] = $agent->name_ru;
        $data['agent_phone'] = $agent->phone;
        $data['agent_image_path'] = $agentImage->path;
        $data['agent_image_alt'] = $agentImage->alt;
        $data['agent_image_title'] = $agentImage->title;

        for($i = 0; $i < count($dataDB); $i++)
        {
            if (empty($dataDB[$i])) continue;

            $data[$dataDBName[$i].'_en'] = $dataDB[$i]->name_en;
            $data[$dataDBName[$i].'_ro'] = $dataDB[$i]->name_ro;
            $data[$dataDBName[$i].'_ru'] = $dataDB[$i]->name_ru;
        }

        if (!empty($propertyDeveloper))
        {
            $data['property_developer'] = $propertyDeveloper->name;
        }

        $metadata = $metadata->toArray();
        unset($metadata['ID_property']);
        unset($metadata['ID_category']);
        $data = array_merge($data, $metadata);
        $data['ID'] = $property->ID;

        $carousel = PropertyCarouselService::GetPropertyCarouselItems($property->ID);
        $data['carousel'] = $carousel->toArray();

        return ResponseMessage::Send('Retrieved data', 200, $data);
    }

    public function showByID(int $id): JsonResponse
    {
        $property = Property::find($id);

        if (empty($property))
        {
            return ResponseMessage::Send("Property not found", 404);
        }

        return $this->show($property);
    }

    public function showByLinkName(string $linkName)
    {
        $property = Property::where('link_en', $linkName)
                            ->orWhere('link_ro', $linkName)
                            ->orWhere('link_ru', $linkName)->first();

        if (empty($property))
        {
            return ResponseMessage::Send("Property not found", 404);
        }

        return $this->show($property);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PropertyRequest $request, int $id): JsonResponse
    {
        $property = Property::find($id);

        if (empty($property))
        {
            return ResponseMessage::Send("Property not found", 404);
        }

        $requestData = $request->post();
        $error = $this->CheckRestrictedParameters($requestData);
        if ($error !== null) return $error;

        $image = new Image($request->file(Constants::IMAGE_FILE_KEY_NAME), $requestData['alt'], $requestData['title']);
        ImageService::UpdateImage($image, $property->ID_main_image);
        PDFService::UpdatePDF($request->file(Constants::PDF_FILE_KEY_NAME), $property->ID_pdf);
        $url = $property->pin ? '/' : null;
        SitemapService::UpdateSitemap($id, $property->ID_category, $url);

        $responseMetadata = MetadataService::UpdateMetadata($id, null, $requestData['meta_title_en'],
            $requestData['meta_title_ro'], $requestData['meta_title_ru'], $requestData['meta_description_en'],
            $requestData['meta_description_ro'], $requestData['meta_description_ru'])->getData();

        if (!$responseMetadata->success)
        {
            return ResponseMessage::Send($responseMetadata->message, 400);
        }

        if (isset($requestData['carousel_alt']))
        {
            $carousel_toDelete = null;
            if (isset($requestData['carousel_toDelete'])) $carousel_toDelete = $requestData['carousel_toDelete'];

            $responseCarousel = PropertyCarouselService::UpdatePropertyCarouselItems(
                $id,
                $requestData['carousel_IDs'],
                $request->file(Constants::IMAGES_FILE_KEY_NAME),
                $requestData['carousel_alt'],
                $requestData['carousel_title'],
                $requestData['carousel_position'],
                $carousel_toDelete
            )->getData();

            if (!$responseCarousel->success)
            {
                return ResponseMessage::Send($responseCarousel->message, 400);
            }
        }

        $property->name_en = $requestData['name_en'];
        $property->name_ro = $requestData['name_ro'];
        $property->name_ru = $requestData['name_ru'];
        $property->link_en = Str::slug($requestData['name_en']);
        $property->link_ro = Str::slug($requestData['name_ro']);
        $property->link_ru = Str::slug($requestData['name_ru']);
        $property->ID_agent = $requestData['ID_agent'];
        $property->ID_category = $requestData['ID_category'];
        $property->price = $requestData['price'];
        $property->ID_price_type = $requestData['ID_price_type'];
        $property->area = $requestData['area'];

        if (isset($requestData['description_en']))
        {
            $property->description_en = $requestData['description_en'];
        }
        if (isset($requestData['description_ro']))
        {
            $property->description_ro = $requestData['description_ro'];
        }
        if (isset($requestData['description_ru']))
        {
            $property->description_ru = $requestData['description_ru'];
        }
        if (isset($requestData['features_en']))
        {
            $property->features_en = $this->FeatureAssemble($requestData['features_en']);
        }
        if (isset($requestData['features_ro']))
        {
            $property->features_ro = $this->FeatureAssemble($requestData['features_ro']);
        }
        if (isset($requestData['features_ru']))
        {
            $property->features_ru = $this->FeatureAssemble($requestData['features_ru']);
        }
        if (isset($requestData['number_of_rooms']))
        {
            $property->number_of_rooms = $requestData['number_of_rooms'];
        }
        if (isset($requestData['ID_building_purpose_type']))
        {
            $property->ID_building_purpose_type = $requestData['ID_building_purpose_type'];
        }
        if (isset($requestData['ID_building_type']))
        {
            $property->ID_building_type = $requestData['ID_building_type'];
        }
        if (isset($requestData['ID_housing_condition_type']))
        {
            $property->ID_housing_condition_type = $requestData['ID_housing_condition_type'];
        }
        if (isset($requestData['ID_industrial_purpose_type']))
        {
            $property->ID_industrial_purpose_type = $requestData['ID_industrial_purpose_type'];
        }
        if (isset($requestData['ID_land_type']))
        {
            $property->ID_land_type = $requestData['ID_land_type'];
        }
        if (isset($requestData['ID_location']))
        {
            $property->ID_location = $requestData['ID_location'];
        }
        if (isset($requestData['ID_renovation_type']))
        {
            $property->ID_renovation_type = $requestData['ID_renovation_type'];
        }
        if (isset($requestData['ID_property_developer']))
        {
            $property->ID_property_developer = $requestData['ID_property_developer'];
        }
        if (isset($requestData['is_archived']))
        {
            $property->is_archived = $requestData['is_archived'] ? 1 : 0;
        }
        if (isset($requestData['pin']))
        {
            $property->pin = $requestData['pin'] ? 1 : 0;
        }

        $property->save();

        LogService::AddLog($request->user()->ID, "Updated the property $property->name_en (ID: $property->ID)");

        return ResponseMessage::Send("OK", 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $property = Property::find($id);

        if (empty($property))
        {
            return ResponseMessage::Send("Property not found", 404);
        }

        $imageID = $property->ID_main_image;
        $pdfID = $property->ID_pdf;
        PropertyCarouselService::DeleteCarouselByPropertyID($id);
        MetadataService::DeleteMetadata($id, null);
        LeadOrigin::where('ID_property', $id)->delete();
        $url = $property->pin ? '/' : null;
        SitemapService::UpdateSitemap(null, $property->ID_category, $url, false);
        SitemapService::DeleteSitemap($id, null, null);
        LogService::AddLog($request->user()->ID, "Deleted the property $property->name_en (ID: $property->ID)");
        $property->delete();
        ImageService::DeleteImage($imageID);
        PDFService::DeletePDF($pdfID);
        return ResponseMessage::Send("OK");
    }
}
