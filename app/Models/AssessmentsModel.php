<?php

namespace App\Models;

use CodeIgniter\Model;

class AssessmentsModel extends Model
{
    protected $table = 'assessments';
    protected $primaryKey = 'assessment_id';
    protected $allowedFields = [
        'student_id',
        'subject_id',
        'title',
        'description',
        'score',
        'total',
        'date_given',
        'remarks',
        'user_id',
        'created_at'
    ];
}
