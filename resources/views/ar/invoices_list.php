<?php ob_start(); ?>

<div class="container-fluid">

  <!-- Toolbar -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <a href="/ar/invoices/create" class="btn btn-primary">
      <i class="bi bi-plus-lg me-1"></i> New Invoice
    </a>
  </div>

  <!-- Invoices Table -->
  <div class="card shadow-sm">
    <div class="card-body p-0">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width: 14%">No</th>
            <th style="width: 26%">Client</th>
            <th style="width: 14%">Issued</th>
            <th style="width: 14%">Due</th>
            <th style="width: 14%">Status</th>
            <th class="text-end" style="width: 18%">Total</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($invoices as $i): ?>
          <tr>
            <td>
              <a class="text-decoration-none fw-semibold text-primary"
                 href="/ar/invoices/<?php echo $i->id; ?>">
                <?php echo htmlspecialchars($i->invoice_no); ?>
              </a>
            </td>
            <td><?php echo htmlspecialchars($i->client_id); ?></td>
            <td><?php echo htmlspecialchars($i->issue_date); ?></td>
            <td><?php echo htmlspecialchars($i->due_date); ?></td>
            <td>
              <?php
                $status = htmlspecialchars($i->status);
                $badge = 'secondary';
                if (strcasecmp($status, 'Paid') === 0) $badge = 'success';
                elseif (strcasecmp($status, 'Pending') === 0) $badge = 'warning';
                elseif (strcasecmp($status, 'Overdue') === 0) $badge = 'danger';
              ?>
              <span class="badge bg-<?php echo $badge; ?>">
                <?php echo $status; ?>
              </span>
            </td>
            <td class="text-end">₱<?php echo number_format($i->total, 2); ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php
$pageTitle   = "Accounts Receivables";
$pageSubtitle = "View, filter, and manage all invoices.";
$breadcrumb  = ["Home" => "/", "Receivables" => ""];
$content     = ob_get_clean();
include __DIR__ . '/../layout.php';
