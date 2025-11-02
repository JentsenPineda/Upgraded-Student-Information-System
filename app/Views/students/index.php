<div class="container mt-5">
  <h2 class="mb-4">👨‍🎓 Student List</h2>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
      </tr>
    </thead>
    <tbody>
      <?php if(!empty($students)): ?>
        <?php foreach($students as $s): ?>
          <tr>
            <td><?= $s['student_id'] ?></td>
            <td><?= $s['first_name'] ?> <?= $s['last_name'] ?></td>
            <td><?= $s['email'] ?></td>
            <td><?= $s['phone'] ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="4" class="text-center">No students found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
