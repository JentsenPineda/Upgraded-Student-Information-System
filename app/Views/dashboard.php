<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Information System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

  <!-- ✅ Navigation -->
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

  <!-- ✅ Dashboard Content -->
  <div class="container mt-4">
    <h2 class="mb-4">📊 Dashboard Overview</h2>
    <div class="row g-3">
      <!-- Students -->
      <div class="col-md-2">
        <div class="card text-bg-primary shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Students</h5>
            <h3><?= $total_students ?></h3>
          </div>
        </div>
      </div>
      <!-- Courses -->
      <div class="col-md-2">
        <div class="card text-bg-success shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Courses</h5>
            <h3><?= $total_courses ?></h3>
          </div>
        </div>
      </div>
      <!-- Subjects -->
      <div class="col-md-2">
        <div class="card text-bg-warning shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Subjects</h5>
            <h3><?= $total_subjects ?></h3>
          </div>
        </div>
      </div>
      <!-- Enrollments -->
      <div class="col-md-2">
        <div class="card text-bg-danger shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Enrollments</h5>
            <h3><?= $total_enrollments ?></h3>
          </div>
        </div>
      </div>
      <!-- Grades -->
      <div class="col-md-2">
        <div class="card text-bg-secondary shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Grades</h5>
            <h3><?= $total_grades ?? 0 ?></h3>
          </div>
        </div>
      </div>
      <!-- ✅ New Assessments -->
      <div class="col-md-2">
        <div class="card text-bg-info shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title">Assessments</h5>
            <h3><?= $total_assessments ?? 0 ?></h3>
          </div>
        </div>
      </div>
    </div>

    <!-- ✅ Recent Enrollments -->
    <div class="card mt-4 shadow">
      <div class="card-header bg-dark text-white">Recent Enrollments</div>
      <div class="card-body">
        <table class="table table-striped table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>Student</th>
              <th>Subject</th>
              <th>Semester</th>
              <th>School Year</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($recent_enrollments)): ?>
              <?php foreach ($recent_enrollments as $row): ?>
                <tr>
                  <td><?= esc($row['first_name'] . ' ' . $row['last_name']) ?></td>
                  <td><?= esc($row['subject_name']) ?></td>
                  <td><?= esc($row['semester']) ?></td>
                  <td><?= esc($row['school_year']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center">No recent enrollments</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
