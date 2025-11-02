<?php

namespace App\Controllers;
use App\Models\UserModel;
use App\Models\StudentsModel;

class Auth extends BaseController
{
    public function login()
    {
        helper(['form']);
        return view('auth/login');
    }

   public function loginSubmit()
{
    helper(['form']);
    $session = session();
    $userModel = new \App\Models\UserModel();

    $username = $this->request->getPost('username');
    $password = md5($this->request->getPost('password'));

    $user = $userModel->where('username', $username)->first();

    if ($user && $user['password'] === $password) {
        // ✅ Clear any old session data safely
        $session->remove(['user_id', 'username', 'role', 'logged_in']);

        // ✅ Set new session data
        $session->set([
            'user_id'   => $user['user_id'],
            'username'  => $user['username'],
            'role'      => $user['role'],
            'logged_in' => true
        ]);

        // ✅ Role-based redirect
        if ($user['role'] === 'admin') {
            return redirect()->to(base_url('dashboard'));
        } elseif ($user['role'] === 'student') {
            return redirect()->to(base_url('student/grades'));
        } else {
            $session->destroy();
            return redirect()->to(base_url('login'))->with('error', 'Unknown user role.');
        }
    }

    // ❌ Wrong credentials
    return redirect()->back()->with('error', 'Invalid username or password.');
}


    public function register()
    {
        helper(['form']);
        return view('auth/register');
    }

    public function registerSubmit()
    {
        $userModel = new UserModel();
        $studentsModel = new StudentsModel();

        $username = $this->request->getPost('username');
        $email    = $this->request->getPost('email');
        $password = md5($this->request->getPost('password'));
        $role     = 'student';

        // ✅ Prevent duplicate usernames or emails
        if ($userModel->where('username', $username)->orWhere('email', $email)->first()) {
            return redirect()->back()->with('error', 'Username or Email already exists.');
        }

        // ✅ Create user first
        $userModel->insert([
            'username' => $username,
            'email'    => $email,
            'password' => $password,
            'role'     => $role
        ]);

        $user_id = $userModel->getInsertID();

        // ✅ Create linked student profile
        $studentsModel->insert([
            'first_name'     => ucfirst($username),
            'last_name'      => '',
            'email'          => $email,
            'phone'          => '',
            'linked_user_id' => $user_id, // self-linked
            'user_id'        => null      // no admin owner
        ]);

        return redirect()->to(base_url('login'))->with('success', 'Account created successfully! Please login.');
    }

    public function logout()
{
    session()->destroy();
    return redirect()->to(base_url('login'))->with('success', 'You have logged out.');
}

}
