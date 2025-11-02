<?php

namespace App\Controllers;

use App\Models\AssessmentsModel;
use App\Models\StudentsModel;
use App\Models\SubjectsModel;

class Assessments extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $assessmentsModel = new AssessmentsModel();
        $studentsModel    = new StudentsModel();
        $subjectsModel    = new SubjectsModel();

        // Fetch all assessments with student and subject info
        $data['assessments'] = $assessmentsModel
            ->select('assessments.*, students.first_name, students.last_name, subjects.subject_name')
            ->join('students', 'students.student_id = assessments.student_id', 'left')
            ->join('subjects', 'subjects.subject_id = assessments.subject_id', 'left')
            ->orderBy('assessments.assessment_id', 'DESC')
            ->findAll();

        $data['students'] = $studentsModel->findAll();
        $data['subjects'] = $subjectsModel->findAll();

        return view('admin/assessments', $data);
    }

  public function add()
{
    $assessmentsModel = new \App\Models\AssessmentsModel();
    $studentsModel = new \App\Models\StudentsModel();

    $student_id  = $this->request->getPost('student_id');
    $subject_id  = $this->request->getPost('subject_id');
    $title       = $this->request->getPost('title');
    $description = $this->request->getPost('description');
    $score       = $this->request->getPost('score');
    $total       = $this->request->getPost('total');
    $date_given  = $this->request->getPost('date_given');
    $remarks     = $this->request->getPost('remarks');

    // ✅ Automatically find correct student even if linked_user_id is used
    $student = $studentsModel
        ->groupStart()
        ->where('student_id', $student_id)
        ->orWhere('linked_user_id', $student_id)
        ->groupEnd()
        ->first();

    if (!$student) {
        return redirect()->back()->with('error', '⚠️ Student not found or not linked.');
    }

    $assessmentsModel->insert([
        'student_id'      => $student['student_id'],
        'subject_id'      => $subject_id,
        'title'           => $title,
        'description'     => $description,
        'assessment_name' => $title,
        'score'           => $score,
        'total'           => $total,
        'date_given'      => $date_given,
        'remarks'         => $remarks,
        'user_id'         => session()->get('user_id'),
        'created_at'      => date('Y-m-d H:i:s'),
    ]);

    return redirect()->back()->with('message', '✅ Assessment added successfully!');
}




    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $assessmentsModel = new AssessmentsModel();
        $assessmentsModel->delete($id);

        return redirect()->to('/assessments')->with('success', '🗑️ Assessment deleted successfully.');
    }
}
