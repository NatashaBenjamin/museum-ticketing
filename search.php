<?php
session_start();
require 'db/db_connection.php';

$searchTerm = trim($_GET['q'] ?? '');
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 8;
$offset = ($page - 1) * $itemsPerPage;

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Results</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">Search Results for "<?= htmlspecialchars($searchTerm) ?>"</h2>

<?php
if ($searchTerm === "") {
    echo '<div class="alert alert-warning">Please enter a search term.</div>';
    include 'includes/footer.php';
    exit;
}

$likeTerm = '%' . $searchTerm . '%';

// COUNT results
$countSql = "SELECT COUNT(*) as total FROM events WHERE title LIKE ? OR category LIKE ?";
$countStmt = $conn->prepare($countSql);
$countStmt->bind_param("ss", $likeTerm, $likeTerm);
$countStmt->execute();
$totalItems = $countStmt->get_result()->fetch_assoc()['total'];

$totalPages = ceil($totalItems / $itemsPerPage);

// FETCH results
$sql = "SELECT * FROM events 
        WHERE title LIKE ? OR category LIKE ?
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $likeTerm, $likeTerm, $itemsPerPage, $offset);
$stmt->execute();
$results = $stmt->get_result();

if ($results->num_rows === 0) {
    echo '<div class="alert alert-info">No matching events found.</div>';
    include 'includes/footer.php';
    exit;
}
?>

<div class="row">
<?php while ($event = $results->fetch_assoc()): ?>
    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <img src="<?= htmlspecialchars($event['image_url']) ?>" class="card-img-top">
        <div class="card-body">
            <h5><?= htmlspecialchars($event['title']) ?></h5>
            <p><?= htmlspecialchars($event['category']) ?></p>
            <a href="event_details.php?id=<?= $event['event_id'] ?>" class="btn btn-primary btn-sm">Details</a>
        </div>
      </div>
    </div>
<?php endwhile; ?>
</div>

<?php if ($totalPages > 1): ?>
<nav>
  <ul class="pagination">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
      <li class="page-item <?= $i == $page ? 'active' : '' ?>">
        <a class="page-link" href="?q=<?= urlencode($searchTerm) ?>&page=<?= $i ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
