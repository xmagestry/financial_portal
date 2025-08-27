<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold">Expenses</h2>
  <a class="btn btn-primary" href="/expenses/create">+ Add Expense</a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped table-hover mb-0">
        <thead class="table-dark">
          <tr>
            <th>Date</th>
            <th>Vendor</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($expenses as $e): ?>
          <tr>
            <td><?php echo htmlspecialchars($e->spend_date); ?></td>
            <td><?php echo htmlspecialchars($e->vendor_id); ?></td>
            <td><?php echo htmlspecialchars($e->category_id); ?></td>
            <td>₱<?php echo number_format($e->amount,2); ?></td>
            <td><?php echo htmlspecialchars($e->description); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php 
$pageTitle = "Expenses"; 
$content = ob_get_clean(); 
include __DIR__.'/../layout.php'; 
?>

