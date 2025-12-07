<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo "Access denied. Not an admin.";
    exit;
}
require 'db/db_connection.php';

// ===== Metrics =====
$orderCount = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0] ?? 0;
$ticketsSold = $conn->query("SELECT SUM(quantity) FROM order_items")->fetch_row()[0] ?? 0;
$userCount = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$eventCount = $conn->query("SELECT COUNT(*) FROM events")->fetch_row()[0];

$revenueQuery = $conn->query("
    SELECT SUM(oi.quantity * e.ticket_price)
    FROM order_items oi
    JOIN events e ON oi.event_id = e.event_id
");
$revenue = $revenueQuery->fetch_row()[0] ?? 0;

// ===== Pagination for Recent Orders =====
$limit = 5;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// ===== Get Orders for Table =====
$orderSql = "
    SELECT o.order_id, u.email, e.title, oi.quantity, o.total_amount, o.order_date, o.status
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN events e ON oi.event_id = e.event_id
    ORDER BY o.order_date DESC
    LIMIT $limit OFFSET $offset
";
$orderResult = $conn->query($orderSql);

// ===== Total Orders for Pagination =====
$totalOrdersResult = $conn->query("SELECT COUNT(*) FROM orders");
$totalOrders = $totalOrdersResult->fetch_row()[0];
$totalPages = ceil($totalOrders / $limit);

// ===== Monthly Revenue Chart Data =====
$chartData = [];
$chartSql = "
    SELECT DATE_FORMAT(o.order_date, '%Y-%m') AS month, SUM(oi.quantity * e.ticket_price) AS revenue
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN events e ON oi.event_id = e.event_id
    GROUP BY month
    ORDER BY month DESC
    LIMIT 6
";
$chartResult = $conn->query($chartSql);
while ($row = $chartResult->fetch_assoc()) {
    $chartData[] = $row;
}
$chartLabels = json_encode(array_column($chartData, 'month'));
$chartRevenue = json_encode(array_map('floatval', array_column($chartData, 'revenue')));
?>

<?php include 'includes/nav.php'; ?>

<!-- 💄 STYLES -->
<style>
  .dashboard-card { transition: transform 0.2s ease-in-out; cursor: pointer; }
  .dashboard-card:hover { transform: scale(1.02); }
  .card-icon {
    font-size: 2rem; width: 50px; height: 50px;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 50%; color: white;
  }
  .icon-users { background-color: #0d6efd; }
  .icon-events { background-color: #20c997; }
  .icon-revenue { background-color: #ffc107; }
  .icon-manage { background-color: #6f42c1; }
  .badge-status { font-size: 0.8rem; }
</style>

<div class="container py-5">
  <h2 class="mb-4">📊 Admin Dashboard</h2>

  <!-- 🔢 Stats -->
  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-5 g-4 mb-5">
    <!-- Cards -->
    <div class="col"><div class="card shadow-sm text-center dashboard-card" onclick="location.href='admin_users.php'"><div class="card-body"><div class="card-icon icon-users mb-3"><i class="bi bi-people-fill"></i></div><h6>Total Users</h6><p class="fs-5 fw-bold mb-0"><?= $userCount ?></p></div></div></div>
    <div class="col"><div class="card shadow-sm text-center dashboard-card" onclick="location.href='events/manage_events.php'"><div class="card-body"><div class="card-icon icon-events mb-3"><i class="bi bi-palette2"></i></div><h6>Total Events</h6><p class="fs-5 fw-bold mb-0"><?= $eventCount ?></p></div></div></div>
    <div class="col"><div class="card shadow-sm text-center dashboard-card" onclick="location.href='admin_orders.php'"><div class="card-body"><div class="card-icon icon-manage mb-3"><i class="bi bi-receipt-cutoff"></i></div><h6>Total Orders</h6><p class="fs-5 fw-bold mb-0"><?= $orderCount ?></p></div></div></div>
    <div class="col"><div class="card shadow-sm text-center dashboard-card"><div class="card-body"><div class="card-icon icon-users mb-3"><i class="bi bi-ticket-perforated-fill"></i></div><h6>Tickets Sold</h6><p class="fs-5 fw-bold mb-0"><?= $ticketsSold ?></p></div></div></div>
    <div class="col"><div class="card shadow-sm text-center dashboard-card"><div class="card-body"><div class="card-icon icon-revenue mb-3"><i class="bi bi-currency-pound"></i></div><h6>Revenue</h6><p class="fs-5 fw-bold mb-0">£<?= number_format($revenue, 2) ?></p></div></div></div>
  </div>

  <!-- 📋 Recent Orders Table -->
  <div class="card mt-5">
    <div class="card-header bg-light"><h5 class="mb-0">🧾 Recent Orders</h5></div>
    <div class="card-body p-0">
      <table class="table table-striped mb-0">
        <thead class="table-light">
          <tr>
            <th>Order ID</th><th>User</th><th>Event</th><th>Qty</th><th>Total (£)</th><th>Status</th><th>Date</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if ($orderResult && $orderResult->num_rows > 0): ?>
          <?php while ($row = $orderResult->fetch_assoc()): ?>
            <tr>
              <td><?= $row['order_id'] ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['title']) ?></td>
              <td><?= $row['quantity'] ?></td>
              <td>£<?= number_format($row['total_amount'], 2) ?></td>
              <td>
                <?php
                  $status = $row['status'];
                  $badgeClass = match($status) {
                      'pending' => 'bg-warning',
                      'paid' => 'bg-success',
                      'refunded' => 'bg-secondary',
                      default => 'bg-light text-dark'
                  };
                ?>
                <span class="badge <?= $badgeClass ?> badge-status"><?= ucfirst($status) ?></span>
              </td>
              <td><?= date('d M Y', strtotime($row['order_date'])) ?></td>
              <td>
                <?php if ($status !== 'refunded'): ?>
                  <form method="POST" action="process_refund.php" onsubmit="return confirm('Confirm refund?');">
                    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Refund</button>
                  </form>
                <?php else: ?>
                  <span class="text-muted">N/A</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="8" class="text-center py-3">No recent orders found.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <!-- 🔢 Pagination -->
    <div class="card-footer text-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a class="btn btn-sm <?= $i === $page ? 'btn-primary' : 'btn-outline-secondary' ?>" href="?page=<?= $i ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  </div>

  <!-- 📊 Monthly Revenue Chart -->
  <div class="card mt-5">
    <div class="card-header bg-light"><h5 class="mb-0">📈 Monthly Revenue</h5></div>
    <div class="card-body">
      <canvas id="revenueChart" height="100"></canvas>
    </div>
  </div>
</div>

<!-- 📦 Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('revenueChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: <?= $chartLabels ?>,
      datasets: [{
        label: 'Revenue (£)',
        data: <?= $chartRevenue ?>,
        backgroundColor: '#0d6efd'
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: { callback: value => '£' + value }
        }
      }
    }
  });
</script>

<?php include 'includes/footer.php'; ?>



