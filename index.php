<?php
$pageTitle = "Accueil";
require_once 'includes/config.php';

// Get featured products
$conn = connectDB();
$featuredProducts = [];
$stmt = $conn->prepare("SELECT p.id, p.name, p.price, p.sale_price, p.image, c.name as category_name 
                        FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        WHERE p.is_featured = 1 
                        ORDER BY p.created_at DESC 
                        LIMIT 8");
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $featuredProducts[] = $row;
}

// Extra JS files
$extraJS = ['/js/products.js'];

include_once 'includes/header.php';
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Découvrez la Nouvelle Façon d'Acheter en Tunisie</h1>
                    <p>Des milliers de produits à prix compétitifs livrés à votre porte partout en Tunisie</p>
                    <div class="hero-buttons">
                        <a href="categories.php" class="btn btn-primary">Découvrir</a>
                        <a href="vendre.php" class="btn btn-outline">Commencer à Vendre</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d" alt="Shopping experience">
                </div>
            </div>
        </div>
    </section>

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
                <a href="categories.php" class="see-all">Voir tout</a>
            </div>
            <div class="products-grid" id="featuredProducts">
                <?php if (empty($featuredProducts)): ?>
                    <p>Aucun produit disponible pour le moment.</p>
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

    <!-- Promo Banners -->
    <section class="promo-banners">
        <div class="container">
            <!-- Main promo banner -->
            <div class="main-banner">
                <div class="banner-content">
                    <span class="banner-tag">Offre Spéciale</span>
                    <h3>Jusqu'à 50% de Remise sur les Produits Électroniques</h3>
                    <p>Profitez de nos remises exceptionnelles sur une large gamme de smartphones, ordinateurs portables et accessoires.</p>
                    <a href="promotions.php" class="btn btn-light">Voir les Offres</a>
                </div>
                <div class="banner-image">
                    <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661" alt="Promo électronique">
                </div>
            </div>

            <!-- Small promo banners -->
            <div class="small-banners-grid">
                <div class="small-banner purple-gradient">
                    <div class="small-banner-content">
                        <h3>Nouvelle Collection Mode</h3>
                        <p>Découvrez les dernières tendances pour l'été</p>
                        <a href="category.php?slug=mode" class="btn btn-outline-light">Découvrir</a>
                    </div>
                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b" alt="Mode été">
                </div>
                <div class="small-banner teal-gradient">
                    <div class="small-banner-content">
                        <h3>Produits Maison & Jardin</h3>
                        <p>Jusqu'à 30% de remise sur tout le mobilier</p>
                        <a href="category.php?slug=maison" class="btn btn-outline-light">Voir Plus</a>
                    </div>
                    <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6" alt="Maison et jardin">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fa-solid fa-truck"></i>
                    <h3>Livraison Rapide</h3>
                    <p>Livraison partout en Tunisie en 24 à 72 heures</p>
                </div>
                <div class="feature-item">
                    <i class="fa-solid fa-credit-card"></i>
                    <h3>Paiement Sécurisé</h3>
                    <p>Paiement à la livraison ou en ligne sécurisé</p>
                </div>
                <div class="feature-item">
                    <i class="fa-solid fa-rotate"></i>
                    <h3>Retours Faciles</h3>
                    <p>Retournez vos articles dans les 14 jours</p>
                </div>
                <div class="feature-item">
                    <i class="fa-solid fa-shield"></i>
                    <h3>Produits Garantis</h3>
                    <p>Tous nos produits sont garantis authentiques</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <h2 class="section-title">Ce que nos clients disent</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="https://i.pravatar.cc/150?img=11" alt="Ahmed B.">
                        <div>
                            <h4>Ahmed B.</h4>
                            <p>Tunis</p>
                        </div>
                    </div>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="testimonial-text">"J'ai commandé un smartphone et je l'ai reçu en moins de 24 heures. Le service client est excellent et le produit est authentique. Je recommande vivement Shop.tn!"</p>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="https://i.pravatar.cc/150?img=25" alt="Leila K.">
                        <div>
                            <h4>Leila K.</h4>
                            <p>Sousse</p>
                        </div>
                    </div>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-regular fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Une très bonne expérience d'achat. Interface facile à utiliser et livraison rapide. Les prix sont compétitifs par rapport aux magasins physiques."</p>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <img src="https://i.pravatar.cc/150?img=15" alt="Mohamed R.">
                        <div>
                            <h4>Mohamed R.</h4>
                            <p>Sfax</p>
                        </div>
                    </div>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Cela fait plusieurs fois que je commande sur Shop.tn et je suis toujours satisfait. Paiement à la livraison très pratique et service après-vente réactif."</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include_once 'includes/footer.php'; ?>
