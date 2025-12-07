<?php 
session_start();
require 'db/db_connection.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$index = (int)($input['index'] ?? -1);
$quantity = max(1, (int)($input['quantity'] ?? 1));

if (!isset($_SESSION['cart'][$index])) {
    echo json_encode(['success' => false, 'error' => 'invalid_item']);
    exit;
}

$item = $_SESSION['cart'][$index];
$event_id = (int)$item['event_id'];

// Fetch the correct available tickets
$query = $conn->prepare("SELECT available_tickets FROM events WHERE event_id = ?");
$query->bind_param("i", $event_id);
$query->execute();
$result = $query->get_result()->fetch_assoc();

$available = (int)$result["available_tickets"];

// ❌ If user tries to exceed available
if ($quantity > $available) {
    echo json_encode([
        'success' => false,
        'error' => 'too_many',
        'available' => $available
    ]);
    exit;
}

// ✔ Update cart normally
$_SESSION['cart'][$index]['quantity'] = $quantity;

// Recalculate totals
$subtotal = $item['price'] * $quantity;
$total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $_SESSION['cart']));
$cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));

echo json_encode([
  'success' => true,
  'subtotal' => $subtotal,
  'total' => $total,
  'cart_count' => $cart_count,
  'available' => $available
]);



