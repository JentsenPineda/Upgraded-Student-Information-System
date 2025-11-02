<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Student Information System') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= base_url('/') ?>">SIS Dashboard</a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" href="<?= base_url('students') ?>">Students</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= base_url('courses') ?>">Courses</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= base_url('subjects') ?>">Subjects</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= base_url('enrollments') ?>">Enrollments</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= base_url('grades') ?>">Grades</a></li>
    </ul>
  </div>
</nav>

<div class="container mt-4">
