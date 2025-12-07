<?php
session_start();
require 'db/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid event ID.";
    exit;
}

$event_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Event not found.";
    exit;
}

$event = $result->fetch_assoc();
$stmt->close();

// Fetch related events
$related = [];
$category = $event['category'];

$stmt2 = $conn->prepare("SELECT * FROM events WHERE category = ? AND event_id != ? ORDER BY event_date ASC LIMIT 3");
$stmt2->bind_param("si", $category, $event_id);
$stmt2->execute();
$related_result = $stmt2->get_result();
while ($row = $related_result->fetch_assoc()) {
    $related[] = $row;
}
$stmt2->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($event['title']) ?> | GalleryGateway</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .event-image {
      max-height: 400px;
      object-fit: cover;
      border-radius: 10px;
    }

    .related-card {
      transition: transform 0.3s;
    }

    .related-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .breadcrumb-item + .breadcrumb-item::before {
      content: "›";
    }
  </style>
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">

  <!-- 🧭 Breadcrumb -->
  <nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="events.php">Events</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($event['title']) ?></li>
    </ol>
  </nav>

  <!-- 🎨 Main Event Info -->
  <div class="row align-items-start mb-5">
    <div class="col-md-6 mb-4">
      <img src="<?= htmlspecialchars($event['image_url']) ?>" class="img-fluid event-image shadow-sm" alt="Event Image">
    </div>

    <div class="col-md-6">
    <h1 class="mb-3"><?= htmlspecialchars($event['title']) ?></h1>
    <p><strong>Artist:</strong> <?= htmlspecialchars($event['artist_name'] ?? 'TBA') ?></p>
    <p><strong>Category:</strong> <?= htmlspecialchars(ucfirst($event['category'])) ?></p>
    <p><strong>Date:</strong> <?= date("F j, Y", strtotime($event['event_date'])) ?></p>
    <p><strong>Time:</strong> <?= date("g:i A", strtotime($event['event_time'])) ?></p>
    <p><strong>Location:</strong> <?= htmlspecialchars($event['location']) ?></p>
    <p><strong>Available Tickets:</strong> <?= $event['available_tickets'] ?></p>
    <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>
    <p class="fs-4 fw-bold text-primary">£<?= number_format($event['ticket_price'], 2) ?></p>


<?php if (isset($_SESSION['user_id'])): ?>
  <a href="buy_now.php?id=<?= $event['event_id'] ?>" class="btn btn-success btn-lg w-100">Buy Now</a>

  <form method="POST" action="add_to_cart.php" class="mt-2">
    <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
    <input type="hidden" name="name" value="<?= htmlspecialchars($event['title']) ?>">
    <input type="hidden" name="ticket_price" value="<?= $event['ticket_price'] ?>">
    <input type="hidden" name="image_url" value="<?= $event['image_url'] ?>">
    <input type="hidden" name="quantity" value="1">
    <button type="submit" class="btn btn-outline-primary w-100">Add to Cart</button>
  </form>
<?php else: ?>
  <a href="login.php" class="btn btn-outline-primary btn-lg mt-3 w-100">Login to Purchase</a>
<?php endif; ?>



      <a href="events.php" class="btn btn-link mt-3 w-100">← Back to Events</a>
    </div>
  </div>

  <!-- 🔁 Related Events -->
  <?php if (!empty($related)): ?>
    <h4 class="mb-3">🖼 Related Events in "<?= htmlspecialchars(ucfirst($event['category'])) ?>"</h4>
    <div class="row">
      <?php foreach ($related as $r): ?>
        <div class="col-md-4 mb-4">
          <div class="card h-100 related-card">
            <?php if (!empty($r['image_url'])): ?>
              <img src="<?= htmlspecialchars($r['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($r['title']) ?>">
            <?php endif; ?>
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($r['title']) ?></h5>
              <p class="text-muted small mb-2"><?= date("F j, Y", strtotime($r['event_date'])) ?> | <?= htmlspecialchars($r['location']) ?></p>
              <p class="fw-bold">£<?= number_format($r['ticket_price'], 2) ?></p>
              <a href="event_details.php?id=<?= $r['event_id'] ?>" class="btn btn-outline-primary mt-auto w-100">View Details</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>