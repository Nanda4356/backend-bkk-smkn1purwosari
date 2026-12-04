<?php

namespace App\Http\Requests;

use App\Models\Alumni;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterAlumniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $nisn = $this->input('nisn');

        $alumniSudahAda = is_string($nisn)
            && Alumni::where('nisn', $nisn)->exists();

        $wajibUntukAlumniBaru = Rule::requiredIf(
            !$alumniSudahAda
        );

        return [
            'nisn' => ['required', 'digits:10'],

            'nama' => [
                $wajibUntukAlumniBaru,
                'nullable',
                'string',
                'max:50',
            ],

            'jurusan' => [
                $wajibUntukAlumniBaru,
                'nullable',
                'string',
                'exists:jurusans,kode',
            ],

            'tahun' => [
                $wajibUntukAlumniBaru,
                'nullable',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ],

            'telp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],

            'email' => [
                'required',
                'email',
                'max:100',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ];
    }
}
