<?php
session_start();
require 'db/db_connection.php';

// 🔐 Restrict to admin only
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// 🧾 Fetch orders with user + event details
$sql = "
    SELECT 
        t.ticket_id, 
        u.first_name, 
        u.last_name, 
        e.title AS event_title, 
        t.quantity, 
        e.ticket_price,
        t.purchase_date
    FROM tickets t
    JOIN users u ON t.user_id = u.user_id
    JOIN events e ON t.event_id = e.event_id
    ORDER BY t.purchase_date DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Orders - GalleryGateway</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">🧾 All Orders</h2>

  <?php if ($result && $result->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle table-hover">
        <thead class="table-light">
          <tr>
            <th>Ticket ID</th>
            <th>Customer</th>
            <th>Event</th>
            <th>Quantity</th>
            <th>Total (£)</th>
            <th>Purchase Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['ticket_id'] ?></td>
              <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
              <td><?= htmlspecialchars($row['event_title']) ?></td>
              <td><?= $row['quantity'] ?></td>
              <td>£<?= number_format($row['ticket_price'] * $row['quantity'], 2) ?></td>
              <td><?= date("F j, Y, g:i A", strtotime($row['purchase_date'])) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-info">No orders have been placed yet.</div>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
