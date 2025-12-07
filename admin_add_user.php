<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ACCESS CONTROL
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo "Access denied. Not an admin.";
    exit;
}

require 'db/db_connection.php';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first = $_POST['first_name'] ?? '';
    $last = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'] ?? 'user';

    // INSERT using real columns
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password_hash, user_role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $first, $last, $email, $password, $role);
    $stmt->execute();

    header("Location: admin_users.php?created=1");
    exit;
}
?>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <h2>➕ Add New User</h2>

  <form method="POST" class="col-md-6">

    <div class="mb-3">
      <label>First Name</label>
      <input name="first_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Last Name</label>
      <input name="last_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Email</label>
      <input name="email" type="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Password</label>
      <input name="password" type="password" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Role</label>
      <select name="role" class="form-select">
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
    </div>

    <button class="btn btn-primary">Create User</button>
  </form>
</div>


