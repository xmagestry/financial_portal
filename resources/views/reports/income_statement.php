<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="fw-bold">Income Statement</h2>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <p class="mb-4">📅 Period: <strong><?php echo htmlspecialchars($from); ?></strong> to <strong><?php echo htmlspecialchars($to); ?></strong></p>
    <table class="table table-bordered text-end align-middle">
      <tbody>
        <tr>
          <td><strong>Income</strong></td>
          <td>₱<?php echo number_format($income,2); ?></td>
        </tr>
        <tr>
          <td><strong>Expenses</strong></td>
          <td>₱<?php echo number_format($expense,2); ?></td>
        </tr>
        <tr class="table-<?php echo $net >= 0 ? 'success' : 'danger'; ?>">
          <td><strong>Net</strong></td>
          <td><strong>₱<?php echo number_format($net,2); ?></strong></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<?php 
$pageTitle = "Income Statement"; 
$content = ob_get_clean(); 
include __DIR__.'/../layout.php'; 
?>
