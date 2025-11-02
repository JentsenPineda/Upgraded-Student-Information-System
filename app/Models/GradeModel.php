<?php

namespace App\Models;
use CodeIgniter\Model;

class GradeModel extends Model
{
    protected $table = 'grades';
    protected $primaryKey = 'grade_id';
    protected $allowedFields = ['student_id','subject_id','grade','user_id'];

    /**
     * Get grades for a given user id.
     * We cover two cases:
     *  - grades.user_id = user_id (grades created by that user)
     *  - OR the student record belongs to that user (students.user_id = user_id)
     */
    public function getGradesForUser(int $user_id)
    {
        $builder = $this->db->table('grades g');
        $builder->select('g.grade_id, g.grade, g.created_at, s.student_id, s.first_name, s.last_name, sub.subject_name');
        $builder->join('students s', 's.student_id = g.student_id', 'left');
        $builder->join('subjects sub', 'sub.subject_id = g.subject_id', 'left');

        // match by either grades.user_id (owner) OR the students.user_id (student belongs to account)
        $builder->groupStart()
                ->where('g.user_id', $user_id)
                ->orWhere('s.user_id', $user_id)
                ->groupEnd();

        $builder->orderBy('sub.subject_name', 'ASC');
        return $builder->get()->getResultArray();
    }
}
