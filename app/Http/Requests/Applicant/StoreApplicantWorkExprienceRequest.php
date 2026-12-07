<?php

namespace App\Http\Requests\Applicant;

use App\Http\Requests\Concerns\UppercasesInput;
use App\Models\ApplicantWorkExprience;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreApplicantWorkExprienceRequest extends FormRequest
{
    use UppercasesInput;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->uppercaseInput([
            'previous_applied_position',
            'experiences.*.company_name',
            'experiences.*.company_address',
            'experiences.*.position',
            'experiences.*.division',
            'experiences.*.job_desc',
            'experiences.*.facility',
            'experiences.*.reason_for_leaving',
            'experiences.*.reference_name',
            'experiences.*.reference_position',
        ]);

        if ($this->has('experiences') && is_array($this->input('experiences'))) {
            $experiences = $this->input('experiences');
            foreach ($experiences as $key => $exp) {
                if (isset($exp['salary']) && is_string($exp['salary'])) {
                    $cleaned = preg_replace('/[^0-9]/', '', $exp['salary']);
                    $experiences[$key]['salary'] = $cleaned !== '' ? (int) $cleaned : null;
                }

                foreach (['company_phone', 'reference_phone'] as $phoneField) {
                    if (array_key_exists($phoneField, $exp) && is_string($exp[$phoneField])) {
                        $cleanedPhone = preg_replace('/[^0-9]/', '', $exp[$phoneField]);
                        $experiences[$key][$phoneField] = $cleanedPhone !== '' ? $cleanedPhone : null;
                    }
                }

                $hasEntry = ! empty($exp['company_name']) || ! empty($exp['position']);
                $isSosro = ((string) $this->input('has_worked_in_sosro') === '1' && (int) $key === 0)
                    || ApplicantWorkExprience::isSosroCompany($exp['company_name'] ?? null);

                if ($hasEntry && $isSosro) {
                    $experiences[$key]['gross_netto'] = 'Gross';
                } elseif ((int) $key === 0 && empty($exp['gross_netto']) && $hasEntry) {
                    $experiences[$key]['gross_netto'] = 'Gross';
                }
            }
            $this->merge(['experiences' => $experiences]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'has_applied_sosro' => ['nullable', 'in:y,n'],
            'previous_applied_position' => ['required_if:has_applied_sosro,y', 'nullable', 'string', 'max:255'],
            'previous_applied_year' => ['required_if:has_applied_sosro,y', 'nullable', 'digits:4', 'integer'],
            'experiences' => ['nullable', 'array', 'max:3'],
            'experiences.*.company_name' => ['nullable', 'string', 'max:255'],
            'experiences.*.company_address' => ['nullable', 'string', 'max:255'],
            'experiences.*.company_phone' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'between:10,15'],
            'experiences.*.position' => ['nullable', 'string', 'max:255'],
            'experiences.*.division' => ['nullable', 'string', 'max:255'],
            'experiences.*.lob_id' => ['nullable', 'integer', 'exists:t_line_of_business,LOB_ID'],
            'experiences.*.job_desc' => ['nullable', 'string', 'max:2000'],
            'experiences.*.salary' => ['nullable', 'numeric', 'min:0'],
            'experiences.*.gross_netto' => ['required_with:experiences.*.company_name,experiences.*.position', 'nullable', 'string', 'in:Gross,Netto'],
            'experiences.*.start_date' => ['nullable', 'date', 'before_or_equal:today'],
            'experiences.*.end_date' => ['nullable', 'date', 'after_or_equal:experiences.*.start_date'],
            'experiences.*.facility' => ['nullable', 'string', 'max:50'],
            'experiences.*.reason_for_leaving' => ['nullable', 'string', 'max:255'],
            'experiences.*.reference_name' => ['nullable', 'string', 'max:255'],
            'experiences.*.reference_position' => ['nullable', 'string', 'max:255'],
            'experiences.*.reference_phone' => ['nullable', 'string', 'regex:/^[0-9]+$/', 'between:10,15'],
            'redirect_step' => ['nullable', 'string', 'in:personal,family,education,workExperience,index'],
        ];
    }

    public function attributes(): array
    {
        return [
            'has_applied_sosro' => 'riwayat melamar di Sosro',
            'previous_applied_position' => 'posisi yang pernah dilamar',
            'previous_applied_year' => 'tahun melamar',
            'experiences' => 'riwayat pengalaman kerja',
            'experiences.*.company_name' => 'nama perusahaan',
            'experiences.*.company_address' => 'alamat perusahaan',
            'experiences.*.company_phone' => 'nomor telepon perusahaan',
            'experiences.*.position' => 'jabatan / posisi',
            'experiences.*.division' => 'divisi / departemen',
            'experiences.*.lob_id' => 'bidang usaha (LOB)',
            'experiences.*.job_desc' => 'uraian tugas / pekerjaan',
            'experiences.*.salary' => 'gaji terakhir',
            'experiences.*.gross_netto' => 'jenis gaji (gross/netto)',
            'experiences.*.start_date' => 'tanggal mulai bekerja',
            'experiences.*.end_date' => 'tanggal selesai bekerja',
            'experiences.*.facility' => 'fasilitas / tunjangan',
            'experiences.*.reason_for_leaving' => 'alasan berhenti',
            'experiences.*.reference_name' => 'nama referensi atasan',
            'experiences.*.reference_position' => 'jabatan referensi atasan',
            'experiences.*.reference_phone' => 'nomor telepon referensi atasan',
        ];
    }

    public function messages(): array
    {
        return [
            'experiences.*.company_name.string' => 'Nama perusahaan harus berupa teks.',
            'experiences.*.company_name.max' => 'Nama perusahaan maksimal 255 karakter.',
            'experiences.*.company_address.string' => 'Alamat perusahaan harus berupa teks.',
            'experiences.*.company_address.max' => 'Alamat perusahaan maksimal 255 karakter.',
            'experiences.*.company_phone.regex' => 'Nomor telepon perusahaan hanya boleh berisi angka.',
            'experiences.*.company_phone.between' => 'Nomor telepon perusahaan harus terdiri dari 10 sampai 15 digit angka.',
            'experiences.*.position.string' => 'Jabatan / posisi harus berupa teks.',
            'experiences.*.position.max' => 'Jabatan / posisi maksimal 255 karakter.',
            'experiences.*.division.string' => 'Divisi / departemen harus berupa teks.',
            'experiences.*.division.max' => 'Divisi / departemen maksimal 255 karakter.',
            'experiences.*.lob_id.exists' => 'Bidang usaha (LOB) yang dipilih tidak valid.',
            'experiences.*.job_desc.string' => 'Uraian tugas / pekerjaan harus berupa teks.',
            'experiences.*.job_desc.max' => 'Uraian tugas / pekerjaan maksimal 2000 karakter.',
            'experiences.*.salary.numeric' => 'Gaji terakhir harus berupa angka.',
            'experiences.*.salary.min' => 'Gaji terakhir tidak boleh bernilai negatif.',
            'experiences.*.gross_netto.required_with' => 'Jenis gaji (Gross / Netto) wajib dipilih.',
            'experiences.*.gross_netto.in' => 'Pilihan jenis gaji harus Gross atau Netto.',
            'experiences.*.start_date.date' => 'Format tanggal mulai bekerja tidak valid.',
            'experiences.*.start_date.before_or_equal' => 'Tanggal mulai bekerja tidak boleh melebihi hari ini.',
            'experiences.*.end_date.date' => 'Format tanggal selesai bekerja tidak valid.',
            'experiences.*.end_date.after_or_equal' => 'Tanggal selesai bekerja harus sama atau setelah tanggal mulai.',
            'experiences.*.facility.string' => 'Fasilitas harus berupa teks.',
            'experiences.*.facility.max' => 'Fasilitas maksimal 50 karakter.',
            'experiences.*.reference_name.string' => 'Nama referensi atasan harus berupa teks.',
            'experiences.*.reference_name.max' => 'Nama referensi atasan maksimal 255 karakter.',
            'experiences.*.reference_position.string' => 'Jabatan referensi atasan harus berupa teks.',
            'experiences.*.reference_position.max' => 'Jabatan referensi atasan maksimal 255 karakter.',
            'experiences.*.reference_phone.regex' => 'Nomor telepon referensi hanya boleh berisi angka.',
            'experiences.*.reference_phone.between' => 'Nomor telepon referensi harus terdiri dari 10 sampai 15 digit angka.',
            'experiences.*.reason_for_leaving.string' => 'Alasan berhenti harus berupa teks.',
            'experiences.*.reason_for_leaving.max' => 'Alasan berhenti maksimal 255 karakter.',
            'experiences.max' => 'Maksimal riwayat pengalaman kerja yang dapat dimasukkan adalah 3.',
            'previous_applied_position.required_if' => 'Jabatan posisi wajib diisi jika pernah melamar di PT Sinar Sosro Gunung Slamat / Group.',
            'previous_applied_year.required_if' => 'Tahun wajib diisi jika pernah melamar di PT Sinar Sosro Gunung Slamat / Group.',
            'previous_applied_year.digits' => 'Tahun melamar harus terdiri dari 4 digit angka.',
        ];
    }
}
