<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Admin check
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo "Access denied. Not an admin.";
    exit;
}

require 'db/db_connection.php';

// ✅ Use actual column names
$sql = "SELECT user_id, email, user_role, first_name, last_name FROM users";
$result = $conn->query($sql);
?>

<?php include 'includes/nav.php'; ?>
<div class="container py-5">
  <h2>👥 Manage Users</h2>

  <a href="admin_add_user.php" class="btn btn-success mb-3">➕ Add New User</a>

  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
      <?php while ($user = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($user['first_name']) ?></td>
          <td><?= htmlspecialchars($user['last_name']) ?></td>
          <td><?= htmlspecialchars($user['email']) ?></td>
          <td><?= htmlspecialchars($user['user_role']) ?></td>
          <td>
            <a href="admin_edit_user.php?id=<?= $user['user_id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
            <a href="admin_delete_user.php?id=<?= $user['user_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>


