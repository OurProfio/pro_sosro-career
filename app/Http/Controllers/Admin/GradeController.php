<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGradeRequest;
use App\Http\Requests\Admin\UpdateGradeRequest;
use App\Models\Hris\ThrmListGrade;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GradeController extends Controller
{
    /**
     * Display a listing of grades.
     */
    public function index(): View
    {
        $grades = ThrmListGrade::query()
            ->orderBy('GRADE_ID')
            ->get();

        return view('auth.admin.grade.index', compact('grades'));
    }

    /**
     * Store a newly created grade.
     */
    public function store(StoreGradeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $gradeId = (int) $validated['GRADE_ID'];
        $gradeCode = $validated['GRADE_CODE'];

        ThrmListGrade::create([
            'GRADE_ID' => $gradeId,
            'GRADE_CODE' => $gradeCode,
            'GRADE_LABEL' => "{$gradeId} ({$gradeCode})",
        ]);

        return redirect()->route('grade.index')->with('success', "Grade {$gradeId} ({$gradeCode}) berhasil ditambahkan.");
    }

    /**
     * Update the specified grade.
     */
    public function update(UpdateGradeRequest $request, ThrmListGrade $grade): RedirectResponse
    {
        $gradeCode = $request->validated('GRADE_CODE');

        $grade->update([
            'GRADE_CODE' => $gradeCode,
            'GRADE_LABEL' => "{$grade->GRADE_ID} ({$gradeCode})",
        ]);

        return redirect()->route('grade.index')->with('success', "Grade {$grade->GRADE_ID} ({$gradeCode}) berhasil diperbarui.");
    }

    /**
     * Remove the specified grade.
     */
    public function destroy(ThrmListGrade $grade): RedirectResponse
    {
        $label = $grade->GRADE_LABEL;
        $grade->delete();

        return redirect()->route('grade.index')->with('success', "Grade {$label} berhasil dihapus.");
    }
}
