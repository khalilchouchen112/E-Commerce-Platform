<?php
require_once 'includes/config.php';

// Get category slug from URL
$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';

if (empty($slug)) {
    redirect(SITE_URL . '/categories.php');
}

// Get category details
$conn = connectDB();
$stmt = $conn->prepare("SELECT id, name, slug, icon, color FROM categories WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    redirect(SITE_URL . '/categories.php');
}

$category = $result->fetch_assoc();
$pageTitle = $category['name'];

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Sorting
$sort = isset($_GET['sort']) ? sanitize($_GET['sort']) : 'newest';
$orderBy = 'p.created_at DESC'; // Default sorting

switch ($sort) {
    case 'price_low':
        $orderBy = 'p.price ASC';
        break;
    case 'price_high':
        $orderBy = 'p.price DESC';
        break;
    case 'name':
        $orderBy = 'p.name ASC';
        break;
    case 'newest':
    default:
        $orderBy = 'p.created_at DESC';
        break;
}

// Get products in this category
$products = [];

// Count total products for pagination
$countQuery = "SELECT COUNT(*) as total FROM products WHERE category_id = ?";
$stmt = $conn->prepare($countQuery);
$stmt->bind_param("i", $category['id']);
$stmt->execute();
$totalProducts = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalProducts / $limit);

// Get products for current page
$query = "SELECT p.id, p.name, p.price, p.sale_price, p.image, p.is_new, p.is_on_sale 
          FROM products p 
          WHERE p.category_id = ? 
          ORDER BY $orderBy 
          LIMIT ? OFFSET ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("iii", $category['id'], $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

// Extra JS files
$extraJS = ['/assets/js/products.js'];

include_once 'includes/header.php';
?>

<main>
    <section class="page-header bg-<?php echo $category['color']; ?>">
        <div class="container">
            <h1 class="page-title">
                <i class="fa-solid <?php echo $category['icon']; ?>"></i>
                <?php echo $category['name']; ?>
            </h1>
            <nav class="breadcrumb">
                <a href="index.php">Accueil</a> / 
                <a href="categories.php">Catégories</a> / 
                <span><?php echo $category['name']; ?></span>
            </nav>
        </div>
    </section>

    <section class="products-page">
        <div class="container">
            <div class="products-header">
                <div class="products-count">
                    <?php echo $totalProducts; ?> produit<?php echo $totalProducts > 1 ? 's' : ''; ?> trouvé<?php echo $totalProducts > 1 ? 's' : ''; ?>
                </div>
                <div class="products-sort">
                    <label for="sort">Trier par:</label>
                    <select id="sort" onchange="window.location.href='?slug=<?php echo $slug; ?>&sort='+this.value">
                        <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Plus récents</option>
                        <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Prix croissant</option>
                        <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Prix décroissant</option>
                        <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Nom</option>
                    </select>
                </div>
            </div>

            <?php if (empty($products)): ?>
                <div class="no-products">
                    <p>Aucun produit disponible dans cette catégorie pour le moment.</p>
                    <a href="categories.php" class="btn btn-primary">Voir toutes les catégories</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <a href="product.php?id=<?php echo $product['id']; ?>">
                                <?php if ($product['is_new']): ?>
                                    <div class="product-badge new-badge">Nouveau</div>
                                <?php endif; ?>
                                <?php if ($product['is_on_sale'] && !empty($product['sale_price'])): ?>
                                    <?php $discountPercentage = round(($product['price'] - $product['sale_price']) / $product['price'] * 100); ?>
                                    <div class="product-badge sale-badge">-<?php echo $discountPercentage; ?>%</div>
                                <?php endif; ?>
                                <img src="<?php echo !empty($product['image']) ? UPLOAD_URL . $product['image'] : 'https://via.placeholder.com/300x300'; ?>" alt="<?php echo $product['name']; ?>" class="product-img">
                                <div class="product-info">
                                    <h3 class="product-name"><?php echo $product['name']; ?></h3>
                                    <p class="product-category"><?php echo $category['name']; ?></p>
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
                </div>

                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?slug=<?php echo $slug; ?>&page=<?php echo $page - 1; ?>&sort=<?php echo $sort; ?>" class="pagination-link">
                                <i class="fa-solid fa-chevron-left"></i> Précédent
                            </a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="?slug=<?php echo $slug; ?>&page=<?php echo $i; ?>&sort=<?php echo $sort; ?>" class="pagination-link <?php echo $i === $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="?slug=<?php echo $slug; ?>&page=<?php echo $page + 1; ?>&sort=<?php echo $sort; ?>" class="pagination-link">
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
