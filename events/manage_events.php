<?php
session_start();
require '../db/db_connection.php';

// 🔐 Admin access check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Variables
$action = $_GET['action'] ?? '';
$event_id = $_GET['id'] ?? null;
$success_message = "";
$error_message = "";
$categories = ['Painting', 'Sculpture', 'Digital', 'Gallery', 'Photography'];

// 📝 Handle Add/Edit POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $event_date = $_POST['event_date'];
    $location = trim($_POST['location']);
    $ticket_price = floatval($_POST['ticket_price']);
    $image_url = trim($_POST['image_url']);

    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO events (title, description, category, event_date, location, ticket_price, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $title, $description, $category, $event_date, $location, $ticket_price, $image_url);
        $success_message = $stmt->execute() ? "Event added successfully!" : "Error adding event.";
        $stmt->close();
    }

    if ($action === 'edit' && $event_id) {
        $stmt = $conn->prepare("UPDATE events SET title = ?, description = ?, category = ?, event_date = ?, location = ?, ticket_price = ?, image_url = ? WHERE event_id = ?");
        $stmt->bind_param("sssssssi", $title, $description, $category, $event_date, $location, $ticket_price, $image_url, $event_id);
        $success_message = $stmt->execute() ? "Event updated successfully!" : "Error updating event.";
        $stmt->close();
    }
}

// 🗑️ Handle Delete
if ($action === 'delete' && $event_id) {
    $stmt = $conn->prepare("DELETE FROM events WHERE event_id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_events.php");
    exit;
}

// ✏️ Edit mode: fetch event
$editEvent = null;
if ($action === 'edit' && $event_id) {
    $stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $editEvent = $result->fetch_assoc();
    $stmt->close();
}

// 📂 Load events (with optional search)
$events = [];
$search = $_GET['search'] ?? '';
$search_sql = $search ? " WHERE title LIKE ?" : "";
$query = "SELECT * FROM events $search_sql ORDER BY event_date DESC";
$stmt = $conn->prepare($query);
if ($search) {
    $like = "%$search%";
    $stmt->bind_param("s", $like);
}
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        img.preview {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<?php include '../includes/nav.php'; ?>

<div class="container py-5">
    <h2>📅 Manage Events</h2>

    <?php if ($success_message): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php elseif ($error_message): ?>
        <div class="alert alert-danger"><?= $error_message ?></div>
    <?php endif; ?>

    <?php if ($action === 'add' || ($action === 'edit' && $editEvent)): ?>
        <h4><?= $action === 'add' ? '➕ Add New Event' : '✏️ Edit Event' ?></h4>
        <form method="POST" class="mb-5">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required value="<?= $editEvent['title'] ?? '' ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <option value="">Choose...</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (isset($editEvent['category']) && $editEvent['category'] === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required><?= $editEvent['description'] ?? '' ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Event Date</label>
                    <input type="date" name="event_date" class="form-control" required value="<?= $editEvent['event_date'] ?? '' ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" required value="<?= $editEvent['location'] ?? '' ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Ticket Price (£)</label>
                    <input type="number" name="ticket_price" class="form-control" step="0.01" required value="<?= $editEvent['ticket_price'] ?? '' ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Image URL</label>
                <input type="text" name="image_url" class="form-control" id="image_url" value="<?= $editEvent['image_url'] ?? '' ?>">
                <img id="image_preview" src="<?= $editEvent['image_url'] ?? '' ?>" class="preview mt-2 <?= empty($editEvent['image_url']) ? 'd-none' : '' ?>">
            </div>

            <button type="submit" class="btn btn-success"><?= $action === 'add' ? 'Add Event' : 'Update Event' ?></button>
            <a href="manage_events.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php else: ?>
        <a href="manage_events.php?action=add" class="btn btn-primary mb-3">➕ Add New Event</a>

        <!-- 🔍 Search -->
        <form method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search by title..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-outline-secondary">Search</button>
            </div>
        </form>
    <?php endif; ?>

    <!-- 📋 Events Table -->
    <table class="table table-bordered table-hover">
        <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Date</th>
            <th>Location</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($events as $event): ?>
            <tr>
                <td><?= $event['event_id'] ?></td>
                <td><?= htmlspecialchars($event['title']) ?></td>
                <td><?= htmlspecialchars($event['category']) ?></td>
                <td><?= $event['event_date'] ?></td>
                <td><?= htmlspecialchars($event['location']) ?></td>
                <td>£<?= number_format($event['ticket_price'], 2) ?></td>
                <td>
                    <a href="manage_events.php?action=edit&id=<?= $event['event_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="manage_events.php?action=delete&id=<?= $event['event_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this event?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
    // 🖼️ Live image preview from URL
    const imageUrlInput = document.getElementById("image_url");
    const imagePreview = document.getElementById("image_preview");

    if (imageUrlInput) {
        imageUrlInput.addEventListener("input", function () {
            const url = imageUrlInput.value.trim();
            if (url) {
                imagePreview.src = url;
                imagePreview.classList.remove("d-none");
            } else {
                imagePreview.classList.add("d-none");
            }
        });
    }
</script>

<?php include '../includes/footer.php'; ?>
</body>
</html>

