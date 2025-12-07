<?php
$pageTitle = "Catégories";
require_once 'includes/config.php';

// Get all categories
$conn = connectDB();
$categories = [];
$stmt = $conn->prepare("SELECT id, name, slug, icon, color FROM categories ORDER BY name");
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    // Get product count for each category
    $countStmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
    $countStmt->bind_param("i", $row['id']);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
    $count = $countResult->fetch_assoc()['count'];
    
    $row['product_count'] = $count;
    $categories[] = $row;
}

include_once 'includes/header.php';
?>

<main>

   <!-- Categories Section -->
   <section class="categories">
        <div class="container">
            <h2 class="section-title">Parcourir par Catégorie</h2>
            <div class="categories-grid">
                <?php
                $stmt = $conn->prepare("SELECT id, name, slug, icon, color FROM categories ORDER BY name");
                $stmt->execute();
                $result = $stmt->get_result();
                
                while ($category = $result->fetch_assoc()) {
                    echo '<a href="category.php?slug=' . $category['slug'] . '" class="category-item bg-' . $category['color'] . '">';
                    echo '<i class="fa-solid ' . $category['icon'] . '"></i>';
                    echo '<span>' . $category['name'] . '</span>';
                    echo '</a>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="featured-products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Produits Populaires</h2>
                <a href="nouveautes.php" class="see-all">Voir les nouveautés</a>
            </div>
            <div class="products-grid" id="featuredProducts">
                <?php
                // Get featured products
                $featuredProducts = [];
                $stmt = $conn->prepare("SELECT p.id, p.name, p.price, p.sale_price, p.image, c.name as category_name 
                                        FROM products p 
                                        LEFT JOIN categories c ON p.category_id = c.id 
                                        WHERE p.is_featured = 1 
                                        ORDER BY p.created_at DESC 
                                        LIMIT 4");
                $stmt->execute();
                $result = $stmt->get_result();

                while ($row = $result->fetch_assoc()) {
                    $featuredProducts[] = $row;
                }
                
                if (empty($featuredProducts)): ?>
                    <p class="no-items">Aucun produit disponible pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($featuredProducts as $product): ?>
                        <div class="product-card">
                            <a href="product.php?id=<?php echo $product['id']; ?>">
                                <img src="<?php echo !empty($product['image']) ? UPLOAD_URL . $product['image'] : 'https://via.placeholder.com/300x300'; ?>" alt="<?php echo $product['name']; ?>" class="product-img">
                                <div class="product-info">
                                    <h3 class="product-name"><?php echo $product['name']; ?></h3>
                                    <p class="product-category"><?php echo $product['category_name']; ?></p>
                                    <p class="product-price">
                                        <?php if (!empty($product['sale_price'])): ?>
                                            <span class="original-price"><?php echo $product['price']; ?> TND</span>
                                            <?php echo $product['sale_price']; ?> TND
                                        <?php else: ?>
                                            <?php echo $product['price']; ?> TND
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </a>
                            <button class="btn btn-primary add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">Ajouter au panier</button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php include_once 'includes/footer.php'; ?>
