<?php
require_once '../includes/config.php';

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get item ID and quantity
$itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

// Validate item ID and quantity
if ($itemId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
    exit;
}

if ($quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    exit;
}

// Get cart ID
$cartId = getCartId();

// Check if item exists and belongs to the cart
$conn = connectDB();
$stmt = $conn->prepare("SELECT ci.id, ci.product_id, p.price, p.sale_price 
                        FROM cart_items ci 
                        JOIN products p ON ci.product_id = p.id 
                        WHERE ci.id = ? AND ci.cart_id = ?");
$stmt->bind_param("ii", $itemId, $cartId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Item not found']);
    exit;
}

$item = $result->fetch_assoc();

// Update quantity
$stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
$stmt->bind_param("ii", $quantity, $itemId);
$stmt->execute();

// Calculate item total
$price = !empty($item['sale_price']) ? $item['sale_price'] : $item['price'];
$itemTotal = $price * $quantity;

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
    'item_total' => $itemTotal,
    'subtotal' => $subtotal,
    'total' => $total,
    'cart_count' => $cartCount
]);
?>
