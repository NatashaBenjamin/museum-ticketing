<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require 'db/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['user_name'] ?? 'User';
$role = $_SESSION['user_role'] ?? 'member';

// Get user ticket purchases
$stmt = $conn->prepare("
    SELECT t.*, e.title, e.event_date, e.event_time, e.location, e.ticket_price, e.image_url
    FROM tickets t
    JOIN events e ON t.event_id = e.event_id
    WHERE t.user_id = ?
    ORDER BY t.purchase_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$purchases_result = $stmt->get_result();

$recent = [];
$upcoming = [];

while ($row = $purchases_result->fetch_assoc()) {
    $purchase = [
        'event_title' => $row['title'],
        'date' => $row['event_date'],
        'time' => $row['event_time'],
        'location' => $row['location'],
        'price' => $row['ticket_price'],
        'quantity' => $row['quantity'],
        'subtotal' => $row['ticket_price'] * $row['quantity'],
        'purchase_date' => $row['purchase_date'],
        'image' => $row['image_url']
    ];

    $recent[] = $purchase;

    if (strtotime($row['event_date']) > time()) {
        $upcoming[] = $purchase;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - GalleryGateway</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .welcome-card {
      background: linear-gradient(120deg, #f8f9fa, #eaf1ff);
      border-radius: 12px;
      padding: 2rem;
    }

    .dashboard-section {
      margin-top: 2rem;
    }

    .card-title i {
      color: #0d6efd;
    }

    .carousel img {
      height: 280px;
      object-fit: cover;
    }

    .empty-state {
      text-align: center;
      color: #888;
      font-style: italic;
    }
  </style>
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <div class="welcome-card text-center shadow-sm">
    <h2 class="mb-1">👋 Welcome back, <?= htmlspecialchars($username) ?>!</h2>
    <p class="text-muted">Here's a quick summary of your account activity.</p>
  </div>

  <div class="row dashboard-section g-4">
    <div class="col-md-6">
      <div class="card p-3 shadow-sm border-start border-primary border-4">
        <h5 class="card-title"><i class="bi bi-person-circle me-2"></i>Your Profile</h5>
        <p><strong>Name:</strong> <?= htmlspecialchars($username) ?></p>
        <p><strong>Role:</strong> <?= htmlspecialchars($role) ?></p>
        <a href="profile.php" class="btn btn-outline-primary btn-sm">Edit Profile</a>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card p-3 shadow-sm border-start border-success border-4">
        <h5 class="card-title"><i class="bi bi-receipt me-2"></i>Recent Purchases</h5>
        <?php if (!empty($recent)): ?>
          <ul class="list-group small">
            <?php foreach (array_slice($recent, 0, 3) as $order): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= htmlspecialchars($order['event_title']) ?>
                <span class="fw-semibold">£<?= number_format($order['subtotal'], 2) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <div class="empty-state">No recent purchases.</div>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-md-12">
      <div class="card p-3 shadow-sm border-start border-info border-4">
        <h5 class="card-title"><i class="bi bi-calendar-event me-2"></i>Upcoming Events</h5>
        <?php if (!empty($upcoming)): ?>
          <table class="table table-hover table-bordered small">
            <thead class="table-light">
              <tr>
                <th>Event</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Qty</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($upcoming as $event): ?>
                <tr>
                  <td><?= htmlspecialchars($event['event_title']) ?></td>
                  <td><?= $event['date'] ?></td>
                  <td><?= $event['time'] ?></td>
                  <td><?= htmlspecialchars($event['location']) ?></td>
                  <td><?= $event['quantity'] ?></td>
                  <td>£<?= number_format($event['subtotal'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <div class="empty-state">No upcoming events booked.</div>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-md-12">
      <div class="card p-3 shadow-sm">
        <h5 class="card-title"><i class="bi bi-stars me-2"></i>Recommended for You</h5>
        <div id="eventCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/images/events/renaissance_master.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="assets/images/events/modern_sculpture.png" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="assets/images/events/Impressionist_art.png" class="d-block w-100" alt="...">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#eventCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#eventCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
