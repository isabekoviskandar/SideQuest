<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateQuestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'nullable|integer',
            'title' => 'nullable|string',
            'address' => 'nullable|string',
            'location' => 'nullable',
            'max_people' => 'nullable',
            'date' => 'nullable|date',
            'starts_at' => 'nullable',
            'ends_at' => 'nullable',
            'website' => 'nullable',
            'phone' => 'nullable|string',
            'additional_phone' => 'nullable|string',
            'cover_image' => 'nullable|image',
            'info' => 'nullable|string',
        ];
    }
}
