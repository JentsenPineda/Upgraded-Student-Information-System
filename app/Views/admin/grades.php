<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Manage Grades</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

  <!-- ✅ Navbar -->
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

  <!-- ✅ Main Content -->
  <div class="container mt-4">
    <h2 class="mb-4">🎓 Manage Grades</h2>

    <?php if(session()->getFlashdata('message')): ?>
      <div class="alert alert-info"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('grades/add') ?>" class="mb-4">
      <div class="row g-2">
        <div class="col-md-3">
          <select name="student_id" class="form-select" required>
            <option value="">Select Student</option>
            <?php foreach($students as $student): ?>
              <option value="<?= $student['student_id'] ?>"><?= $student['first_name'].' '.$student['last_name'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3">
          <select name="subject_id" class="form-select" required>
            <option value="">Select Subject</option>
            <?php foreach($subjects as $subject): ?>
              <option value="<?= $subject['subject_id'] ?>"><?= $subject['subject_name'] ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-2">
          <input type="text" name="grade" class="form-control" placeholder="Grade" required>
        </div>

        <div class="col-md-2">
          <input type="text" name="remarks" class="form-control" placeholder="Remarks (e.g. Passed)">
        </div>

        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100">Add Grade</button>
        </div>
      </div>
    </form>

    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        📘 Grade Records
      </div>
      <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0 align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Student</th>
              <th>Subject</th>
              <th>Grade</th>
              <th>Remarks</th>
              <th>Date Added</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($grades)): ?>
              <?php foreach($grades as $g): ?>
                <tr>
                  <td><?= $g['grade_id'] ?></td>
                  <td><?= $g['first_name'].' '.$g['last_name'] ?></td>
                  <td><?= $g['subject_name'] ?></td>
                  <td><?= $g['grade'] ?></td>
                  <td><?= $g['remarks'] ?></td>
                  <td><?= $g['created_at'] ?></td>
                  <td>
                    <a href="<?= base_url('grades/delete/'.$g['grade_id']) ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Delete this grade?')">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center">No grades found</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</body>
</html>
