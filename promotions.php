<?php
$pageTitle = "Promotions";
require_once 'includes/config.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Get products on sale
$conn = connectDB();
$saleProducts = [];

// Count total products on sale for pagination
$countQuery = "SELECT COUNT(*) as total FROM products WHERE is_on_sale = 1 AND sale_price IS NOT NULL AND sale_price > 0";
$result = $conn->query($countQuery);
$totalProducts = $result->fetch_assoc()['total'];
$totalPages = ceil($totalProducts / $limit);

// Get products on sale for current page
$stmt = $conn->prepare("SELECT p.id, p.name, p.price, p.sale_price, p.image, c.name as category_name 
                        FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        WHERE p.is_on_sale = 1 AND p.sale_price IS NOT NULL AND p.sale_price > 0 
                        ORDER BY (p.price - p.sale_price) / p.price DESC 
                        LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    // Calculate discount percentage
    $discountPercentage = round(($row['price'] - $row['sale_price']) / $row['price'] * 100);
    $row['discount_percentage'] = $discountPercentage;
    $saleProducts[] = $row;
}

// Extra JS files
$extraJS = ['/assets/js/products.js'];

include_once 'includes/header.php';
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">Promotions</h1>
            <nav class="breadcrumb">
                <a href="index.php">Accueil</a> / <span>Promotions</span>
            </nav>
        </div>
    </section>

    <!-- Promo Banner -->
    <section class="promo-banner-section">
        <div class="container">
            <div class="main-banner">
                <div class="banner-content">
                    <span class="banner-tag">Offres Limitées</span>
                    <h3>Économisez Jusqu'à 50% sur Nos Produits en Promotion</h3>
                    <p>Découvrez notre sélection de produits à prix réduits. Offres valables dans la limite des stocks disponibles.</p>
                </div>
                <div class="banner-image">
                    <img src="https://images.unsplash.com/photo-1607082350899-7e105aa886ae" alt="Promotions">
                </div>
            </div>
        </div>
    </section>

    <section class="products-page">
        <div class="container">
            <?php if (empty($saleProducts)): ?>
                <div class="no-products">
                    <p>Aucun produit en promotion disponible pour le moment.</p>
                    <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($saleProducts as $product): ?>
                        <div class="product-card">
                            <a href="product.php?id=<?php echo $product['id']; ?>">
                                <div class="product-badge sale-badge">-<?php echo $product['discount_percentage']; ?>%</div>
                                <img src="<?php echo !empty($product['image']) ? UPLOAD_URL . $product['image'] : 'https://via.placeholder.com/300x300'; ?>" alt="<?php echo $product['name']; ?>" class="product-img">
                                <div class="product-info">
                                    <h3 class="product-name"><?php echo $product['name']; ?></h3>
                                    <p class="product-category"><?php echo $product['category_name']; ?></p>
                                    <p class="product-price">
                                        <span class="original-price"><?php echo $product['price']; ?> TND</span>
                                        <?php echo $product['sale_price']; ?> TND
                                    </p>
                                </div>
                            </a>
                            <button class="btn btn-primary add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">Ajouter au panier</button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>" class="pagination-link">
                                <i class="fa-solid fa-chevron-left"></i> Précédent
                            </a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>" class="pagination-link <?php echo $i === $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="?page=<?php echo $page + 1; ?>" class="pagination-link">
                                Suivant <i class="fa-solid fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include_once 'includes/footer.php'; ?>
