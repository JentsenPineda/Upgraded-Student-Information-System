<?php

namespace App\Controllers;

use App\Models\GradesModel;
use App\Models\AssessmentsModel;
use App\Models\StudentsModel;

class StudentGrades extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $user_id = session()->get('user_id');
        $role = session()->get('role');

        if ($role !== 'student') {
            return redirect()->to('/dashboard')->with('error', 'Access denied!');
        }

        $gradesModel = new GradesModel();
        $assessmentsModel = new AssessmentsModel();
        $studentsModel = new StudentsModel();

        // Find student using either user_id or linked_user_id
        $student = $studentsModel
            ->groupStart()
            ->where('user_id', $user_id)
            ->orWhere('linked_user_id', $user_id)
            ->groupEnd()
            ->first();

        if (!$student) {
            session()->setFlashdata('message', '⚠️ Student record not found.');
            return redirect()->to('/dashboard');
        }

        $student_id = $student['student_id'];

        // Fetch grades
        $data['grades'] = $gradesModel
            ->select('grades.*, subjects.subject_name')
            ->join('subjects', 'subjects.subject_id = grades.subject_id', 'left')
            ->groupStart()
            ->where('grades.student_id', $student_id)
            ->orWhere('grades.student_id', $student['linked_user_id'])
            ->groupEnd()
            ->orderBy('grades.grade_id', 'DESC')
            ->findAll();

        // ✅ Fetch assessments — make sure we handle both title and assessment_name
        $data['assessments'] = $assessmentsModel
            ->select('assessments.*, subjects.subject_name, 
                      COALESCE(assessments.assessment_name, assessments.title) AS display_name')
            ->join('subjects', 'subjects.subject_id = assessments.subject_id', 'left')
            ->groupStart()
            ->where('assessments.student_id', $student_id)
            ->orWhere('assessments.student_id', $student['linked_user_id'])
            ->groupEnd()
            ->orderBy('assessments.assessment_id', 'DESC')
            ->findAll();

        $data['student'] = $student;

        return view('student/grades', $data);
    }
}
