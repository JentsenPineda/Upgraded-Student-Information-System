<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Enrollments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <!-- ✅ Shared Navbar (same as your dashboard) -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="<?= site_url('dashboard') ?>">SIS Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= site_url('students') ?>">Students</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('courses') ?>">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('subjects') ?>">Subjects</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('enrollments') ?>">Enrollments</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('assessments') ?>">Assessments</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('grades') ?>">Grades</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('students/registered') ?>">Registered</a>
        </ul>

        <ul class="navbar-nav ms-3">
          <li class="nav-item">
            <span class="navbar-text text-white me-3">
              👤 <?= session()->get('username') ?>
            </span>
          </li>
          <li class="nav-item">
            <a class="btn btn-outline-light btn-sm" href="<?= site_url('logout') ?>">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <h2 class="mb-4">📝 Manage Enrollments</h2>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('message')): ?>
      <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('message') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <!-- Add Enrollment Form -->
    <form method="post" action="<?= site_url('enrollments/add') ?>" class="row g-3 mb-4">
      <div class="col-md-3">
        <select name="student_id" class="form-select" required>
          <option value="">-- Select Student --</option>
          <?php foreach ($students as $s): ?>
            <option value="<?= $s['student_id'] ?>"><?= esc($s['first_name'] . ' ' . $s['last_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <select name="subject_id" class="form-select" required>
          <option value="">-- Select Subject --</option>
          <?php foreach ($subjects as $sub): ?>
            <option value="<?= $sub['subject_id'] ?>"><?= esc($sub['subject_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <input type="text" name="semester" class="form-control" placeholder="Semester (e.g. 1st)" required>
      </div>
      <div class="col-md-2">
        <input type="text" name="school_year" class="form-control" placeholder="e.g. 2024-2025" required>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-success w-100">Enroll</button>
      </div>
    </form>

    <!-- Enrollments Table -->
    <div class="card">
      <div class="card-header bg-dark text-white">Enrollment List</div>
      <div class="card-body">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Student</th>
              <th>Subject</th>
              <th>Semester</th>
              <th>School Year</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($enrollments)): ?>
              <?php foreach ($enrollments as $row): ?>
                <tr>
                  <td><?= $row['enrollment_id'] ?></td>
                  <td><?= esc($row['first_name'] . ' ' . $row['last_name']) ?></td>
                  <td><?= esc($row['subject_name']) ?></td>
                  <td><?= esc($row['semester']) ?></td>
                  <td><?= esc($row['school_year']) ?></td>
                  <td>
                    <a href="<?= site_url('enrollments/delete/' . $row['enrollment_id']) ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this enrollment?')">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-center">No enrollments found</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
