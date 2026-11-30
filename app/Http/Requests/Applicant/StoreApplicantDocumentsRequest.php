<?php

namespace App\Http\Requests\Applicant;

use App\Models\ApplicantDocument;
use Illuminate\Foundation\Http\FormRequest;

class StoreApplicantDocumentsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $applicant = $this->user()?->applicant;

        return $applicant !== null && $applicant->canModifyDocuments();
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('bank_account')) {
            $cleanedAccount = preg_replace('/[^0-9]/', '', (string) $this->input('bank_account'));
            $this->merge([
                'bank_account' => $cleanedAccount !== '' ? $cleanedAccount : null,
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'bank_account' => ['nullable', 'digits_between:8,20'],
            'account_name' => ['nullable', 'string', 'max:100'],
            'documents' => ['nullable', 'array'],
        ];

        foreach (ApplicantDocument::definitions() as $type => $definition) {
            $mimes = implode(',', $definition['mimes']);
            $maxKb = $definition['max_kb'];
            $rules["documents.{$type}"] = ['nullable', 'file', "mimes:{$mimes}", "max:{$maxKb}"];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $attributes = [
            'bank_account' => 'Nomor Rekening BCA',
            'account_name' => 'Nama Pemilik Rekening BCA',
        ];

        foreach (ApplicantDocument::definitions() as $type => $definition) {
            $attributes["documents.{$type}"] = $definition['label'];
        }

        return $attributes;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bank_account.digits_between' => 'Nomor Rekening BCA harus terdiri dari 8 hingga 20 digit angka.',
            'account_name.max' => 'Nama Pemilik Rekening BCA maksimal 100 karakter.',
            'documents.*.file' => 'Berkas :attribute tidak valid.',
            'documents.*.mimes' => 'Format berkas :attribute harus berupa :values.',
            'documents.*.max' => 'Ukuran berkas :attribute maksimal 5 MB.',
        ];
    }
}
