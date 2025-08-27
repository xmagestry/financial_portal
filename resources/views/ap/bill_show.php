<?php ob_start(); ?>
<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h2 class="fw-bold">Bill <?php echo htmlspecialchars($bill->bill_no); ?></h2>
    <p>Status: 
      <span class="badge 
        <?php echo $bill->status === 'Paid' ? 'bg-success' : ($bill->status === 'Unpaid' ? 'bg-danger' : 'bg-warning text-dark'); ?>">
        <?php echo htmlspecialchars($bill->status); ?>
      </span>
    </p>
    <p><strong>Total:</strong> ₱<?php echo number_format($bill->total,2); ?> |
       <strong>Paid:</strong> ₱<?php echo number_format($paid,2); ?> |
       <strong>Balance:</strong> ₱<?php echo number_format($balance,2); ?>
    </p>
  </div>
</div>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h3 class="h5 fw-bold">Add Payment</h3>
    <form method="post" action="/ap/bills/<?php echo $bill->id; ?>/payments" class="row g-3">
      <?php echo csrf_field(); ?>
      <div class="col-md-4">
        <label class="form-label">Date</label>
        <input type="date" class="form-control" name="payment_date" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Amount</label>
        <input type="number" step="0.01" class="form-control" name="amount" required>
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <button class="btn btn-success w-100">Add Payment</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <h3 class="h5 fw-bold">Payments</h3>
    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead class="table-light">
          <tr><th>Date</th><th class="text-end">Amount</th></tr>
        </thead>
        <tbody>
          <?php foreach ($payments as $p): ?>
          <tr>
            <td><?php echo htmlspecialchars($p->payment_date); ?></td>
            <td class="text-end">₱<?php echo number_format($p->amount,2); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $pageTitle = "Payment"; $content = ob_get_clean(); include __DIR__.'/../layout.php'; ?>
