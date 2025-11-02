<?php

namespace App\Controllers;
use App\Models\GradeModel;

class StudentDashboard extends BaseController
{
    public function grades()
    {
        // session helper already loaded in BaseController in default CI installs; otherwise:
        $session = session();

        // require login
        if (! $session->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Please login first.');
        }

        // Allow students only (or admins to view own)
        $role = $session->get('role') ?? 'student';
        $user_id = (int) $session->get('user_id');

        if ($role !== 'student' && $role !== 'admin') {
            // block other roles
            return redirect()->to('/login')->with('error', 'Access denied.');
        }

        $gradeModel = new GradeModel();
        $data['grades'] = $gradeModel->getGradesForUser($user_id);

        // pass username for header
        $data['username'] = $session->get('username');

        echo view('student/grades', $data);
    }
}
