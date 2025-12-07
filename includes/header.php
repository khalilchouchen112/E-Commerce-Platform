<?php
require_once 'config.php';
$cartCount = getCartItemCount();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-top">
                <a href="<?php echo SITE_URL; ?>/index.php" class="logo">
                    <span class="logo-primary">Shop</span>.tn
                </a>
                <form class="search-form" action="<?php echo SITE_URL; ?>/search.php" method="GET">
                    <div class="search-container">
                        <input type="text" placeholder="Rechercher des produits..." name="q">
                        <button type="submit" class="search-btn">Recherche</button>
                    </div>
                </form>
                <div class="nav-icons">
                    <a href="<?php echo SITE_URL; ?>/cart.php" class="icon-link">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <?php if ($cartCount > 0): ?>
                            <span class="cart-count"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <?php if (isLoggedIn()): ?>
                        <div class="dropdown">
                            <a class="icon-link dropdown-toggle">
                                <i class="fa-solid fa-user"></i>
                            </a>
                            <div class="dropdown-menu">
                                <a href="<?php echo SITE_URL; ?>/account/profile.php">Mon Profil</a>
                                <a href="<?php echo SITE_URL; ?>/account/orders.php">Mes Commandes</a>
                                <?php if (isAdmin()): ?>
                                    <a href="<?php echo SITE_URL; ?>/admin/index.php">Administration</a>
                                <?php endif; ?>
                                <?php if (isSeller()): ?>
                                    <a href="<?php echo SITE_URL; ?>/seller/dashboard.php">Espace Vendeur</a>
                                <?php endif; ?>
                                <a href="<?php echo SITE_URL; ?>/auth/logout.php">Déconnexion</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/auth/login.php" class="icon-link">
                            <i class="fa-solid fa-user"></i>
                        </a>
                    <?php endif; ?>
                    <button class="mobile-menu-btn" id="mobileMenuBtn">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>
            <nav class="main-nav" id="mainNav">
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>/index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Accueil</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/categories.php" <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'class="active"' : ''; ?>>Catégories</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/nouveautes.php" <?php echo basename($_SERVER['PHP_SELF']) == 'nouveautes.php' ? 'class="active"' : ''; ?>>Nouveautés</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/promotions.php" <?php echo basename($_SERVER['PHP_SELF']) == 'promotions.php' ? 'class="active"' : ''; ?>>Promotions</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/vendre.php" <?php echo basename($_SERVER['PHP_SELF']) == 'vendre.php' ? 'class="active"' : ''; ?>>Vendre</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/aide.php" <?php echo basename($_SERVER['PHP_SELF']) == 'aide.php' ? 'class="active"' : ''; ?>>Aide</a></li>
                </ul>
            </nav>
        </div>
    </header>
