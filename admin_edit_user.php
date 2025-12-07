<?php
session_start();

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo "Access denied. Not an admin.";
    exit;
}

require 'db/db_connection.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = $_POST['first_name'] ?? '';
    $last = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $role = $_POST['role'] ?? 'user';

    $stmt = $conn->prepare("UPDATE users SET first_name=?, last_name=?, email=?, user_role=? WHERE user_id=?");
    $stmt->bind_param("ssssi", $first, $last, $email, $role, $id);
    $stmt->execute();

    header("Location: admin_users.php?updated=1");
    exit;
}
?>

<?php include 'includes/nav.php'; ?>

<div class="container py-5">
  <h2>✏️ Edit User</h2>

  <form method="POST" class="col-md-6">
    <div class="mb-3"><label>First Name</label><input name="first_name" class="form-control" value="<?= htmlspecialchars($user['first_name']) ?>"></div>
    <div class="mb-3"><label>Last Name</label><input name="last_name" class="form-control" value="<?= htmlspecialchars($user['last_name']) ?>"></div>
    <div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>"></div>
    <div class="mb-3">
      <label>Role</label>
      <select name="role" class="form-select">
        <option value="user" <?= $user['user_role'] === 'user' ? 'selected' : '' ?>>User</option>
        <option value="admin" <?= $user['user_role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
      </select>
    </div>
    <button class="btn btn-primary">Update User</button>
  </form>
</div>
