<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'section_type' => 'required|in:experience,education,skills,projects,social_links',
            'content' => 'required',
            'order' => 'nullable|integer',
            'section_id' => 'nullable|integer|exists:profile_sections,id',
        ];
    }
}
