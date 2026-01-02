<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LeadOriginRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'ID_lead' => 'required|exists:lead,ID|numeric',
            'url' => 'required|string|max:300',
            'ID_property' => 'exists:property,ID|numeric',
            'ID_category' => 'exists:category,ID|numeric',
            'ID_agent' => 'exists:agent,ID|numeric',
            'source_name' => 'string|max:100',
            'comment' => 'string|max:200',
            'language' => 'required|string|max:3'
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
