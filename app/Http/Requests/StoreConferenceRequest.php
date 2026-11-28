<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'conference_date' => ['required', 'date_format:Y-m-d'],
            'address' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('site.field_required'),
            'string' => __('site.field_text'),
            'max' => __('site.field_max'),
            'conference_date.date_format' => __('site.invalid_date'),
        ];
    }
}