<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>

<!-- Bootstrap CSS + Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<!-- Dark Mode Styles -->
<style>
  body.dark-mode {
    background-color: #121212;
    color: #f1f1f1;
  }
  .dark-mode .navbar,
  .dark-mode .dropdown-menu,
  .dark-mode .card,
  .dark-mode .form-control,
  .dark-mode .modal-content,
  .dark-mode .table {
    background-color: #1f1f1f !important;
    color: #f1f1f1 !important;
  }
  .dark-mode .btn-outline-primary {
    color: #f1f1f1 !important;
    border-color: #f1f1f1 !important;
  }
  .dark-mode footer {
    background-color: #1e1e1e;
    color: #ccc;
  }
</style>

<!-- Dark Mode Toggle Script -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('theme');
    const body = document.body;
    const themeIcon = document.getElementById('themeIcon');

    if (savedTheme === 'dark') {
      body.classList.add('dark-mode');
      if (themeIcon) themeIcon.className = 'bi bi-sun-fill';
    }

    document.getElementById('themeToggle')?.addEventListener('click', () => {
      const isDark = body.classList.toggle('dark-mode');
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
      if (themeIcon) themeIcon.className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    });
  });
</script>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
  <div class="container-fluid px-4">

    <!-- Brand -->
    <a class="navbar-brand d-flex align-items-center gap-2 me-4" href="/museum-ticketing/index.php">
      <img src="/museum-ticketing/assets/images/company-icon.png" alt="Logo" width="32" height="32">
      <span class="fw-bold">GalleryGateway</span>
    </a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/museum-ticketing/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/museum-ticketing/events.php">Events</a></li>

        <?php if (!empty($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="<?= $_SESSION['user_role'] === 'admin' ? '/museum-ticketing/admin_dashboard.php' : '/museum-ticketing/dashboard.php' ?>">Dashboard</a>
          </li>

          <?php if ($_SESSION['user_role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="events/manage_events.php">🛠 Manage Events</a></li>
            <li class="nav-item"><a class="nav-link" href="reports.php">📊 View Reports</a></li>
          <?php endif; ?>

          <li class="nav-item"><a class="nav-link text-danger" href="/museum-ticketing/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/museum-ticketing/register.php">Register</a></li>
          <li class="nav-item"><a class="nav-link" href="/museum-ticketing/login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>

    <!-- Search + Theme + Cart -->
    <div class="d-flex align-items-center gap-3">
      <!-- Search -->
      <form class="d-flex" action="/museum-ticketing/search.php" method="GET">
        <div class="input-group">
          <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
          <input class="form-control border-start-0" type="search" name="q" placeholder="Search...">
        </div>
      </form>

      <!-- Theme Toggle -->
      <button id="themeToggle" class="btn btn-outline-secondary btn-sm" title="Toggle Theme">
        <i id="themeIcon" class="bi bi-moon-fill"></i>
      </button>

      <!-- Cart -->
      <div class="nav-item dropdown">
        <?php
        $cart_count = 0;
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
          $cart_count += $item['quantity'];
          $total += $item['quantity'] * $item['price'];
        }
        ?>
        <a class="nav-link position-relative dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
          <i class="bi bi-cart3 fs-5"></i>
          <?php if ($cart_count > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              <?= $cart_count ?>
            </span>
          <?php endif; ?>
        </a>

        <!-- Cart Dropdown -->
        <ul class="dropdown-menu dropdown-menu-end p-3 shadow" style="min-width:300px; max-height:400px; overflow-y:auto;">
          <?php if (!empty($_SESSION['cart'])): ?>
            <?php foreach ($_SESSION['cart'] as $index => $item): ?>
              <?php
              $image = $item['image_url'] ?? '/museum-ticketing/assets/images/placeholder.png';
              $name = htmlspecialchars($item['name']);
              $qty = (int)$item['quantity'];
              $price = (float)$item['price'];
              $subtotal = $qty * $price;
              ?>
              <li class="mb-2 border-bottom pb-2">
                <div class="d-flex align-items-center">
                  <img src="<?= $image ?>" width="50" height="50" class="rounded me-2" style="object-fit:cover;">
                  <div class="flex-grow-1">
                    <strong><?= $name ?></strong><br>
                    <small>Qty: <?= $qty ?> | £<?= number_format($subtotal, 2) ?></small>
                  </div>
                  <form method="POST" action="/museum-ticketing/remove_from_cart.php" class="ms-2">
                    <input type="hidden" name="index" value="<?= $index ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove">
                      <i class="bi bi-x"></i>
                    </button>
                  </form>
                </div>
              </li>
            <?php endforeach; ?>
            <li class="fw-bold text-end mt-2">Total: £<?= number_format($total, 2) ?></li>
            <li class="text-center mt-2">
              <a href="/museum-ticketing/cart.php" class="btn btn-primary btn-sm w-100">🛒 View Cart</a>
            </li>
          <?php else: ?>
            <li class="text-center text-muted">Your cart is empty.</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

  </div>
</nav>
