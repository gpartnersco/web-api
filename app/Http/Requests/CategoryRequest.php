<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class CategoryRequest extends FormRequest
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
            'building_purpose_type' => 'required|boolean',
            'building_type' => 'required|boolean',
            'housing_condition_type' => 'required|boolean',
            'industrial_purpose_type' => 'required|boolean',
            'land_type' => 'required|boolean',
            'location' => 'required|boolean',
            'renovation_type' => 'required|boolean',
            'area' => 'required|boolean',
            'number_of_rooms' => 'required|boolean',
            'property_developer' => 'required|boolean'
        ],
        (new ImageRequest())->rules());
        $rules = array_merge($rules, (new MetadataRequest())->rules());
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
