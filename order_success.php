<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmed - GalleryGateway</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/nav.php'; ?>

<div class="container py-5 text-center">
  <h2>🎉 Thank You!</h2>
  <p class="lead mt-3">Your ticket(s) have been successfully purchased.</p>
  <a href="events.php" class="btn btn-primary mt-4">Browse More Events</a>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
