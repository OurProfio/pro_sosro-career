<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\ApplicantFamily;
use App\Models\ApplicantWorkExprience;
use App\Models\Application;
use App\Models\Hris\ThrmAppCourse;
use App\Models\Hris\ThrmAppEducation;
use App\Models\Hris\ThrmAppFamily;
use App\Models\Hris\ThrmAppHistory;
use App\Models\Hris\ThrmAppJobExp;
use App\Models\Hris\ThrmAppPersonalData;
use Database\Seeders\ThrmListFacultySeeder;
use Database\Seeders\ThrmListMajorSeeder;
use Database\Seeders\ThrmListSchoolSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HrisTransferService
{
    /**
     * Transfer accepted applicant and application data to HRIS (THRM) staging tables.
     */
    public function transferAcceptedApplicant(Application $application, array $extraData = []): ThrmAppPersonalData
    {
        $applicant = $application->applicant ?? Applicant::findOrFail($application->applicant_id);

        $applicant->loadMissing([
            'user',
            'families',
            'educations',
            'workExperiences',
            'trainings',
            'expectation',
        ]);

        $applicantId = $this->generateApplicantId();

        // 1. Personal Data (THRMAPPPERSONALDATA)
        $personalData = $this->syncPersonalData($applicant, $applicantId, $extraData);

        // 2. Family Data (THRMAppFamily)
        $this->syncFamilyData($applicant, $applicantId);

        // 3. Education Data (THRMAppEducation)
        $this->syncEducationData($applicant, $applicantId);

        // 4. Job Experience Data (THRMAppJobExp)
        $this->syncJobExpData($applicant, $applicantId);

        // 5. Training / Course Data (THRMAPPCOURSE)
        $this->syncCourseData($applicant, $applicantId);

        // 6. Application History / FPTK (THRMAPPHISTORY)
        $this->syncApplicationHistory($application, $applicant, $applicantId, $extraData);

        Log::info("Applicant ID {$applicant->id} successfully transferred to HRIS tables with APPLICANT_ID: {$applicantId}");

        return $personalData;
    }

    /**
     * Generate a unique and formatted APPLICANT_ID for HRIS.
     * Format: APL + 2-digit year + 2-digit month + 7-digit yearly running number (resets every year).
     */
    protected function generateApplicantId(): string
    {
        $now = now();
        $year = $now->format('y');
        $month = $now->format('m');
        $yearPrefix = "APL{$year}";

        $latestApplicantId = ThrmAppPersonalData::query()
            ->where('APPLICANT_ID', 'like', "{$yearPrefix}%")
            ->whereRaw('LENGTH(APPLICANT_ID) = 14')
            ->orderByRaw('SUBSTR(APPLICANT_ID, 8, 7) DESC')
            ->lockForUpdate()
            ->value('APPLICANT_ID');

        $lastSequence = 0;
        if (is_string($latestApplicantId)) {
            $suffix = substr($latestApplicantId, -7);
            if (ctype_digit($suffix)) {
                $lastSequence = (int) $suffix;
            }
        }

        $nextSequence = $lastSequence + 1;
        $runningNumber = str_pad((string) $nextSequence, 7, '0', STR_PAD_LEFT);

        return "APL{$year}{$month}{$runningNumber}";
    }

    /**
     * Sync THRMAPPPERSONALDATA.
     */
    protected function syncPersonalData(Applicant $applicant, string $applicantId, array $extraData): ThrmAppPersonalData
    {
        $name = $this->splitName($applicant->name ?? '');

        $genderVal = $this->mapGender($applicant->gender);

        $requestCode = ! empty($extraData['request_code'])
            ? strtoupper(trim((string) $extraData['request_code']))
            : null;

        $gradeId = isset($extraData['grade_id']) && $extraData['grade_id'] !== ''
            ? (int) $extraData['grade_id']
            : null;
        $gradeCode = $gradeId !== null
            ? DB::table('thrm_list_grade')->where('GRADE_ID', $gradeId)->value('GRADE_CODE')
            : null;

        $biodataCompletedAt = $applicant->updated_at ?? $applicant->created_at ?? now();
        $authUser = auth()->user();
        $adminName = mb_substr((string) ($authUser?->admin?->name ?? $authUser?->email ?? 'Admin'), 0, 50);
        $confirmedAt = now();

        return ThrmAppPersonalData::updateOrCreate(
            ['APPLICANT_ID' => $applicantId],
            [
                'FIRST_NAME' => $this->toUpper($name['first']) ?? '',
                'MIDDLE_NAME' => $this->toUpper($name['middle']),
                'LAST_NAME' => $this->toUpper($name['last']),
                'GENDER' => $genderVal,
                'RELIGION_ID' => $applicant->religion,
                'BIRTH_PLACE' => $this->toUpper($applicant->place_of_birth),
                'DATE_OF_BIRTH' => $applicant->date_of_birth ? date('Y-m-d H:i:s', strtotime($applicant->date_of_birth)) : null,
                'MARITAL_STATUS' => $this->mapMaritalStatus($applicant->marital_status, $applicant->gender),
                'ADDRESS1' => $this->toUpper($applicant->address_ktp),
                'COUNTRY1' => 'ID',
                'ZIPCODE1' => $applicant->postal_code_ktp !== null ? (string) $applicant->postal_code_ktp : null,
                'ADDRESS2' => $this->toUpper($applicant->address_domisili),
                'COUNTRY2' => 'ID',
                'ZIPCODE2' => $applicant->postal_code_domisili !== null ? (string) $applicant->postal_code_domisili : null,
                'NATIONALITY_ID' => 'ID',
                'NRIC' => $applicant->nik !== null ? (string) $applicant->nik : null,
                'NPWP' => $applicant->nik !== null ? (string) $applicant->nik : null,
                'PHONE' => $applicant->phone_number !== null ? (string) $applicant->phone_number : null,
                'MOBILE_PHONE' => $applicant->phone_number !== null ? (string) $applicant->phone_number : null,
                'EMAIL' => $applicant->user?->email ?? $applicant->email,
                'HEIGHT' => $applicant->height !== null ? (string) $applicant->height : null,
                'WEIGHT' => $applicant->weight !== null ? (string) $applicant->weight : null,
                'BLOOD_TYPE' => $this->toUpper($applicant->blood_type),
                'REQUEST_CODE' => $requestCode,
                'COMPANY_ID' => 73,
                'EMERGENCY_CONTACT_NAME' => $this->toUpper($applicant->emergency_contact_name),
                'EMERGENCY_CONTACT_RELATIONSHIP' => filled($applicant->emergency_contact_relationship)
                    ? (string) $applicant->emergency_contact_relationship
                    : null,
                'EMERGENCY_CONTACT_PHONE' => filled($applicant->emergency_contact_phone)
                    ? (string) $applicant->emergency_contact_phone
                    : null,
                'EMERGENCY_CONTACT_ADDRESS' => $this->toUpper($applicant->emergency_contact_address),
                'EMERGENCY_CONTACT_STATE' => $this->toUpper($applicant->emergency_contact_state),
                'EMERGENCY_CONTACT_CITY' => $this->toUpper($applicant->emergency_contact_city),
                'EMERGENCY_CONTACT_COUNTRY' => filled($applicant->emergency_contact_address) ? 'ID' : null,
                'EXPECTED_SALARY' => $applicant->expectation?->salary_expectation !== null
                    ? (float) $applicant->expectation->salary_expectation
                    : null,
                'CURRENCY_ID' => 'IDR',
                'APPLIED_GRADE' => $gradeCode,
                'EXPECTED_GRADE' => $gradeCode,
                'APPLIED_JOBTITLE' => $gradeId !== null ? (string) $gradeId : null,
                'EXPECTED_JOBTITLE' => $gradeId !== null ? (string) $gradeId : null,
                'BANK_CODE' => filled($applicant->bank_account) ? ($applicant->bank_code ?: Applicant::BANK_CODE) : null,
                'BANK_ACCOUNT' => filled($applicant->bank_account) ? (string) $applicant->bank_account : null,
                'ACCOUNT_NAME' => $this->toUpper($applicant->account_name ?: $applicant->name),
                'STATUSAPP' => 'A',
                'MEDIUM_ID' => 63,
                'MEDIUM_CODE' => 'IWT',
                'APPLIED_DATE' => now(),
                'IS_INTERNAL' => 'N',
                'IS_ACTIVE' => '1',
                'CREATEDDATE' => $biodataCompletedAt,
                'UPDATEDDATE' => $biodataCompletedAt,
                'CREATEDBY' => 'SYSTEM',
                'UPDATEDBY' => 'SYSTEM',
                'USER_INPUT' => $adminName,
                'CONFIRMBY' => $adminName,
                'CONFIRMDATE' => $confirmedAt,
            ]
        );
    }

    /**
     * Sync THRMAppFamily.
     */
    protected function syncFamilyData(Applicant $applicant, string $applicantId): void
    {
        ThrmAppFamily::where('APPLICANT_ID', $applicantId)->delete();

        foreach ($applicant->families as $family) {
            $resolvedGenderCode = $this->resolveFamilyGenderCode($family, $applicant);
            $familyGender = (string) $this->mapGender($resolvedGenderCode);

            $relationshipId = $family->relationship_id
                ?? ApplicantFamily::resolveRelationshipId($family->relationship, $resolvedGenderCode);

            $edutypeId = $family->edutype_id
                ?? ApplicantFamily::resolveEdutypeId($family->education);

            if (filled($family->marital_status)) {
                $familyMaritalStatus = (string) $this->mapMaritalStatus($family->marital_status, $resolvedGenderCode);
            } else {
                $familyMaritalStatus = in_array(
                    strtolower((string) $family->relationship),
                    ['father', 'mother', 'spouse', 'father_in_law', 'mother_in_law'],
                    true
                ) ? '1' : '0';
            }

            ThrmAppFamily::create([
                'APPLICANT_ID' => $applicantId,
                'APPFAMILY_NAME' => $this->toUpper($family->name),
                'APPFAMILY_RELATIONSHIP_ID' => $relationshipId,
                'APPFAMILY_BIRTHPLACE' => $this->toUpper($family->place_of_birth),
                'APPFAMILY_DOB' => $family->date_of_birth ? date('Y-m-d H:i:s', strtotime($family->date_of_birth)) : null,
                'APPFAMILY_DEPENDENTSTS' => 0,
                'APPFAMILY_OCCUPATION' => $this->toUpper($family->work),
                'APPFAMILY_GENDER' => $familyGender,
                'APPFAMILY_PHONE' => filled($family->phone_number) ? (string) $family->phone_number : null,
                'APPFAMILY_LASTEDUCATION' => $edutypeId !== null ? (string) $edutypeId : $family->education,
                'ALIVE_STATUS' => $family->status === 'deceased' ? 0 : 1,
                'APPFAMILY_ADDRESS' => $this->toUpper($family->address),
                'APPFAMILY_RELATIONSHIP2' => '',
                'APPFAMILY_MARITAL_STATUS' => $familyMaritalStatus,
            ]);
        }
    }

    /**
     * Sync THRMAppEducation.
     */
    protected function syncEducationData(Applicant $applicant, string $applicantId): void
    {
        ThrmAppEducation::where('APPLICANT_ID', $applicantId)->delete();

        foreach ($applicant->educations->values() as $index => $education) {
            $isHighSchool = (bool) preg_match('/\b(SMA|SMK|STM)\b/i', (string) ($education->degree_level ?? ''));
            $gpaValue = $education->gpa !== null ? (float) $education->gpa : null;
            $gpaScale = $gpaValue !== null
                ? ($isHighSchool || $gpaValue > 4.0 ? '100' : '4')
                : null;

            $eduName = (int) $education->school_id === ThrmListSchoolSeeder::OTHER_EDU_ID
                ? 'Other'
                : $this->toUpper($education->institution_name);

            $facultyName = $isHighSchool
                ? null
                : ((int) $education->faculty_id === ThrmListFacultySeeder::OTHER_FACULTY_ID
                    ? 'Others'
                    : $this->toUpper($education->faculty));

            $majorName = (int) $education->major_id === ThrmListMajorSeeder::OTHER_MAJOR_ID
                ? 'Other'
                : $this->toUpper($education->major);

            ThrmAppEducation::create([
                'APPLICANT_ID' => $applicantId,
                'EDUTYPE_ID' => $education->edutype_id !== null ? (int) $education->edutype_id : null,
                'EDU_NAME' => $eduName,
                'MAJOR' => $majorName,
                'FACULTY' => $facultyName,
                'START_YEAR' => $education->entry_year ? (int) $education->entry_year : null,
                'END_YEAR' => $education->graduation_year ? (int) $education->graduation_year : null,
                'COUNTRY' => 'ID',
                'STATE' => $this->toUpper($education->state),
                'GPA' => $gpaValue,
                'GPASCALE' => $gpaScale,
                'IS_DEFAULT' => $index === 0 ? 1 : 0,
            ]);
        }
    }

    /**
     * Sync THRMAppJobExp.
     */
    protected function syncJobExpData(Applicant $applicant, string $applicantId): void
    {
        ThrmAppJobExp::where('APPLICANT_ID', $applicantId)->delete();

        $lobNames = DB::table('t_line_of_business')->pluck('LOB_NAME', 'LOB_ID');

        foreach ($applicant->workExperiences as $work) {
            $startYear = $work->start_date ? (int) date('Y', strtotime($work->start_date)) : null;
            $startMonth = $work->start_date ? (int) date('n', strtotime($work->start_date)) : null;
            $endYear = $work->end_date ? (int) date('Y', strtotime($work->end_date)) : null;
            $endMonth = $work->end_date ? (int) date('n', strtotime($work->end_date)) : null;

            $salaryValue = $work->salary ? (float) $work->salary : null;
            $typeSalary = ($salaryValue !== null && $salaryValue > 0) ? '6' : '0';
            $lobId = $work->lob_id ? (int) $work->lob_id : null;
            $lobName = $lobId !== null ? ($lobNames[$lobId] ?? null) : null;

            ThrmAppJobExp::create([
                'APPLICANT_ID' => $applicantId,
                'JOB_POSITION' => $this->toUpper($work->position),
                'COMPANY_NAME' => $this->toUpper($work->company_name),
                'COMPANY_ADDR' => $this->toUpper($work->company_address),
                'LAST_SALARY' => $salaryValue ?? 0.0,
                'CURRENCY_ID' => 'IDR',
                'START_MONTH' => $startMonth,
                'END_MONTH' => $endMonth,
                'START_YEAR' => $startYear,
                'END_YEAR' => $endYear,
                'TYPE_SALARY' => $typeSalary,
                'GROSS_NETTO' => ApplicantWorkExprience::isSosroCompany($work->company_name)
                    ? 'Gross'
                    : ($work->gross_netto ?: 'Gross'),
                'START_CURRENCY_ID' => 'IDR',
                'START_SALARY' => $salaryValue ?? 0.0,
                'START_TYPE_SALARY' => $typeSalary,
                'FACILITIES' => $this->toUpper($work->facility),
                'JOB_DESC' => $this->toUpper($work->job_desc),
                'LOB_ID' => $lobId,
                'LOB' => $lobName,
            ]);
        }
    }

    /**
     * Sync THRMAPPCOURSE.
     */
    protected function syncCourseData(Applicant $applicant, string $applicantId): void
    {
        ThrmAppCourse::where('APPLICANT_ID', $applicantId)->delete();

        foreach ($applicant->trainings as $training) {
            $year = $training->finished ? (int) date('Y', strtotime($training->finished)) : null;
            $month = $training->finished ? (int) date('n', strtotime($training->finished)) : null;

            ThrmAppCourse::create([
                'APPLICANT_ID' => $applicantId,
                'COURSE_NAME' => $training->training_name,
                'COURSE_INSTITUTION' => $training->organizer,
                'PERIOD_TO' => $year,
                'MONTHPERIOD_TO' => $month,
            ]);
        }
    }

    /**
     * Sync THRMAPPHISTORY.
     */
    protected function syncApplicationHistory(Application $application, Applicant $applicant, string $applicantId, array $extraData): void
    {
        $application->loadMissing('job');

        $now = now();

        $requestCode = ! empty($extraData['request_code'])
            ? strtoupper(trim((string) $extraData['request_code']))
            : (string) ($application->job?->id ?? '');

        $positionId = isset($extraData['position_id']) && $extraData['position_id'] !== ''
            ? (int) $extraData['position_id']
            : null;
        $positionName = $positionId !== null
            ? DB::table('thrm_position')->where('POSITION_ID', $positionId)->value('POSITION_NAME_EN')
            : null;
        $jobTitle = $positionName ?: (string) ($application->job?->title ?? '');

        $gradeId = isset($extraData['grade_id']) && $extraData['grade_id'] !== ''
            ? (int) $extraData['grade_id']
            : null;
        $gradeCode = $gradeId !== null
            ? DB::table('thrm_list_grade')->where('GRADE_ID', $gradeId)->value('GRADE_CODE')
            : null;

        $historyJobTitle = $gradeCode ?: $jobTitle;
        $currentSalary = (float) ($applicant->workExperiences->first()?->salary ?? 0);
        $expectedSalary = (float) ($applicant->expectation?->salary_expectation ?? 0);

        ThrmAppHistory::create([
            'APPLICANT_ID' => $applicantId,
            'MEDIUM_ID' => 63,
            'APPLIED_DATE' => $application->created_at ?? $now,
            'EXPECTED_SALARY' => $expectedSalary,
            'CURRENCY_ID' => 'IDR',
            'PAYMENTTYPECODE' => 'MONTHLY',
            'APPSTS' => 3,
            'REMARK' => 'Accepted on '.$now->toDateTimeString().' - Address: '.($extraData['work_address'] ?? '-'),
            'REQUEST_CODE' => $requestCode,
            'APPLIED_POSITION' => $positionId,
            'APPLIED_GRADE' => null,
            'EXPECTED_POSITION' => $positionId !== null ? (float) $positionId : null,
            'MEDIUM_CODE' => 'IWT',
            'APPLIED_JOBTITLE' => $historyJobTitle,
            'EXPECTED_JOBTITLE' => $historyJobTitle,
            'COMPANY_ID' => 73,
            'CURRENT_SALARY' => $currentSalary,
            'COMPLETETEST' => 1,
            'CREATEDBY' => 'SYSTEM',
            'CREATEDDATE' => $now,
            'UPDATEDBY' => 'SYSTEM',
            'UPDATEDDATE' => $now,
        ]);
    }

    /**
     * Map gender to HRIS integer code (1 = Laki-laki, 0 = Perempuan, never null).
     */
    protected function mapGender(?string $gender): int
    {
        return match (strtolower(trim((string) $gender))) {
            'l', '1', 'm', 'male' => 1,
            default => 0,
        };
    }

    /**
     * Resolve web gender code ('l' or 'p') for a family member, inferring from relationship when empty.
     */
    protected function resolveFamilyGenderCode(ApplicantFamily $family, Applicant $applicant): string
    {
        $raw = strtolower(trim((string) $family->gender));
        if (in_array($raw, ['l', 'p'], true)) {
            return $raw;
        }

        return match (strtolower((string) $family->relationship)) {
            'father', 'father_in_law' => 'l',
            'mother', 'mother_in_law' => 'p',
            'spouse' => strtolower((string) $applicant->gender) === 'l' ? 'p' : 'l',
            default => 'p',
        };
    }

    /**
     * Map marital status to HRIS THRMMaritalStatus integer code (never null).
     * 0 = Single (Lajang), 1 = Married (Menikah), 2 = Widow (Duda), 3 = Widower (Janda), 4 = Divorce (Bercerai).
     */
    protected function mapMaritalStatus(?string $status, ?string $gender = null): int
    {
        $normalized = strtolower(trim((string) $status));

        return match ($normalized) {
            '0', 'single', 'lajang' => 0,
            '1', 'married', 'menikah' => 1,
            '2', 'widow', 'duda' => 2,
            '3', 'widower', 'janda' => 3,
            '4', 'divorced', 'divorce', 'bercerai' => 4,
            'widowed' => strtolower((string) $gender) === 'p' ? 3 : 2,
            default => 0,
        };
    }

    /**
     * Normalize free-text values to trimmed uppercase for HRIS, returning null when blank.
     */
    protected function toUpper(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed !== '' ? mb_strtoupper($trimmed, 'UTF-8') : null;
    }

    /**
     * Split full name into FIRST_NAME, MIDDLE_NAME, and LAST_NAME according to standard conventions.
     *
     * @return array{first: string, middle: ?string, last: ?string}
     */
    public function splitName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $count = count($parts);

        if ($count === 0) {
            return [
                'first' => '',
                'middle' => null,
                'last' => null,
            ];
        }

        if ($count === 1) {
            return [
                'first' => $parts[0],
                'middle' => null,
                'last' => null,
            ];
        }

        if ($count === 2) {
            return [
                'first' => $parts[0],
                'middle' => null,
                'last' => $parts[1],
            ];
        }

        $first = array_shift($parts);
        $last = array_pop($parts);
        $middle = implode(' ', $parts);

        return [
            'first' => $first,
            'middle' => $middle ?: null,
            'last' => $last,
        ];
    }
}
