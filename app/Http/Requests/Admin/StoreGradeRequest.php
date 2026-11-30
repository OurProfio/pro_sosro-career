<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('GRADE_CODE')) {
            $this->merge([
                'GRADE_CODE' => strtoupper(trim((string) $this->input('GRADE_CODE'))),
            ]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'GRADE_ID' => ['required', 'integer', 'min:1', 'max:99', 'unique:thrm_list_grade,GRADE_ID'],
            'GRADE_CODE' => ['required', 'string', 'max:20'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'GRADE_ID.required' => 'Angka grade wajib diisi.',
            'GRADE_ID.integer' => 'Angka grade harus berupa bilangan bulat.',
            'GRADE_ID.min' => 'Angka grade minimal 1.',
            'GRADE_ID.max' => 'Angka grade maksimal 99.',
            'GRADE_ID.unique' => 'Angka grade tersebut sudah terdaftar.',
            'GRADE_CODE.required' => 'Kode grade wajib diisi.',
            'GRADE_CODE.max' => 'Kode grade maksimal 20 karakter.',
        ];
    }
}
