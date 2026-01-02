<?php

namespace App\Http\Requests;

use App\Helpers\Constants;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ImageRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        // Validate the incoming file. Refuses anything bigger than 2048 kilobytes (=2MB)
        return [
            Constants::IMAGE_FILE_KEY_NAME => 'image|mimes:jpg,png,webp|max:2048',
            'alt' => 'required|string|max:125',
            'title' => 'required|string|max:125'
        ];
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
