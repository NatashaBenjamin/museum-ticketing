<?php 
session_start();
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$index = (int)($input['index'] ?? -1);

if (isset($_SESSION['cart'][$index])) {
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

// Recalculate totals
$total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $_SESSION['cart']));
$cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));

echo json_encode([
  'success' => true,
  'total' => $total,
  'cart_count' => $cart_count
]);