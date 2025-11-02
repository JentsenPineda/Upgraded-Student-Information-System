<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Grades & Assessments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">🎓 Student Portal</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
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

  <div class="container mt-5">
    <h2 class="text-center mb-4">📘 My Grades & Assessments</h2>

    <!-- Grades -->
    <div class="card mb-4 shadow">
      <div class="card-header bg-primary text-white">My Grades</div>
      <div class="card-body">
        <?php if (!empty($grades)): ?>
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>Subject</th>
                <th>Grade</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($grades as $g): ?>
                <tr>
                  <td><?= esc($g['subject_name']) ?></td>
                  <td><?= esc($g['grade']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <p class="text-center">No grades available yet.</p>
        <?php endif; ?>
      </div>
    </div>

<!-- Assessments -->
<div class="card shadow">
  <div class="card-header bg-success text-white">My Assessments</div>
  <div class="card-body">
    <?php if (!empty($assessments)): ?>
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-success">
          <tr>
            <th>Subject</th>
            <th>Assessment</th>
            <th>Score</th>
            <th>Remarks</th>
            <th>Date Given</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($assessments as $a): ?>
            <?php
              // Calculate percentage safely
              $percentage = (!empty($a['total']) && $a['total'] > 0)
                ? ($a['score'] / $a['total']) * 100
                : 0;

              // Determine remark & style
              $remarkText = $percentage >= 60 ? 'Passed' : 'Failed';
              $remarkClass = $percentage >= 60 ? 'text-success fw-bold' : 'text-danger fw-bold';
            ?>
            <tr>
              <td><?= esc($a['subject_name']) ?></td>
              <td><?= esc($a['display_name']) ?></td>
              <td>
                <?= esc($a['score']) ?>
                <?php if (!empty($a['total']) && $a['total'] > 0): ?>
                  (<?= number_format($percentage, 1) ?>%)
                <?php endif; ?>
              </td>
              <td class="<?= $remarkClass ?>"><?= $remarkText ?></td>
              <td><?= !empty($a['date_given']) ? date('M d, Y', strtotime($a['date_given'])) : '—' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-center">No assessments available yet.</p>
    <?php endif; ?>
  </div>
</div>



  </div>
</body>
</html>
