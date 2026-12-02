<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PerusahaanRequest extends FormRequest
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
            'nama' => 'required|string|max:50',
            'bidang_usaha' => 'required|string|max:100',
            'telp' => 'required|string|min:8|max:20',
            'alamat' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'logo_path' => 'nullable|string'
        ];
    }
}
