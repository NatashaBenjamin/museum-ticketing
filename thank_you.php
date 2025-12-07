<?php
session_start();
require 'db/db_connection.php';

if (!isset($_SESSION['last_order'])) {
    header('Location: events.php');
    exit;
}

$lastOrder = $_SESSION['last_order'];
$total = 0;

// Generate and store order reference (optional: move to DB in real case)
if (!isset($_SESSION['order_ref'])) {
    $_SESSION['order_ref'] = strtoupper(substr(md5(uniqid()), 0, 8));
}
$orderRef = $_SESSION['order_ref'];
$orderDate = date('F j, Y, g:i A');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Thank You - GalleryGateway</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .order-box {
      border: 2px dashed #0d6efd;
      padding: 20px;
      border-radius: 8px;
      background-color: #f8f9fa;
    }
    .order-info {
      font-size: 1rem;
      color: #555;
    }
    .checkmark {
      font-size: 3rem;
      color: #28a745;
      animation: pop 0.5s ease-in-out;
    }
    @keyframes pop {
      0% { transform: scale(0); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }
  </style>
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <div class="text-center mb-4">
    <div class="checkmark">✔️</div>
    <h1 class="text-success mt-2">Thank You for Your Purchase!</h1>
    <p class="lead">Your ticket order has been successfully completed.</p>
  </div>

  <!-- Order Summary Info -->
  <div class="order-box mb-4 mx-auto" style="max-width: 600px;">
    <div class="order-info">
      <p><strong>Order Reference:</strong> <?= htmlspecialchars($orderRef) ?></p>
      <p><strong>Purchase Date:</strong> <?= htmlspecialchars($orderDate) ?></p>
      <p><strong>Email Confirmation:</strong> Sent to your account email (simulated)</p>
    </div>
  </div>

  <!-- Table -->
  <div class="card shadow mb-5">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0">🧾 Purchase Summary</h5>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Event</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lastOrder as $item): 
              $name = htmlspecialchars($item['name']);
              $quantity = (int)$item['quantity'];
              $price = (float)$item['price'];
              $subtotal = $price * $quantity;
              $total += $subtotal;
            ?>
              <tr>
                <td><?= $name ?: 'N/A' ?></td>
                <td><?= $quantity ?></td>
                <td>£<?= number_format($price, 2) ?></td>
                <td>£<?= number_format($subtotal, 2) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3" class="text-end">Total</th>
              <th>£<?= number_format($total, 2) ?></th>
            </tr>
          </tfoot>
        </table>
      </div>

      <!-- Receipt Download -->
      <div class="text-end mt-3">
        <a href="generate_receipt.php" class="btn btn-outline-success">📄 Download Receipt (PDF)</a>
      </div>
    </div>
  </div>

  <!-- Actions -->
  <div class="text-center">
    <a href="dashboard.php" class="btn btn-primary me-2">🏠 Go to Dashboard</a>
    <a href="events.php" class="btn btn-outline-secondary">🎟️ Browse More Events</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>


