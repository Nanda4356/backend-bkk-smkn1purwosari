<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LamaranRequest extends FormRequest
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
            'lowongan_id' => ($isUpdate ? 'sometimes|' : 'required|') . 'integer|exists:lowongans,id',
            'alumni_id' => ($isUpdate ? 'sometimes|' : 'required|') . 'integer|exists:alumnis,id',
            'surat_lamaran' => 'nullable|string',
            'cv_path' => 'nullable|string|max:2048',
            'status' => 'nullable|in:dikirim,diproses,wawancara,diterima,ditolak',
            'catatan_perusahaan' => 'nullable|string',
        ];
    }
}
