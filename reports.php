<?php
session_start();
require 'db/db_connection.php';

// 🔒 Only allow admin access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// 📊 Stats
$stats = [
    'events' => 0,
    'users' => 0,
    'tickets' => 0,
    'revenue' => 0
];

// 📌 Get totals
$stats['events'] = $conn->query("SELECT COUNT(*) FROM events")->fetch_row()[0];
$stats['users'] = $conn->query("SELECT COUNT(*) FROM users WHERE user_role = 'member'")->fetch_row()[0];
$stats['tickets'] = $conn->query("SELECT SUM(quantity) FROM tickets")->fetch_row()[0] ?? 0;

$revenue = $conn->query("
    SELECT SUM(t.quantity * e.ticket_price)
    FROM tickets t
    JOIN events e ON t.event_id = e.event_id
")->fetch_row()[0];

$stats['revenue'] = $revenue ?? 0;

// 📌 Get revenue breakdown per event
$event_data = $conn->query("
    SELECT e.title, SUM(t.quantity) AS tickets_sold, SUM(t.quantity * e.ticket_price) AS revenue
    FROM tickets t
    JOIN events e ON t.event_id = e.event_id
    GROUP BY t.event_id
    ORDER BY revenue DESC
");

$chart_labels = [];
$chart_data = [];
$top_events = [];

while ($row = $event_data->fetch_assoc()) {
    $chart_labels[] = $row['title'];
    $chart_data[] = $row['revenue'];
    $top_events[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reports - GalleryGateway Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">📈 Admin Reports</h2>

  <!-- Summary Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-3"><div class="card text-center shadow-sm"><div class="card-body"><h5>Total Events</h5><p class="fs-4"><?= $stats['events'] ?></p></div></div></div>
    <div class="col-md-3"><div class="card text-center shadow-sm"><div class="card-body"><h5>Total Users</h5><p class="fs-4"><?= $stats['users'] ?></p></div></div></div>
    <div class="col-md-3"><div class="card text-center shadow-sm"><div class="card-body"><h5>Tickets Sold</h5><p class="fs-4"><?= $stats['tickets'] ?></p></div></div></div>
    <div class="col-md-3"><div class="card text-center shadow-sm"><div class="card-body"><h5>Total Revenue</h5><p class="fs-4">£<?= number_format($stats['revenue'], 2) ?></p></div></div></div>
  </div>

  <!-- Revenue Chart -->
  <div class="card mb-4">
    <div class="card-header bg-primary text-white">💷 Revenue by Event</div>
    <div class="card-body">
      <?php if (!empty($chart_data)): ?>
        <canvas id="revenueChart" height="100"></canvas>
        <script>
          const ctx = document.getElementById('revenueChart').getContext('2d');
          new Chart(ctx, {
              type: 'bar',
              data: {
                  labels: <?= json_encode($chart_labels) ?>,
                  datasets: [{
                      label: 'Revenue (£)',
                      data: <?= json_encode($chart_data) ?>,
                      backgroundColor: 'rgba(54, 162, 235, 0.7)'
                  }]
              },
              options: {
                  responsive: true,
                  plugins: {
                      legend: { display: false },
                      tooltip: { callbacks: { label: ctx => '£' + ctx.raw.toFixed(2) } }
                  },
                  scales: {
                      y: { beginAtZero: true }
                  }
              }
          });
        </script>
      <?php else: ?>
        <p class="text-muted">No ticket sales yet.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Top Events Table -->
  <div class="card">
    <div class="card-header bg-success text-white">🏆 Top-Selling Events</div>
    <div class="card-body p-0">
      <?php if (!empty($top_events)): ?>
        <div class="table-responsive">
          <table class="table table-striped m-0">
            <thead>
              <tr>
                <th>Event</th>
                <th>Tickets Sold</th>
                <th>Total Revenue</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($top_events as $e): ?>
              <tr>
                <td><?= htmlspecialchars($e['title']) ?></td>
                <td><?= $e['tickets_sold'] ?></td>
                <td>£<?= number_format($e['revenue'], 2) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="p-3 text-muted">No events with sales to display.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
