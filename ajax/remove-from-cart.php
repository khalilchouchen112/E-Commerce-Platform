<?php
require_once '../includes/config.php';

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get item ID
$itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;

// Validate item ID
if ($itemId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
    exit;
}

// Get cart ID
$cartId = getCartId();

// Check if item exists and belongs to the cart
$conn = connectDB();
$stmt = $conn->prepare("SELECT id FROM cart_items WHERE id = ? AND cart_id = ?");
$stmt->bind_param("ii", $itemId, $cartId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Item not found']);
    exit;
}

// Remove item from cart
$stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ?");
$stmt->bind_param("i", $itemId);
$stmt->execute();

// Calculate subtotal
$stmt = $conn->prepare("SELECT ci.quantity, p.price, p.sale_price 
                        FROM cart_items ci 
                        JOIN products p ON ci.product_id = p.id 
                        WHERE ci.cart_id = ?");
$stmt->bind_param("i", $cartId);
$stmt->execute();
$result = $stmt->get_result();

$subtotal = 0;
while ($row = $result->fetch_assoc()) {
    $itemPrice = !empty($row['sale_price']) ? $row['sale_price'] : $row['price'];
    $subtotal += $itemPrice * $row['quantity'];
}

// Calculate total (subtotal + shipping)
$shipping = 7.00;
$total = $subtotal + $shipping;

// Get cart count
$cartCount = getCartItemCount();

echo json_encode([
    'success' => true,
    'subtotal' => $subtotal,
    'total' => $total,
    'cart_count' => $cartCount
]);
?>
