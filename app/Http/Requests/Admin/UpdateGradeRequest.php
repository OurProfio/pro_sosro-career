<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGradeRequest extends FormRequest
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
            'GRADE_CODE' => ['required', 'string', 'max:20'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'GRADE_CODE.required' => 'Kode grade wajib diisi.',
            'GRADE_CODE.max' => 'Kode grade maksimal 20 karakter.',
        ];
    }
}
