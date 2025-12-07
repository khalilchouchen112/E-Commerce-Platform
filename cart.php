<?php
$pageTitle = "Mon Panier";
require_once 'includes/config.php';

// Get cart items
$cartId = getCartId();
$cartItems = [];
$totalPrice = 0;

$conn = connectDB();
$stmt = $conn->prepare("SELECT ci.id, ci.quantity, p.id as product_id, p.name, p.price, p.sale_price, p.image 
                        FROM cart_items ci 
                        JOIN products p ON ci.product_id = p.id 
                        WHERE ci.cart_id = ?");
$stmt->bind_param("i", $cartId);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $price = !empty($row['sale_price']) ? $row['sale_price'] : $row['price'];
    $row['item_total'] = $price * $row['quantity'];
    $totalPrice += $row['item_total'];
    $cartItems[] = $row;
}

// Extra JS files
$extraJS = ['/assets/js/cart.js'];

include_once 'includes/header.php';
?>

<main class="cart-page">
    <div class="container">
        <h1 class="page-title">Mon Panier</h1>
        
        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <p>Votre panier est vide.</p>
                <a href="index.php" class="btn btn-primary">Continuer vos achats</a>
            </div>
        <?php else: ?>
            <div class="cart-grid">
                <!-- Cart Items -->
                <div class="cart-items">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item" data-item-id="<?php echo $item['id']; ?>">
                            <img src="<?php echo !empty($item['image']) ? UPLOAD_URL . $item['image'] : 'https://via.placeholder.com/100x100'; ?>" alt="<?php echo $item['name']; ?>" />
                            <div class="item-details">
                                <h2><?php echo $item['name']; ?></h2>
                                <p>
                                    Quantité: 
                                    <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1" data-item-id="<?php echo $item['id']; ?>" />
                                </p>
                                <p>
                                    Prix: 
                                    <?php if (!empty($item['sale_price'])): ?>
                                        <span class="original-price"><?php echo $item['price']; ?> TND</span>
                                        <?php echo $item['sale_price']; ?> TND
                                    <?php else: ?>
                                        <?php echo $item['price']; ?> TND
                                    <?php endif; ?>
                                </p>
                                <p>Total: <span class="item-total"><?php echo number_format($item['item_total'], 2); ?> TND</span></p>
                                <button class="btn remove-btn" data-item-id="<?php echo $item['id']; ?>">Retirer</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h2>Résumé</h2>
                    <p>Sous-total: <span id="subtotal"><?php echo number_format($totalPrice, 2); ?> TND</span></p>
                    <p>Livraison: <span>7.00 TND</span></p>
                    <hr />
                    <p class="total">Total: <span id="cart-total"><?php echo number_format($totalPrice + 7, 2); ?> TND</span></p>

                    <a href="checkout.php" class="btn btn-primary full-width">Passer à la caisse</a>
                    <a href="index.php" class="btn btn-outline full-width mt-2">Continuer vos achats</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include_once 'includes/footer.php'; ?>
