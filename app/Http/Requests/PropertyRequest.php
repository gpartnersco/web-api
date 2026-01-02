<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PropertyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $rules = array_merge([
            'name_en' => 'required|string|max:100',
            'name_ro' => 'required|string|max:100',
            'name_ru' => 'required|string|max:100',
            'description_en' => 'max:1000',
            'description_ro' => 'max:1000',
            'description_ru' => 'max:1000',
            'ID_agent' => 'required|numeric|exists:agent,ID',
            'ID_category' => 'required|numeric|exists:category,ID',
            'area' => 'required|numeric',
            'ID_price_type' => 'required|numeric|exists:price_type,ID',
            'ID_building_purpose_type' => 'numeric|exists:building_purpose_type,ID',
            'ID_building_type' => 'numeric|exists:building_type,ID',
            'ID_housing_condition_type' => 'numeric|exists:housing_condition_type,ID',
            'ID_industrial_purpose_type' => 'numeric|exists:industrial_purpose_type,ID',
            'ID_land_type' => 'numeric|exists:land_type,ID',
            'ID_renovation_type' => 'numeric|exists:renovation_type,ID',
            'ID_location' => 'numeric|exists:location,ID',
            'ID_property_developer' => 'numeric|exists:property_developer,ID',
            'pin' => 'numeric|boolean',
            'is_archived' => 'numeric|boolean'
        ],
        (new ImageRequest())->rules());
        $rules = array_merge($rules, (new MetadataRequest())->rules());
        $rules = array_merge($rules, (new PropertyCarouselRequest())->rules());
        unset($rules['ID_property']);
        unset($rules['ID_category']);

        return array_merge($rules, (new PDFRequest())->rules());
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Errors',
            'data' => $validator->errors()
        ]));
    }
}
