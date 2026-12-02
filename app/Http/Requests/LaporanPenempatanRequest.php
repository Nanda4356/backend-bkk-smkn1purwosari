<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LaporanPenempatanRequest extends FormRequest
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
            'alumni_id' => ['sometimes', 'required', 'integer', 'exists:alumnis,id'],
            'perusahaan_id' => ['sometimes', 'required', 'integer', 'exists:perusahaans,id'],
            'lamaran_id' => ['nullable', 'integer', 'exists:lamarans,id'],
            'jabatan' => ['sometimes', 'required', 'string', 'max:255'],
            'tanggal_mulai' => ['sometimes', 'required', 'date'],
            'status' => ['sometimes', 'required', 'string', Rule::in(['bekerja', 'selesai', 'keluar'])],
        ];
    }

    public function messages(): array
    {
        return [
            'alumni_id.required' => 'Alumni wajib dipilih.',
            'alumni_id.exists' => 'Data alumni tidak ditemukan.',
            'perusahaan_id.required' => 'Perusahaan wajib dipilih.',
            'perusahaan_id.exists' => 'Data perusahaan tidak ditemukan.',
            'lamaran_id.exists' => 'Data lamaran tidak ditemukan.',
            'jabatan.required' => 'Jabatan atau posisi wajib diisi.',
            'jabatan.max' => 'Jabatan maksimal 255 karakter.',
            'tanggal_mulai.required' => 'Tanggal mulai penempatan wajib diisi.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'status.required' => 'Status penempatan wajib diisi.',
            'status.in' => 'Status harus berupa bekerja, selesai, atau keluar.',
        ];
    }
}
