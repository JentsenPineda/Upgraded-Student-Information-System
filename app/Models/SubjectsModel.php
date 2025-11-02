<?php

namespace App\Models;
use CodeIgniter\Model;

class SubjectsModel extends Model
{
    protected $table = 'subjects';
    protected $primaryKey = 'subject_id';
    protected $allowedFields = ['subject_name', 'course_id', 'user_id'];
}
