<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveConferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'conference_date' => ['required', 'date_format:Y-m-d'],
            'address' => ['required', 'string', 'max:255'],
            'capacity' => ['nullable', 'integer', 'between:1,10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('site.field_required'),
            'string' => __('site.field_text'),
            'max' => __('site.field_max'),
            'capacity.integer' => __('site.invalid_capacity'),
            'capacity.between' => __('site.invalid_capacity'),
            'conference_date.date_format' => __('site.invalid_date'),
        ];
    }
}