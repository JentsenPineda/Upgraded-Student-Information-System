<?php

namespace App\Models;
use CodeIgniter\Model;

class GradesModel extends Model
{
    protected $table = 'grades';
    protected $primaryKey = 'grade_id';
    protected $allowedFields = [
    'student_id', 
    'subject_id', 
    'grade', 
    'remarks', 
    'user_id', 
    'created_at'
    ];
}
