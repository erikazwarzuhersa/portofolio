<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePesanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kontak' => ['required', 'string', 'max:255'],
            'layanan_id' => ['required', 'integer', 'exists:layanan,id'],
            'isi' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('portfolio.validation.required'),
            'string' => __('portfolio.validation.string'),
            'integer' => __('portfolio.validation.integer'),
            'exists' => __('portfolio.validation.exists'),
            'max' => __('portfolio.validation.max'),
        ];
    }
}
