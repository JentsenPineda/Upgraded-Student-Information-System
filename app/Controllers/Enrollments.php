<?php

namespace App\Controllers;
use App\Models\EnrollmentsModel;
use App\Models\StudentsModel;
use App\Models\SubjectsModel;

class Enrollments extends BaseController
{
    public function index()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        // ✅ Restrict to admin only
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $user_id = session()->get('user_id');
        $enrollModel  = new EnrollmentsModel();
        $studentModel = new StudentsModel();
        $subjectModel = new SubjectsModel();

        $data['enrollments'] = $enrollModel
            ->select('enrollments.*, students.first_name, students.last_name, subjects.subject_name')
            ->join('students', 'students.student_id = enrollments.student_id')
            ->join('subjects', 'subjects.subject_id = enrollments.subject_id')
            ->where('enrollments.user_id', $user_id)
            ->orderBy('enrollments.enrollment_id', 'DESC')
            ->findAll();

        $data['students'] = $studentModel->where('user_id', $user_id)->findAll();
        $data['subjects'] = $subjectModel->where('user_id', $user_id)->findAll();

        return view('enrollments', $data);
    }

    public function add()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $model = new EnrollmentsModel();
        $model->insert([
            'student_id'  => $this->request->getPost('student_id'),
            'subject_id'  => $this->request->getPost('subject_id'),
            'semester'    => $this->request->getPost('semester'),
            'school_year' => $this->request->getPost('school_year'),
            'user_id'     => session()->get('user_id')
        ]);

        session()->setFlashdata('message', '✅ Enrollment added successfully!');
        return redirect()->to('/enrollments');
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $model = new EnrollmentsModel();
        $model->where('enrollment_id', $id)
              ->where('user_id', session()->get('user_id'))
              ->delete();

        session()->setFlashdata('message', '🗑 Enrollment deleted successfully!');
        return redirect()->to('/enrollments');
    }
}
