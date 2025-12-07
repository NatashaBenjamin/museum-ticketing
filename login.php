<?php
session_start();
require 'db/db_connection.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = "Both email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT user_id, first_name, last_name, email, password_hash, user_role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            // ✅ Set session for user
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_role'] = $user['user_role'];

            // ✅ Load cart from database
            $_SESSION['cart'] = [];

            $sql = "
                SELECT c.event_id, e.title, e.image_url, e.ticket_price, c.quantity
                FROM cart_items c
                JOIN events e ON c.event_id = e.event_id
                WHERE c.user_id = ?
            ";
            $load = $conn->prepare($sql);
            $load->bind_param("i", $user['user_id']);
            $load->execute();
            $cart_result = $load->get_result();

            while ($row = $cart_result->fetch_assoc()) {
                $_SESSION['cart'][$row['event_id']] = [
                    'event_id'   => $row['event_id'],
                    'name'       => $row['title'],
                    'image_url'  => $row['image_url'],
                    'price'      => $row['ticket_price'],
                    'quantity'   => $row['quantity']
                ];
            }

            $_SESSION['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));

            // ✅ Redirect
            if ($user['user_role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        } else {
            $errors[] = "Incorrect email or password.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - GalleryGateway</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'includes/nav.php'; ?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card p-4 shadow-sm">
        <h2 class="mb-4 text-center">Login</h2>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <?php foreach ($errors as $err): ?>
              <div><?= htmlspecialchars($err) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" id="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="text-center mt-3">
          Don't have an account? <a href="register.php">Register</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>

