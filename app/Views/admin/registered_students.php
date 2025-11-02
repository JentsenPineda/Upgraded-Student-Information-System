<!DOCTYPE html>
<html>
<head>
    <title>Registered Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= site_url('dashboard') ?>">SIS Dashboard</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
         <li class="nav-item"><a class="nav-link" href="<?= site_url('students') ?>">Students</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('courses') ?>">Courses</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('subjects') ?>">Subjects</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('enrollments') ?>">Enrollments</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('assessments') ?>">Assessments</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('grades') ?>">Grades</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= site_url('students/registered') ?>">Registered</a>
</li>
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
    <h3 class="mb-4">📋 Registered Students</h3>

    <?php if(session()->getFlashdata('message')): ?>
        <div class="alert alert-info"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>

    <form method="get" action="<?= site_url('students/registered') ?>" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by name or email..." value="<?= esc($search ?? '') ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">All Registered Students</div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Date Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($registered)): ?>
                        <?php foreach($registered as $r): ?>
                            <tr>
                                <td><?= esc($r['user_id']) ?></td>
                                <td><?= esc($r['username']) ?></td>
                                <td><?= esc($r['email']) ?></td>
                                <td><?= esc($r['created_at'] ?? '-') ?></td>
                                <td>
                                    <a href="<?= site_url('students/addFromRegistered/'.$r['user_id']) ?>" 
                                       class="btn btn-success btn-sm"
                                       onclick="return confirm('Add this user to your student list?')">
                                       ➕ Add to Student List
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No registered users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
