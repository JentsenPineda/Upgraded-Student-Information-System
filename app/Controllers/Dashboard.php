<?php

namespace App\Controllers;

use App\Models\StudentsModel;
use App\Models\CoursesModel;
use App\Models\SubjectsModel;
use App\Models\EnrollmentsModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // ✅ Require login
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $role = session()->get('role');
        $user_id = session()->get('user_id');

        // 👨‍🎓 If student logs in, redirect to grades instead of looping to dashboard
        if ($role === 'student') {
            return redirect()->to('/grades');
        }

        // 👨‍💼 Admin Dashboard only
        if ($role !== 'admin') {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Access denied.');
        }

        $studentModel    = new StudentsModel();
        $courseModel     = new CoursesModel();
        $subjectModel    = new SubjectsModel();
        $enrollmentModel = new EnrollmentsModel();

        // Fetch counts
        $data['total_students']   = $studentModel->where('user_id', $user_id)->countAllResults();
        $data['total_courses']    = $courseModel->where('user_id', $user_id)->countAllResults();
        $data['total_subjects']   = $subjectModel->where('user_id', $user_id)->countAllResults();
        $data['total_enrollments'] = $enrollmentModel->where('user_id', $user_id)->countAllResults();

        // Fetch recent enrollments
        $data['recent_enrollments'] = $enrollmentModel
            ->select('students.first_name, students.last_name, subjects.subject_name, enrollments.semester, enrollments.school_year')
            ->join('students', 'students.student_id = enrollments.student_id')
            ->join('subjects', 'subjects.subject_id = enrollments.subject_id')
            ->where('enrollments.user_id', $user_id)
            ->orderBy('enrollment_id', 'DESC')
            ->limit(5)
            ->findAll();

        return view('dashboard', $data);
    }
}
