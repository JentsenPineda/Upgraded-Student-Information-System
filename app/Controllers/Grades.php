<?php

namespace App\Controllers;

use App\Models\GradesModel;
use App\Models\StudentsModel;
use App\Models\SubjectsModel;

class Grades extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $gradesModel   = new GradesModel();
        $studentsModel = new StudentsModel();
        $subjectsModel = new SubjectsModel();

        $data['grades'] = $gradesModel
            ->select('grades.*, students.first_name, students.last_name, subjects.subject_name')
            ->join('students', 'students.student_id = grades.student_id', 'left')
            ->join('subjects', 'subjects.subject_id = grades.subject_id', 'left')
            ->orderBy('grades.grade_id', 'DESC')
            ->findAll();

        $data['students'] = $studentsModel->findAll();
        $data['subjects'] = $subjectsModel->findAll();

        return view('admin/grades', $data);
    }
public function add()
{
    $gradesModel = new \App\Models\GradesModel();
    $studentsModel = new \App\Models\StudentsModel();

    $student_id = $this->request->getPost('student_id');
    $subject_id = $this->request->getPost('subject_id');
    $grade      = $this->request->getPost('grade');
    $remarks    = $this->request->getPost('remarks');

    // ✅ Detect correct student from either student_id or linked_user_id
    $student = $studentsModel
        ->groupStart()
        ->where('student_id', $student_id)
        ->orWhere('linked_user_id', $student_id)
        ->groupEnd()
        ->first();

    if (!$student) {
        return redirect()->back()->with('error', '⚠️ Student not found or not linked.');
    }

    $gradesModel->insert([
        'student_id' => $student['student_id'],
        'subject_id' => $subject_id,
        'grade'      => $grade,
        'remarks'    => $remarks,
        'user_id'    => session()->get('user_id'),
        'created_at' => date('Y-m-d H:i:s'),
    ]);

    return redirect()->back()->with('message', '✅ Grade added successfully!');
}


    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $gradesModel = new GradesModel();
        $gradesModel->delete($id);

        return redirect()->to('/grades')->with('success', '🗑️ Grade deleted successfully.');
    }
}
