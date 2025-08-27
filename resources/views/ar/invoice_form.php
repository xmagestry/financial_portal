<?php ob_start(); ?>

<div class="container-fluid">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0"><i class="bi bi-file-earmark-plus me-2"></i> New Invoice</h3>
    <a href="/ar/invoices" class="btn btn-outline-secondary">
      <i class="bi bi-x-lg me-1"></i> Cancel
    </a>
  </div>

  <form method="post" action="/ar/invoices" class="card shadow-sm">
    <?php echo csrf_field(); ?>
    <div class="card-body">

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Client ID</label>
          <input name="client_id" class="form-control" placeholder="e.g., CLT-0001" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Invoice No</label>
          <input name="invoice_no" class="form-control" placeholder="e.g., INV-2025-001" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Issue Date</label>
          <input type="date" name="issue_date" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Due Date</label>
          <input type="date" name="due_date" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Total</label>
          <div class="input-group">
            <span class="input-group-text">₱</span>
            <input type="number" step="0.01" name="total" class="form-control" placeholder="0.00" required>
          </div>
        </div>
      </div>

    </div>
    <div class="card-footer bg-light d-flex justify-content-end gap-2">
      <a href="/ar/invoices" class="btn btn-outline-secondary">Discard</a>
      <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Create Invoice</button>
    </div>
  </form>

</div>

<?php
$pageTitle    = "Create Invoice";
$pageSubtitle = "Fill in the invoice details and save.";
$breadcrumb   = ["Home" => "/", "Receivables" => "/ar/invoices", "Create" => ""];
$content      = ob_get_clean();
include __DIR__ . '/../layout.php';
