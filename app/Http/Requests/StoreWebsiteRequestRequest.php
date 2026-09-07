<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWebsiteRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp' => 'nullable|string|max:50',
            'telegram' => 'nullable|string|max:100',
            'website_type' => 'required|in:business,ecommerce,portfolio,blog,landing_page,other',
            'description' => 'required|string|min:10|max:10000',
        ];
    }

    public function messages(): array
    {
        return [
            'whatsapp.required' => 'Please provide at least a WhatsApp or Telegram contact.',
            'telegram.required' => 'Please provide at least a WhatsApp or Telegram contact.',
            'website_type.in' => 'Please select a valid website type.',
            'description.min' => 'Please describe your website needs in at least 10 characters.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (empty($this->whatsapp) && empty($this->telegram)) {
                $validator->errors()->add('contact', 'Please provide at least a WhatsApp or Telegram contact.');
            }
        });
    }
}
