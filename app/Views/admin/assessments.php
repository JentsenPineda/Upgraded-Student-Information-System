<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Assessments | Student Information System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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

  <!-- ✅ Page Content -->
  <div class="container mt-4">
    <h2 class="mb-4">📋 Manage Assessments</h2>

    <?php if(session()->getFlashdata('message')): ?>
      <div class="alert alert-info"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>

    <!-- Add Form -->
    <div class="card shadow mb-4">
      <div class="card-header bg-primary text-white">➕ Add Assessment</div>
      <div class="card-body">
        <form method="post" action="<?= base_url('assessments/add') ?>">
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Student</label>
              <select name="student_id" class="form-select" required>
                <option value="">Select Student</option>
                <?php foreach($students as $student): ?>
                  <option value="<?= $student['student_id'] ?>"><?= $student['first_name'].' '.$student['last_name'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label">Subject</label>
              <select name="subject_id" class="form-select" required>
                <option value="">Select Subject</option>
                <?php foreach($subjects as $subject): ?>
                  <option value="<?= $subject['subject_id'] ?>"><?= $subject['subject_name'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label">Title</label>
              <input type="text" name="title" class="form-control" placeholder="Assessment Title" required>
            </div>

            <div class="col-md-3">
              <label class="form-label">Score / Total</label>
              <div class="input-group">
                <input type="number" step="0.01" name="score" class="form-control" placeholder="Score">
                <span class="input-group-text">/</span>
                <input type="number" step="0.01" name="total" class="form-control" placeholder="Total">
              </div>
            </div>

            <div class="col-md-3">
              <label class="form-label">Date Given</label>
              <input type="date" name="date_given" class="form-control">
            </div>

            <div class="col-md-12">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="2" placeholder="Details..."></textarea>
            </div>

            <div class="col-12 text-end">
              <button type="submit" class="btn btn-success">Save Assessment</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Assessments Table -->
    <div class="card shadow">
      <div class="card-header bg-dark text-white">📄 Assessment List</div>
      <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Student</th>
              <th>Subject</th>
              <th>Title</th>
              <th>Score</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($assessments)): ?>
              <?php foreach($assessments as $a): ?>
                <tr>
                  <td><?= $a['assessment_id'] ?? $a['id'] ?></td>
                  <td><?= $a['first_name'].' '.$a['last_name'] ?></td>
                  <td><?= $a['subject_name'] ?></td>
                  <td><?= $a['title'] ?></td>
                  <td><?= $a['score'].' / '.$a['total'] ?></td>
                  <td><?= $a['date_given'] ?></td>
                  <td>
                    <a href="<?= base_url('assessments/delete/'.$a['assessment_id']) ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this assessment?')">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center">No assessments found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
