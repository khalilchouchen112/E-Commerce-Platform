<?php
require_once 'includes/config.php';

// Get product ID from URL
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId <= 0) {
    redirect(SITE_URL . '/index.php');
}

// Get product details
$conn = connectDB();
$stmt = $conn->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                        FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    redirect(SITE_URL . '/index.php');
}

$product = $result->fetch_assoc();
$pageTitle = $product['name'];

// Get related products
$relatedProducts = [];
if (!empty($product['category_id'])) {
    $stmt = $conn->prepare("SELECT p.id, p.name, p.price, p.sale_price, p.image 
                            FROM products p 
                            WHERE p.category_id = ? AND p.id != ? 
                            ORDER BY RAND() 
                            LIMIT 4");
    $stmt->bind_param("ii", $product['category_id'], $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $relatedProducts[] = $row;
    }
}

// Extra JS files
$extraJS = ['/assets/js/products.js', '/assets/js/product-detail.js'];

include_once 'includes/header.php';
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1 class="page-title"><?php echo $product['name']; ?></h1>
            <nav class="breadcrumb">
                <a href="index.php">Accueil</a> / 
                <?php if (!empty($product['category_name'])): ?>
                    <a href="category.php?slug=<?php echo $product['category_slug']; ?>"><?php echo $product['category_name']; ?></a> / 
                <?php endif; ?>
                <span><?php echo $product['name']; ?></span>
            </nav>
        </div>
    </section>

    <section class="product-detail">
        <div class="container">
            <div class="product-detail-grid">
                <div class="product-images">
                    <div class="product-main-image">
                        <img src="<?php echo !empty($product['image']) ? UPLOAD_URL . $product['image'] : 'https://via.placeholder.com/600x600'; ?>" alt="<?php echo $product['name']; ?>" id="mainProductImage">
                        <?php if ($product['is_new']): ?>
                            <div class="product-badge new-badge">Nouveau</div>
                        <?php endif; ?>
                        <?php if ($product['is_on_sale'] && !empty($product['sale_price'])): ?>
                            <?php $discountPercentage = round(($product['price'] - $product['sale_price']) / $product['price'] * 100); ?>
                            <div class="product-badge sale-badge">-<?php echo $discountPercentage; ?>%</div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="product-info-detail">
                    <h1 class="product-title"><?php echo $product['name']; ?></h1>
                    
                    <div class="product-meta">
                        <?php if (!empty($product['category_name'])): ?>
                            <span class="product-category">
                                Catégorie: <a href="category.php?slug=<?php echo $product['category_slug']; ?>"><?php echo $product['category_name']; ?></a>
                            </span>
                        <?php endif; ?>
                        <span class="product-id">ID: #<?php echo $product['id']; ?></span>
                    </div>
                    
                    <div class="product-price-detail">
                        <?php if (!empty($product['sale_price'])): ?>
                            <span class="original-price"><?php echo $product['price']; ?> TND</span>
                            <span class="current-price"><?php echo $product['sale_price']; ?> TND</span>
                        <?php else: ?>
                            <span class="current-price"><?php echo $product['price']; ?> TND</span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($product['description'])): ?>
                        <div class="product-description">
                            <?php echo nl2br($product['description']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="product-stock">
                        <?php if ($product['stock'] > 0): ?>
                            <span class="in-stock"><i class="fa-solid fa-check"></i> En stock (<?php echo $product['stock']; ?>)</span>
                        <?php else: ?>
                            <span class="out-of-stock"><i class="fa-solid fa-times"></i> Rupture de stock</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-actions">
                        <div class="quantity-selector">
                            <button class="quantity-btn minus" id="quantityMinus">-</button>
                            <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                            <button class="quantity-btn plus" id="quantityPlus">+</button>
                        </div>
                        
                        <button class="btn btn-primary add-to-cart-btn-large" data-product-id="<?php echo $product['id']; ?>" id="addToCartBtn">Ajouter au panier</button>
                    </div>
                    
                    <div class="product-features">
                        <div class="feature">
                            <i class="fa-solid fa-truck"></i>
                            <span>Livraison rapide partout en Tunisie</span>
                        </div>
                        <div class="feature">
                            <i class="fa-solid fa-credit-card"></i>
                            <span>Paiement à la livraison</span>
                        </div>
                        <div class="feature">
                            <i class="fa-solid fa-rotate"></i>
                            <span>Retour sous 14 jours</span>
                        </div>
                    </div>
                    
                    <div class="product-share">
                        <span>Partager:</span>
                        <div class="social-links">
                            <a href="#"><i class="fa-brands fa-facebook"></i></a>
                            <a href="#"><i class="fa-brands fa-twitter"></i></a>
                            <a href="#"><i class="fa-brands fa-instagram"></i></a>
                            <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($relatedProducts)): ?>
    <section class="related-products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Produits Similaires</h2>
                <?php if (!empty($product['category_slug'])): ?>
                <a href="category.php?slug=<?php echo $product['category_slug']; ?>" class="see-all">Voir plus</a>
                <?php endif; ?>
            </div>
            <div class="products-grid">
                <?php foreach ($relatedProducts as $relatedProduct): ?>
                    <div class="product-card">
                        <a href="product.php?id=<?php echo $relatedProduct['id']; ?>">
                            <img src="<?php echo !empty($relatedProduct['image']) ? UPLOAD_URL . $relatedProduct['image'] : 'https://via.placeholder.com/300x300'; ?>" alt="<?php echo $relatedProduct['name']; ?>" class="product-img">
                            <div class="product-info">
                                <h3 class="product-name"><?php echo $relatedProduct['name']; ?></h3>
                                <p class="product-price">
                                    <?php if (!empty($relatedProduct['sale_price'])): ?>
                                        <span class="original-price"><?php echo $relatedProduct['price']; ?> TND</span>
                                        <?php echo $relatedProduct['sale_price']; ?> TND
                                    <?php else: ?>
                                        <?php echo $relatedProduct['price']; ?> TND
                                    <?php endif; ?>
                                </p>
                            </div>
                        </a>
                        <button class="btn btn-primary add-to-cart-btn" data-product-id="<?php echo $relatedProduct['id']; ?>">Ajouter au panier</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php include_once 'includes/footer.php'; ?>
