<?php
require 'db/db_connection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die('Invalid event.');
}

$event_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  die('Event not found.');
}

$event = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($event['title']) ?> - GalleryGateway</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Optional custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <div class="row">
    <div class="col-md-6 mb-4">
      <img src="<?= htmlspecialchars($event['image_url']) ?>" class="img-fluid rounded shadow" alt="<?= htmlspecialchars($event['title']) ?>">
    </div>

    <div class="col-md-6">
      <h2 class="mb-2"><?= htmlspecialchars($event['title']) ?></h2>
      <p class="text-muted mb-1"><i class="bi bi-calendar-event"></i> <?= date('F j, Y', strtotime($event['event_date'])) ?></p>
      <p class="text-muted">📍 <?= htmlspecialchars($event['location']) ?></p>


      <?php if (!empty($event['category'])): ?>
        <p class="mb-1">
          <i class="bi bi-tag"></i>
          <span class="badge bg-info text-dark"><?= htmlspecialchars($event['category']) ?></span>
        </p>
      <?php endif; ?>

      <?php if (!empty($event['location'])): ?>
        <p class="mb-3">
          <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($event['location']) ?>
        </p>
      <?php endif; ?>

      <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>

      <h4 class="mt-4 text-primary">£<?= number_format($event['ticket_price'], 2) ?></h4>

      <form method="POST" action="add_to_cart.php" class="mt-3">
        <input type="hidden" name="name" value="<?= htmlspecialchars($event['title']) ?>">
        <input type="hidden" name="price" value="<?= $event['ticket_price'] ?>">
        <input type="hidden" name="quantity" value="1">
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-cart-plus"></i> Add to Cart
        </button>
      </form>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>

