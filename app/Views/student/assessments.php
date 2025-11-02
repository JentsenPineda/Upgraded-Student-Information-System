<?= $this->extend('layouts/student_template') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">📋 My Assessments</h2>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="alert alert-info"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>

    <?php if (!empty($assessments) && count($assessments) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-success">
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Title</th>
                        <th>Score</th>
                        <th>Total</th>
                        <th>Date Given</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assessments as $index => $a): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($a['subject_name'] ?? 'N/A') ?></td>
                            <td><?= esc($a['title'] ?? 'Untitled') ?></td>
                            <td><?= esc($a['score'] ?? 0) ?></td>
                            <td><?= esc($a['total'] ?? 0) ?></td>
                            <td><?= esc($a['date_given'] ?? '-') ?></td>
                            <td><?= esc($a['description'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center mt-4">
            <p class="text-muted">No assessments available yet.</p>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
