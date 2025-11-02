<?php

namespace App\Models;
use CodeIgniter\Model;

class EnrollmentsModel extends Model
{
    protected $table = 'enrollments';
    protected $primaryKey = 'enrollment_id';
    protected $allowedFields = ['student_id', 'subject_id', 'semester', 'school_year', 'user_id'];
}
