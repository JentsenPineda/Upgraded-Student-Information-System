<?php

namespace App\Controllers;
use App\Models\SubjectsModel;
use App\Models\CoursesModel;

class Subjects extends BaseController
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

        $subjectModel = new SubjectsModel();
        $courseModel  = new CoursesModel();
        $user_id = session()->get('user_id');

        $data['subjects'] = $subjectModel
            ->select('subjects.*, courses.course_name')
            ->join('courses', 'courses.course_id = subjects.course_id')
            ->where('subjects.user_id', $user_id)
            ->where('courses.user_id', $user_id)
            ->findAll();

        $data['courses'] = $courseModel->where('user_id', $user_id)->findAll();

        return view('subjects', $data);
    }

    public function add()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $model = new SubjectsModel();
        $model->insert([
            'subject_name' => $this->request->getPost('subject_name'),
            'course_id'    => $this->request->getPost('course_id'),
            'user_id'      => session()->get('user_id')
        ]);

        session()->setFlashdata('message', '✅ Subject added successfully!');
        return redirect()->to('/subjects');
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $model = new SubjectsModel();
        $model->where('subject_id', $id)
              ->where('user_id', session()->get('user_id'))
              ->delete();

        session()->setFlashdata('message', '🗑 Subject deleted successfully!');
        return redirect()->to('/subjects');
    }
}
