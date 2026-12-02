<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $isCreate = $this->isMethod('post');
        $userId = $this->route('user')?->id ?? $this->route('user');
        $param = $this->route('user');
        $userId = $param instanceof User ? $param->id : $param;

        return [
            'name' => [$isCreate ? 'required' : 'sometimes', 'string', 'min:3', 'max:50'],
            'email' => [
                $isCreate ? 'required' : 'sometimes',
                'string',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'password' => [$isCreate ? 'required' : 'nullable', 'string', 'min:8', 'max:72'],
            'role' => ['sometimes', 'string', Rule::in(['alumni', 'admin', 'perusahaan'])],
            'status' => ['sometimes', 'string', Rule::in(['aktif', 'nonaktif'])],
            'perusahaan_id' => [
                Rule::requiredIf(fn() => $this->input('role') === 'perusahaan'),
                'nullable',
                'exists:perusahaans,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.min' => 'Nama pengguna minimal 3 karakter.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password maksimal 72 karakter.',
            'perusahaan_id.required' => 'Pilih perusahaan terlebih dahulu.',
            'perusahaan_id.exists' => 'Perusahaan tidak ditemukan.',
        ];
    }
}
