<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <a class="btn btn-primary" href="/ap/bills/create">+ New Bill</a>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover table-striped align-middle">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Vendor</th>
            <th>Bill Date</th>
            <th>Due</th>
            <th>Status</th>
            <th class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bills as $b): ?>
          <tr>
            <td><a href="/ap/bills/<?php echo $b->id; ?>" class="text-decoration-none"><?php echo htmlspecialchars($b->bill_no); ?></a></td>
            <td><?php echo htmlspecialchars($b->vendor_id); ?></td>
            <td><?php echo htmlspecialchars($b->bill_date); ?></td>
            <td><?php echo htmlspecialchars($b->due_date); ?></td>
            <td>
              <span class="badge 
                <?php echo $b->status === 'Paid' ? 'bg-success' : ($b->status === 'Unpaid' ? 'bg-danger' : 'bg-warning text-dark'); ?>">
                <?php echo htmlspecialchars($b->status); ?>
              </span>
            </td>
            <td class="text-end">₱<?php echo number_format($b->total,2); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php $pageTitle = "Accounts Payable - Bills"; $content = ob_get_clean(); include __DIR__.'/../layout.php'; ?>
