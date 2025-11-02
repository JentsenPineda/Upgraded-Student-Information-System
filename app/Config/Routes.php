<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 🏠 Default route → Login page
$routes->get('/', 'Auth::login');

// 🔐 Authentication
$routes->get('login', 'Auth::login');
$routes->post('login/submit', 'Auth::loginSubmit');
$routes->get('register', 'Auth::register');
$routes->post('register/submit', 'Auth::registerSubmit');
$routes->get('logout', 'Auth::logout');

// 👨‍💼 Admin Dashboard
$routes->get('dashboard', 'Dashboard::index');

// 🎓 Student Grades Page (student-only)
$routes->get('student/grades', 'StudentGrades::index');

// 🧑‍🏫 Student Management
$routes->get('students', 'Students::index');
$routes->post('students/add', 'Students::add');
$routes->get('students/delete/(:num)', 'Students::delete/$1');
$routes->get('students/registered', 'Students::registered');

// 🏫 Course Management
$routes->get('courses', 'Courses::index');
$routes->post('courses/add', 'Courses::add');
$routes->get('courses/delete/(:num)', 'Courses::delete/$1');

// 📚 Subject Management
$routes->get('subjects', 'Subjects::index');
$routes->post('subjects/add', 'Subjects::add');
$routes->get('subjects/delete/(:num)', 'Subjects::delete/$1');

// 🧾 Enrollment Management
$routes->get('enrollments', 'Enrollments::index');
$routes->post('enrollments/add', 'Enrollments::add');
$routes->get('enrollments/delete/(:num)', 'Enrollments::delete/$1');

// 🧮 Grades Management (Admin — manual input)
$routes->get('grades', 'Grades::index');
$routes->post('grades/add', 'Grades::add');
$routes->get('grades/delete/(:num)', 'Grades::delete/$1');

// 🧩 Assessments Management
$routes->get('assessments', 'Assessments::index');
$routes->post('assessments/add', 'Assessments::add');
$routes->get('assessments/delete/(:num)', 'Assessments::delete/$1');

$routes->get('students/addFromRegistered/(:num)', 'Students::addFromRegistered/$1');
