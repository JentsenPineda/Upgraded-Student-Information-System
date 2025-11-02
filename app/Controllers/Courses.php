<?php
namespace App\Controllers;
use App\Models\CoursesModel;

class Courses extends BaseController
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

        $model = new CoursesModel();
        $data['courses'] = $model->where('user_id', session()->get('user_id'))->findAll();
        return view('courses', $data);
    }

    public function add()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $model = new CoursesModel();
        $model->insert([
            'course_name' => $this->request->getPost('course_name'),
            'description' => $this->request->getPost('description'),
            'user_id'     => session()->get('user_id')
        ]);

        session()->setFlashdata('message', '✅ Course added successfully!');
        return redirect()->to('/courses');
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $model = new CoursesModel();
        $model->where('course_id', $id)
              ->where('user_id', session()->get('user_id'))
              ->delete();

        session()->setFlashdata('message', '🗑 Course deleted successfully!');
        return redirect()->to('/courses');
    }
}
