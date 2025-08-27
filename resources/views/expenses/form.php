<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="/expenses" class="btn btn-secondary">← Back</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="post" action="/expenses">
      <?php echo csrf_field(); ?>

      <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="spend_date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Vendor ID</label>
        <input type="text" name="vendor_id" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Category ID</label>
        <input type="text" name="category_id" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Amount</label>
        <input type="number" step="0.01" name="amount" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control">
      </div>

      <button class="btn btn-success">Save</button>
    </form>
  </div>
</div>
<?php 
$pageTitle = "Add Expense";
$content = ob_get_clean(); 
include __DIR__.'/../layout.php'; 
?>