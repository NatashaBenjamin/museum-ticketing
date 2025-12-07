<?php 
session_start();
require 'db/db_connection.php'; // Needed for available ticket lookup if desired

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart - GalleryGateway</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .qty-input { width: 70px; text-align: center; }
  </style>
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">🛒 Your Cart</h2>

  <!-- ✅ Flash Error Message -->
  <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <?php if (empty($cart)): ?>
    <div class="alert alert-info text-center">
      Your cart is empty. <a href="events.php" class="alert-link">Browse events</a> to add tickets.
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center" id="cartTable">
        <thead class="table-light">
          <tr>
            <th>Item</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cart as $index => $item): 
            $subtotal = $item['price'] * $item['quantity'];
          ?>
            <tr data-index="<?= $index ?>">
              <td><?= htmlspecialchars($item['name']) ?></td>
              <td>£<?= number_format($item['price'], 2) ?></td>
              <td>
                <input type="number" class="form-control qty-input" min="1" value="<?= $item['quantity'] ?>" 
                  onchange="updateQuantity(<?= $index ?>, this.value)">
              </td>
              <td class="item-subtotal">£<?= number_format($subtotal, 2) ?></td>
              <td>
                <button class="btn btn-sm btn-outline-danger" onclick="removeItem(<?= $index ?>)">
                  <i class="bi bi-trash"></i>
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" class="text-end fw-bold">Total:</td>
            <td colspan="2" class="fw-bold" id="cartTotal">£<?= number_format(array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart)), 2) ?></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
      <a href="events.php" class="btn btn-secondary">← Continue Shopping</a>
      <a href="checkout.php" class="btn btn-success">Checkout</a>
    </div>
  <?php endif; ?>
</div>

<!-- ✅ Toast Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
  <div id="successToast" class="toast text-bg-success border-0 align-items-center" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">✅ Item removed from cart</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function updateQuantity(index, quantity) {
  fetch('update_cart.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ index, quantity })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      document.querySelector(`tr[data-index="${index}"] .item-subtotal`).textContent = '£' + data.subtotal.toFixed(2);
      document.getElementById('cartTotal').textContent = '£' + data.total.toFixed(2);
      updateCartBadge(data.cart_count);
    } else if (data.error === 'too_many') {
      alert('Sorry, only ' + data.available + ' tickets available for this event.');
      location.reload();
    }
  });
}

function removeItem(index) {
  fetch('remove_from_cart.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({ index })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      const row = document.querySelector(`tr[data-index="${index}"]`);
      if (row) row.remove();

      document.getElementById('cartTotal').textContent = '£' + data.total.toFixed(2);
      updateCartBadge(data.cart_count);

      const toast = new bootstrap.Toast(document.getElementById('successToast'));
      toast.show();

      if (data.total === 0) {
        location.reload();
      }
    }
  });
}

function updateCartBadge(count) {
  const badge = document.querySelector('.bi-cart3 ~ .badge');
  if (badge) badge.textContent = count;
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>

