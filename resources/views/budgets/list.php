<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold">Budgets</h2>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h5 class="card-title mb-3">Create New Budget</h5>
    <form method="post" action="/budgets" class="row g-3">
      <?php echo csrf_field(); ?>

      <div class="col-md-4">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>

      <div class="col-md-3">
        <label class="form-label">Start</label>
        <input type="date" name="period_start" class="form-control" required>
      </div>

      <div class="col-md-3">
        <label class="form-label">End</label>
        <input type="date" name="period_end" class="form-control" required>
      </div>

      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-success w-100">Create</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped table-hover mb-0">
        <thead class="table-dark">
          <tr>
            <th>Name</th>
            <th>Start</th>
            <th>End</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($budgets as $b): ?>
          <tr>
            <td><?php echo htmlspecialchars($b->name); ?></td>
            <td><?php echo htmlspecialchars($b->period_start); ?></td>
            <td><?php echo htmlspecialchars($b->period_end); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php 
$pageTitle = "Budgets"; 
$content = ob_get_clean(); 
include __DIR__.'/../layout.php'; 
?>
