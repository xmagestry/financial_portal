<?php ob_start(); ?>

<div class="container-fluid">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">
      <i class="bi bi-file-text me-2"></i>
      Invoice <?php echo htmlspecialchars($invoice->invoice_no); ?>
    </h3>
    <a href="/ar/invoices" class="btn btn-outline-secondary">
      <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
  </div>

  <!-- Summary Card -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <?php
        $status = htmlspecialchars($invoice->status);
        $badge = 'secondary';
        if (strcasecmp($status, 'Paid') === 0) $badge = 'success';
        elseif (strcasecmp($status, 'Pending') === 0) $badge = 'warning';
        elseif (strcasecmp($status, 'Overdue') === 0) $badge = 'danger';
      ?>
      <div class="row g-3">
        <div class="col-md-3">
          <div class="small text-muted">Status</div>
          <div class="fs-6">
            <span class="badge bg-<?php echo $badge; ?>"><?php echo $status; ?></span>
          </div>
        </div>
        <div class="col-md-3">
          <div class="small text-muted">Total</div>
          <div class="fw-bold">₱<?php echo number_format($invoice->total, 2); ?></div>
        </div>
        <div class="col-md-3">
          <div class="small text-muted">Paid</div>
          <div class="text-success fw-semibold">₱<?php echo number_format($paid, 2); ?></div>
        </div>
        <div class="col-md-3">
          <div class="small text-muted">Balance</div>
          <div class="text-danger fw-semibold">₱<?php echo number_format($balance, 2); ?></div>
        </div>
      </div>
      <hr class="my-3">
      <div class="row g-3">
        <div class="col-md-3">
          <div class="small text-muted">Client</div>
          <div class="fw-semibold"><?php echo htmlspecialchars($invoice->client_id); ?></div>
        </div>
        <div class="col-md-3">
          <div class="small text-muted">Issue Date</div>
          <div><?php echo htmlspecialchars($invoice->issue_date); ?></div>
        </div>
        <div class="col-md-3">
          <div class="small text-muted">Due Date</div>
          <div><?php echo htmlspecialchars($invoice->due_date); ?></div>
        </div>
        <div class="col-md-3">
          <div class="small text-muted">Invoice #</div>
          <div><?php echo htmlspecialchars($invoice->invoice_no); ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Add Payment + Payments Table -->
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card shadow-sm">
        <div class="card-header bg-light fw-semibold">
          <i class="bi bi-cash-coin me-2"></i> Add Payment
        </div>
        <div class="card-body">
          <form method="post" action="/ar/invoices/<?php echo $invoice->id; ?>/payments" class="row g-3">
            <?php echo csrf_field(); ?>

            <div class="col-12">
              <label class="form-label">Date</label>
              <input type="date" name="payment_date" class="form-control" required>
            </div>

            <div class="col-12">
              <label class="form-label">Amount</label>
              <div class="input-group">
                <span class="input-group-text">₱</span>
                <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
              </div>
            </div>

            <div class="col-12 d-grid">
              <button class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add Payment
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-light fw-semibold">
          <i class="bi bi-receipt-cutoff me-2"></i> Payments
        </div>
        <div class="card-body p-0">
          <table class="table table-striped align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width: 50%;">Date</th>
                <th class="text-end" style="width: 50%;">Amount</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($payments as $p): ?>
                <tr>
                  <td><?php echo htmlspecialchars($p->payment_date); ?></td>
                  <td class="text-end">₱<?php echo number_format($p->amount, 2); ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($payments)): ?>
                <tr>
                  <td colspan="2" class="text-center text-muted py-4">No payments yet.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>

<?php
$pageTitle    = "Invoice " . htmlspecialchars($invoice->invoice_no);
$pageSubtitle = "Track status, payments, and balance.";
$breadcrumb   = ["Home" => "/", "Receivables" => "/ar/invoices", "Invoice " . htmlspecialchars($invoice->invoice_no) => ""];
$content      = ob_get_clean();
include __DIR__ . '/../layout.php';
