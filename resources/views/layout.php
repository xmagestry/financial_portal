<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Financial Portal</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/layout.css">

</head>
<body style="background-color: #f8f9fa !important;">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: var(--jetlouge-primary);">
    <div class="container-fluid">
      <button class="sidebar-toggle desktop-toggle me-3" id="desktop-toggle" title="Toggle Sidebar">
        <i class="bi bi-list fs-5"></i>
      </button>
       <div class="container-fluid d-flex justify-content-center">
      <a class="navbar-brand fw-bold" href="/">
        <i class="bi bi-person-badge me-2"></i>Financial Agent Portal
      </a>
      </div>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside id="sidebar" class="bg-white border-end p-3 shadow-sm">
    <!-- Profile Section -->
    <div class="profile-section text-center">
      <img src="profile.png"
           alt="Agent Profile" class="profile-img mb-2">
      <h6 class="fw-semibold mb-1">Maria Santos</h6>
      <small class="text-muted">Senior Travel Agent</small>
      <div class="mt-2">
        <small class="badge bg-success">Online</small>
        <small class="text-muted d-block mt-1">Agent ID: AG001</small>
      </div>
    </div>

    <!-- Navigation Menu -->
    <ul class="nav flex-column active">
      <li class="nav-item">
        <a href="/" class="nav-link text-dark">
          <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a href="/ar/invoices" class="nav-link text-dark">
          <i class="bi bi-receipt me-2"></i> Receivables
        </a>
      </li>
      <li class="nav-item">
        <a href="/ap/bills" class="nav-link text-dark">
          <i class="bi bi-credit-card me-2"></i> Payables
        </a>
      </li>
      <li class="nav-item">
        <a href="/expenses" class="nav-link text-dark">
           <i class="bi bi-cash me-2"></i> Expenses
        </a>
      </li>
      <li class="nav-item">
        <a href="/budgets" class="nav-link text-dark">
          <i class="bi bi-piggy-bank me-2"></i> Budgets
        </a>
      </li>
      <li class="nav-item">
        <a href="/reports/income-statement" class="nav-link text-dark">
          <i class="bi bi-graph-up me-2"></i> Income Statement
        </a>
      </li>
      <form method="post" action="/logout" style="float:right">
    <?php echo csrf_field(); ?>
  
    <button class="nav-link text-danger" ><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
  </form>
    </ul>
  </aside>

  <!-- Overlay for mobile -->
  <div id="overlay" class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50" style="z-index:1040; display: none;"></div>

  <!-- Main Content -->
  <main class="flex-grow-1 p-4" id="main-content">


      <!-- Page Header -->
      <div class="page-header-container mb-4">
      <div class="d-flex justify-content-between align-items-center page-header">
        <div class="d-flex align-items-center">
          <div class="dashboard-logo me-3">
            <img src="/img/jetlouge_logo.png" alt="Jetlouge Travels" class="logo-img">
          </div>
          <div>
            <h2 class="fw-bold mb-1"><?php echo $pageTitle ?? 'Page Title'; ?></h2>
              <p class="text-muted mb-0"><?php echo $pageSubtitle ?? ''; ?></p>
          </div>
        </div>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page"><?php echo $pageTitle ?? 'Page Title'; ?></li>
            </ol>
          </nav>
        </div>
      </div>
    </div>


      <!-- Page Content -->
      <?php echo $content ?? ''; ?>
    </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/js/layout.js"></script>

</body>
</html>
