<?php

namespace App\Models;

use Database\Factories\ApplicantWorkExprienceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(
    'applicant_id',
    'company_name',
    'company_address',
    'position',
    'division',
    'lob_id',
    'job_desc',
    'salary',
    'gross_netto',
    'start_date',
    'end_date',
    'facility',
    'reason_for_leaving',
    'reference_name',
    'company_phone',
    'reference_position',
    'reference_phone',
)]
class ApplicantWorkExprience extends Model
{
    /** @use HasFactory<ApplicantWorkExprienceFactory> */
    use HasFactory;

    public static function isSosroCompany(?string $companyName): bool
    {
        $normalized = strtolower(trim((string) $companyName));

        if ($normalized === '') {
            return false;
        }

        return str_contains($normalized, 'sosro')
            || str_contains($normalized, 'gunung slamat')
            || str_contains($normalized, 'rekso');
    }

    protected static function booted(): void
    {
        static::saving(function (ApplicantWorkExprience $experience): void {
            if (self::isSosroCompany($experience->company_name)) {
                $experience->gross_netto = 'Gross';
            }
        });
    }

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
}
