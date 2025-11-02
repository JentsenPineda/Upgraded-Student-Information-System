<?php

namespace App\Models;
use CodeIgniter\Model;

class StudentsModel extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'student_id';
    protected $allowedFields = [   'first_name', 'last_name', 'email', 'phone',
    'user_id', 'linked_user_id', 'date_created'];
}
