<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Applicant\StoreApplicantRequest;
use App\Http\Requests\Applicant\UpdateApplicantRequest;
use App\Models\Applicant;
use App\Models\ApplicantExpectation;
use App\Models\ApplicantInterest;
use App\Models\ApplicantWorkExprience;
use App\Models\Division;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applicant = auth()->user()->applicant;

        if (! $applicant) {
            return redirect()->route('biodata.create');
        }

        if ($incompleteRoute = $applicant->incompleteStepRoute()) {
            return redirect($incompleteRoute);
        }

        $applicant->load([
            'workExperiences',
            'educations',
            'families',
            'trainings',
            'documents',
            'applications.stage',
        ]);

        return view('auth.applicant.biodata.index', compact('applicant'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $divisions = Division::all();
        $religions = DB::table('treligion')->select('RELIGION_ID', 'RELIGION_NAME_ID', 'RELIGION_NAME_EN')->get();
        $familyConnections = DB::table('thrm_family_connection')
            ->select('RELATIONSHIP_ID', 'FAMILY_RELATIONSHIP_ID', 'FAMILY_RELATIONSHIP_EN')
            ->orderBy('RELATIONSHIP_ID')
            ->get();
        $applicant = auth()->user()->applicant ?? null;

        return view('auth.applicant.biodata.create.biodata', compact('divisions', 'religions', 'familyConnections', 'applicant'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreApplicantRequest $request)
    {
        $created = DB::transaction(function () use ($request): bool {
            $user = User::whereKey(auth()->id())->lockForUpdate()->firstOrFail();

            if ($user->applicant()->exists()) {
                return false;
            }

            $validated = $request->validated();
            $validated['user_id'] = $user->id;
            $validated['email'] = $user->email;

            $applicant = Applicant::create($validated + [
                'photo_url' => $request->file('photo') ? $request->file('photo')->store('applicants', 'public') : null,
            ]);

            ApplicantInterest::updateOrCreate(
                ['applicant_id' => $applicant->id],
                ['interests' => $request->validated('division_preferences')],
            );
            ApplicantExpectation::create([
                'applicant_id' => $applicant->id,
                'salary_expectation' => $request['salary_expectation'],
                'facility_expectation' => $request['facility_expectation'] ?? null,
                'ready_to_relocate' => $request['ready_to_relocate'],
                'ready_to_travel' => $request['ready_to_travel'],
                'job_source' => $request['job_source'],
                'reference_by' => $request['reference_by'] ?? null,
            ]);
            if ($request->validated('has_worked_in_sosro')) {
                ApplicantWorkExprience::create([
                    'applicant_id' => $applicant->id,
                    'company_name' => $request['previous_sosro_company'],
                    'position' => $request['previous_sosro_position'],
                    'gross_netto' => 'Gross',
                ]);
            }

            return true;
        });

        if (! $created) {
            return redirect()->route('biodata.index')->with('warning', 'Biodata Anda sudah terdaftar. Silakan perbarui melalui halaman edit biodata.');
        }

        return redirect()->route('biodata.family.create')->with('success', 'Berhasil menambahkan biodata pelamar.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Applicant $applicant)
    {
        return redirect()->route('biodata.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Applicant $applicant)
    {
        $ownApplicant = auth()->user()->applicant;
        abort_unless($ownApplicant && $applicant->is($ownApplicant), 403);

        $divisions = Division::all();
        $religions = DB::table('treligion')->select('RELIGION_ID', 'RELIGION_NAME_ID', 'RELIGION_NAME_EN')->get();
        $familyConnections = DB::table('thrm_family_connection')
            ->select('RELATIONSHIP_ID', 'FAMILY_RELATIONSHIP_ID', 'FAMILY_RELATIONSHIP_EN')
            ->orderBy('RELATIONSHIP_ID')
            ->get();

        return view('auth.applicant.biodata.edit', compact('applicant', 'divisions', 'religions', 'familyConnections'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateApplicantRequest $request, Applicant $applicant)
    {
        $oldPhotoPath = $applicant->photo_url;
        $newPhotoUploaded = false;

        DB::transaction(function () use ($request, $applicant, &$newPhotoUploaded) {
            $validated = $request->validated();
            $validated['email'] = $applicant->user?->email ?? auth()->user()->email;

            if ($request->hasFile('photo')) {
                $validated['photo_url'] = $request->file('photo')->store('applicants', 'public');
                $newPhotoUploaded = true;
            }

            if (($validated['marital_status'] ?? null) === 'single') {
                $validated['marital_date'] = null;
            }

            $applicant->update($validated);

            if (($validated['marital_status'] ?? null) === 'single') {
                $applicant->families()
                    ->where(function ($query): void {
                        $query->where('family_type', 'nuclear')
                            ->orWhereIn('relationship', ['spouse', 'child', 'father_in_law', 'mother_in_law']);
                    })
                    ->delete();
            }

            if ($request->has('division_preferences')) {
                ApplicantInterest::updateOrCreate(
                    ['applicant_id' => $applicant->id],
                    ['interests' => $request->validated('division_preferences')]
                );
            }

            ApplicantExpectation::updateOrCreate(
                ['applicant_id' => $applicant->id],
                [
                    'salary_expectation' => $request->validated('salary_expectation'),
                    'facility_expectation' => $request->validated('facility_expectation'),
                    'ready_to_relocate' => $request->validated('ready_to_relocate'),
                    'ready_to_travel' => $request->validated('ready_to_travel'),
                    'job_source' => $request->validated('job_source'),
                    'reference_by' => $request->validated('reference_by'),
                ]
            );
        });

        if ($newPhotoUploaded && filled($oldPhotoPath) && $oldPhotoPath !== $applicant->fresh()?->photo_url && Storage::disk('public')->exists($oldPhotoPath)) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        $redirectStep = $request->input('redirect_step', 'family');
        $targetRoute = match ($redirectStep) {
            'education' => route('biodata.education.create'),
            'workExperience' => route('biodata.workExperience.create'),
            'index' => route('biodata.index'),
            default => route('biodata.family.create'),
        };

        return redirect($targetRoute)->with('success', 'Data personal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Applicant $applicant)
    {
        //
    }
}
