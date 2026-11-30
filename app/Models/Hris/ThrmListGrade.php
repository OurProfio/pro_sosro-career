<?php

namespace App\Models\Hris;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('GRADE_ID', 'GRADE_CODE', 'GRADE_LABEL')]
class ThrmListGrade extends Model
{
    protected $table = 'thrm_list_grade';

    protected $primaryKey = 'GRADE_ID';

    public $incrementing = false;

    protected $keyType = 'int';
}
