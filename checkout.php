<?php
session_start();
require 'db/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'];
$validatedItems = [];

foreach ($cart as $item) {
    if (!isset($item['event_id'], $item['name'], $item['price'], $item['quantity'])) {
        continue; // skip invalid items
    }

    $validatedItems[] = [
        'event_id' => (int) $item['event_id'],
        'name' => htmlspecialchars($item['name']),
        'price' => (float) $item['price'],
        'quantity' => (int) $item['quantity'],
        'subtotal' => $item['price'] * $item['quantity']
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - GalleryGateway</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">🧾 Checkout</h2>

  <?php if (empty($validatedItems)): ?>
    <div class="alert alert-danger">
      <p>Your cart contains invalid items.</p>
      <a href="cart.php" class="btn btn-warning">Go Back to Cart</a>
    </div>
  <?php else: ?>
    <form method="POST" action="process_order.php">
      <table class="table">
        <thead>
          <tr>
            <th>Event</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php $grandTotal = 0; ?>
          <?php foreach ($validatedItems as $item): ?>
            <?php $grandTotal += $item['subtotal']; ?>
            <tr>
              <td><?= $item['name'] ?></td>
              <td><?= $item['quantity'] ?></td>
              <td>£<?= number_format($item['price'], 2) ?></td>
              <td>£<?= number_format($item['subtotal'], 2) ?></td>
            </tr>

            <!-- Pass data to process_order -->
            <input type="hidden" name="items[<?= $item['event_id'] ?>][name]" value="<?= $item['name'] ?>">
            <input type="hidden" name="items[<?= $item['event_id'] ?>][price]" value="<?= $item['price'] ?>">
            <input type="hidden" name="items[<?= $item['event_id'] ?>][quantity]" value="<?= $item['quantity'] ?>">
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="3" class="text-end">Total:</th>
            <th>£<?= number_format($grandTotal, 2) ?></th>
          </tr>
        </tfoot>
      </table>

      <div class="text-end">
        <button type="submit" class="btn btn-success btn-lg">Confirm Order</button>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>

