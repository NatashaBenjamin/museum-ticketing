<?php

session_start();
require 'db/db_connection.php';

// Handle filters
$where = "";
$bindings = [];
$types = "";

if (!empty($_GET['category'])) {
  $where .= " AND category = ?";
  $bindings[] = $_GET['category'];
  $types .= "s";
}

if (!empty($_GET['date'])) {
  $where .= " AND event_date = ?";
  $bindings[] = $_GET['date'];
  $types .= "s";
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$eventsPerPage = 8;
$offset = ($page - 1) * $eventsPerPage;

// Count total filtered events
$countQuery = "SELECT COUNT(*) as total FROM events WHERE 1 $where";
$countStmt = $conn->prepare($countQuery);
if ($bindings) $countStmt->bind_param($types, ...$bindings);
$countStmt->execute();
$totalCount = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalCount / $eventsPerPage);

// Fetch paginated filtered events
$query = "SELECT * FROM events WHERE 1 $where ORDER BY event_date ASC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$types .= "ii";
$bindings[] = $eventsPerPage;
$bindings[] = $offset;
$stmt->bind_param($types, ...$bindings);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Events - GalleryGateway</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">🎨 Upcoming Events</h2>

  <!-- 🔍 Filter Form -->
  <form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
      <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <select name="category" class="form-select">
        <option value="">-- Filter by Category --</option>
        <option value="painting" <?= ($_GET['category'] ?? '') == 'painting' ? 'selected' : '' ?>>Painting</option>
        <option value="sculpture" <?= ($_GET['category'] ?? '') == 'sculpture' ? 'selected' : '' ?>>Sculpture</option>
        <option value="digital" <?= ($_GET['category'] ?? '') == 'digital' ? 'selected' : '' ?>>Digital</option>
      </select>
    </div>
    <div class="col-md-4">
      <button class="btn btn-outline-primary w-100">Apply Filters</button>
    </div>
  </form>

  <!-- 🧭 Active Filters Summary -->
  <?php if (!empty($_GET['category']) || !empty($_GET['date'])): ?>
    <div class="alert alert-secondary mb-4">
      <strong>Active Filters:</strong>
      <?php if (!empty($_GET['category'])): ?>
        Category = <span class="badge bg-primary"><?= htmlspecialchars($_GET['category']) ?></span>
      <?php endif; ?>
      <?php if (!empty($_GET['date'])): ?>
        Date = <span class="badge bg-success"><?= htmlspecialchars($_GET['date']) ?></span>
      <?php endif; ?>
      <a href="events.php" class="btn btn-sm btn-outline-dark ms-3">Clear Filters</a>
    </div>
  <?php endif; ?>

  

  <!-- 🎟 Events List -->
  <div class="row">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($event = $result->fetch_assoc()): ?>
        <div class="col-md-6 col-lg-4 mb-4">
          <div class="card h-100 shadow-sm">
            <?php if (!empty($event['image_url'])): ?>
              <img src="<?= htmlspecialchars($event['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($event['title']) ?>">
            <?php endif; ?>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($event['title']) ?></h5>
              <p class="card-text"><?= nl2br(htmlspecialchars($event['description'])) ?></p>
              <p class="text-muted">📍 <?= htmlspecialchars($event['location']) ?></p>
              <p class="fw-bold mb-1">£<?= number_format($event['ticket_price'], 2) ?></p>

              <!-- 🔗 View Details Button -->
              <a href="event_details.php?id=<?= $event['event_id'] ?>" class="btn btn-outline-secondary mb-2 w-100">View Details</a>
             
              <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST" action="add_to_cart.php" class="mt-auto add-to-cart-form">
                  <input type="hidden" name="name" value="<?= htmlspecialchars($event['title']) ?>">
                  <input type="hidden" name="ticket_price" value="<?= $event['ticket_price'] ?>">
                  <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                  <input type="hidden" name="quantity" value="1">
                  <input type="hidden" name="image_url" value="<?= htmlspecialchars($event['image_url']) ?>">
                  <button type="submit" class="btn btn-primary w-100">Add to Cart</button>
                </form>
              <?php else: ?>
                <a href="login.php" class="btn btn-outline-primary mt-auto w-100">Add to Cart</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="col-12">
        <div class="alert alert-info text-center">
          No events found for the selected filters.
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Pagination Controls -->
<?php if ($totalPages > 1): ?>
<nav class="mt-4">
  <ul class="pagination justify-content-center">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <li class="page-item <?= $i == $page ? 'active' : '' ?>">
        <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>


<!-- ✅ Toast Notification -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
  <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">✅ Ticket added to your cart!</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

<!-- ✅ Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.add-to-cart-form').forEach(form => {
  form.addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(form);

    fetch('add_to_cart.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const toast = new bootstrap.Toast(document.getElementById('cartToast'));
        toast.show();

        const icon = document.querySelector('.bi-cart3');
        let badge = icon?.parentElement.querySelector('.badge');

        if (badge) {
          badge.textContent = data.cart_count;
        } else if (icon) {
          badge = document.createElement('span');
          badge.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger';
          badge.textContent = data.cart_count;
          icon.parentElement.appendChild(badge);
        }
      } else if (data.redirect) {
        window.location.href = data.redirect;
      } else {
        alert("Failed to add to cart.");
      }
    });
  });
});
</script>

<!-- Bootstrap Bundle ALWAYS last -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
