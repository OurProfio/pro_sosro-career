<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThrmListGradeSeeder extends Seeder
{
    /**
     * Daftar master grade (1–13) beserta kode grade HRIS.
     *
     * @var array<int, string>
     */
    public const GRADES = [
        1 => 'NSTF',
        2 => 'NSTF',
        3 => 'SVP',
        4 => 'SVP',
        5 => 'ASTMEN',
        6 => 'ASTMEN',
        7 => 'MGM',
        8 => 'MGM',
        9 => 'GM',
        10 => 'VDIR',
        11 => 'CH',
        12 => 'MD',
        13 => 'CEO',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $rows = [];

        foreach (self::GRADES as $gradeId => $gradeCode) {
            $rows[] = [
                'GRADE_ID' => $gradeId,
                'GRADE_CODE' => $gradeCode,
                'GRADE_LABEL' => "{$gradeId} ({$gradeCode})",
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('thrm_list_grade')->upsert(
            $rows,
            ['GRADE_ID'],
            ['GRADE_CODE', 'GRADE_LABEL', 'updated_at'],
        );
    }
}
