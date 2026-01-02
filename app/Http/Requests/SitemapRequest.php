<?php

namespace App\Http\Requests;

use App\Helpers\Constants;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SitemapRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $rules = [
            'url' => 'required_without_all:ID_property,ID_category'
        ];

        if ($this->isMethod('post'))
        {
            $rules = [
                'ID_property' => 'required_without_all:ID_category,url|unique:sitemap|numeric|exists:property,ID',
                'ID_category' => 'required_without_all:ID_property,url|unique:sitemap|numeric|exists:category,ID',
                'url' => 'required_without_all:ID_property,ID_category|unique:sitemap'
            ];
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
