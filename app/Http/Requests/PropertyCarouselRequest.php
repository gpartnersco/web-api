<?php

namespace App\Http\Requests;

use App\Helpers\Constants;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PropertyCarouselRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        // Validate the incoming file. Refuses anything bigger than 20000 kilobytes (=20MB)
        $rules = [
            Constants::IMAGES_FILE_KEY_NAME.'.*' => 'image|mimes:jpg,png,webp|max:20000',
            'carousel_alt' => 'required_with:ID_property,carousel_title,carousel_position,'.Constants::IMAGES_FILE_KEY_NAME,
            'carousel_alt.*' => 'required|string|max:125',
            'carousel_title' => 'required_with:ID_property,carousel_alt,carousel_position,'.Constants::IMAGES_FILE_KEY_NAME,
            'carousel_title.*' => 'required|string|max:125',
            'carousel_position' => 'required_with:ID_property,carousel_alt,carousel_title,'.Constants::IMAGES_FILE_KEY_NAME,
            'carousel_position.*' => 'required|numeric'
        ];

        if ($this->isMethod('post')) {
            $rules[Constants::IMAGES_FILE_KEY_NAME] = 'required_with:carousel_alt,carousel_position,carousel_title';
            $rules['ID_property'] = 'required|numeric|exists:property,ID';
        }

        if ($this->isMethod('put')) {
            $rules['carousel_IDs'] = 'required_with:carousel_toDelete,carousel_alt,carousel_position,carousel_title'.Constants::IMAGES_FILE_KEY_NAME;
            $rules['carousel_toDelete'] = 'required_with:carousel_ID,carousel_alt,carousel_position,carousel_title'.Constants::IMAGES_FILE_KEY_NAME;
        }

        return $rules;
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
