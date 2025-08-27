<?php ob_start(); ?>
<div class="card shadow-sm">
  <div class="card-body">
    <h2 class="fw-bold mb-3">New Bill</h2>
    <form method="post" action="/ap/bills" class="row g-3">
      <?php echo csrf_field(); ?>
      <div class="col-md-6">
        <label class="form-label">Vendor ID</label>
        <input name="vendor_id" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Bill No</label>
        <input name="bill_no" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Bill Date</label>
        <input type="date" name="bill_date" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Due Date</label>
        <input type="date" name="due_date" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Total</label>
        <input type="number" step="0.01" name="total" class="form-control" required>
      </div>
      <div class="col-12">
        <button class="btn btn-primary">Create</button>
      </div>
    </form>
  </div>
</div>
<?php $pageTitle = "Create Bill"; $content = ob_get_clean(); include __DIR__.'/../layout.php'; ?>
