<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LowonganRequest extends FormRequest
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
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');
        
        return [
            'perusahaan_id' => ['nullable', 'exists:perusahaans,id'],
            'judul' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:100'],
            'deskripsi' => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:255'],
            'persyaratan' => ['nullable', 'string'],
            'lokasi' => ['nullable', 'string'],
            'tipe' => ['nullable', 'in:penuh_waktu,magang,kontrak,paruh_waktu'],
            'gaji_min' => ['nullable', 'integer', 'min:0'],
            'gaji_maks' => ['nullable', 'integer', 'min:0', 'gte:gaji_min'],
            'kuota' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'batas_lamaran' => [$isUpdate ? 'sometimes' : 'required', 'date'],
            'status' => ['nullable', 'in:draft,dibuka,ditutup'],
        ];
    }
}
