<?php ob_start(); ?>
<div class="container-fluid py-4">

  <!-- Page Title -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <form method="get" class="d-flex gap-2">
      <input type="date" name="from" class="form-control" value="<?php echo htmlspecialchars($from); ?>">
      <input type="date" name="to" class="form-control" value="<?php echo htmlspecialchars($to); ?>">
      <button class="btn btn-primary">Apply</button>
    </form>
  </div>

  <!-- KPI Cards -->
  <div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
      <div class="card shadow-sm kpi-card">
        <div class="card-body text-center">
          <h6 class="text-muted">Income</h6>
          <h4 class="fw-bold text-success">₱<?php echo number_format($income,2); ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-2">
      <div class="card shadow-sm kpi-card">
        <div class="card-body text-center">
          <h6 class="text-muted">Expenses</h6>
          <h4 class="fw-bold text-danger">₱<?php echo number_format($expenses,2); ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-2">
      <div class="card shadow-sm kpi-card">
        <div class="card-body text-center">
          <h6 class="text-muted">Net</h6>
          <h4 class="fw-bold text-primary">₱<?php echo number_format($income - $expenses,2); ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-3">
      <div class="card shadow-sm kpi-card">
        <div class="card-body text-center">
          <h6 class="text-muted">Receivable</h6>
          <h4 class="fw-bold text-warning">₱<?php echo number_format($ar_outstanding,2); ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-lg-3">
      <div class="card shadow-sm kpi-card">
        <div class="card-body text-center">
          <h6 class="text-muted">Payable</h6>
          <h4 class="fw-bold text-secondary">₱<?php echo number_format($ap_outstanding,2); ?></h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Pending Receivables -->
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white fw-bold">
      <i class="bi bi-receipt me-2"></i> Pending Receivables
    </div>
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead class="table-light">
          <tr>
            <th>Invoice</th>
            <th>Client</th>
            <th>Due</th>
            <th>Status</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($pending_receivables as $r): ?>
          <tr>
            <td><a href="/ar/invoices/<?php echo $r->id; ?>" class="text-decoration-none fw-semibold"><?php echo htmlspecialchars($r->invoice_no); ?></a></td>
            <td><?php echo htmlspecialchars($r->client_id); ?></td>
            <td><?php echo htmlspecialchars($r->due_date); ?></td>
            <td><span class="badge bg-warning text-dark"><?php echo htmlspecialchars($r->status); ?></span></td>
            <td>₱<?php echo number_format($r->total,2); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php 
$pageTitle = "Dashboard";
$pageSubtitle = "Welcome to Dashboard! Access your financial overview at a glance.";
$content = ob_get_clean(); 
include __DIR__.'/layout.php'; 
?>
