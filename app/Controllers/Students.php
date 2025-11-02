<?php

namespace App\Controllers;
use App\Models\StudentsModel;

class Students extends BaseController
{
    public function index()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $model = new StudentsModel();
        $data['students'] = $model->where('user_id', session()->get('user_id'))->findAll();
        return view('students', $data);
    }

    public function add()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $model = new StudentsModel();

        // ✅ Prevent duplicate students with same email or user_id
        $existing = $model->where('email', $this->request->getPost('email'))->first();
        if ($existing) {
            session()->setFlashdata('error', '⚠️ A student with this email already exists!');
            return redirect()->to('/students');
        }

        $model->insert([
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'email'      => $this->request->getPost('email'),
            'phone'      => $this->request->getPost('phone'),
            'user_id'    => session()->get('user_id')
        ]);

        session()->setFlashdata('message', '✅ Student added successfully!');
        return redirect()->to('/students');
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $model = new StudentsModel();
        $model->where('student_id', $id)
              ->where('user_id', session()->get('user_id'))
              ->delete();

        session()->setFlashdata('message', '🗑 Student deleted successfully!');
        return redirect()->to('/students');
    }

    // ✅ View and Search All Registered Users
    public function registered()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if (session()->get('role') !== 'admin') {
            return redirect()->to('/grades')->with('message', '⛔ Access denied.');
        }

        $db = \Config\Database::connect();
        $builder = $db->table('users');

        $search = $this->request->getGet('search');
        if ($search) {
            $builder->like('username', $search)
                    ->orLike('email', $search);
        }

        $builder->select('user_id, username, email, role, created_at')
                ->where('role', 'student');

        $query = $builder->get();
        $data['registered'] = $query->getResultArray();
        $data['search'] = $search;

        return view('admin/registered_students', $data);
    }

    // ✅ Automatically links student accounts via linked_user_id
  public function addFromRegistered($user_id)
{
    if (session()->get('role') !== 'admin') {
        return redirect()->to('/dashboard')->with('message', '⛔ Access denied.');
    }

    $db = \Config\Database::connect();
    $user = $db->table('users')->where('user_id', $user_id)->get()->getRowArray();

    if (!$user) {
        return redirect()->to('/students/registered')->with('message', '⚠️ User not found.');
    }

    $studentModel = new \App\Models\StudentsModel();

    // 🔍 Check if the student already exists (either linked_user_id or email)
    $existing = $studentModel
        ->groupStart()
            ->where('linked_user_id', $user_id)
            ->orWhere('email', $user['email'])
        ->groupEnd()
        ->first();

    // ✅ If student exists, update their record
    if ($existing) {
        $studentModel->update($existing['student_id'], [
            'first_name'     => $user['username'],
            'email'          => $user['email'],
            'linked_user_id' => $user['user_id'],
            'user_id'        => session()->get('user_id'),
        ]);

        return redirect()->to('/students/registered')->with('message', '♻️ Student record updated automatically!');
    }

    // 🆕 If not found, insert as new
    $studentModel->insert([
        'first_name'     => $user['username'],
        'last_name'      => '',
        'email'          => $user['email'],
        'phone'          => '',
        'user_id'        => session()->get('user_id'),
        'linked_user_id' => $user['user_id'],
    ]);

    return redirect()->to('/students/registered')->with('message', '✅ Added to student list successfully!');
}


}
