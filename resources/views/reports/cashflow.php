<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold">Cash Flow (Daily)</h2>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <p class="mb-4">📅 Period: <strong><?php echo htmlspecialchars($from); ?></strong> to <strong><?php echo htmlspecialchars($to); ?></strong></p>

    <div class="table-responsive">
      <table class="table table-striped table-hover text-end align-middle">
        <thead class="table-dark">
          <tr>
            <th class="text-start">Date</th>
            <th>Inflow</th>
            <th>Outflow</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td class="text-start"><?php echo htmlspecialchars($r->date); ?></td>
            <td>₱<?php echo number_format($r->inflow,2); ?></td>
            <td>₱<?php echo number_format($r->outflow,2); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php 
$pageTitle = "Cash Flow"; 
$content = ob_get_clean(); 
include __DIR__.'/../layout.php'; 
?>
