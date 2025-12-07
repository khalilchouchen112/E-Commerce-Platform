<footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-col">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="logo">
                        <span class="logo-primary">Shop</span>.tn
                    </a>
                    <p>Votre marketplace tunisienne préférée. Achetez et vendez en toute sécurité.</p>
                    <div class="social-links">
                        <a href="#"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>Catégories</h3>
                    <ul>
                        <?php
                        $conn = connectDB();
                        $result = $conn->query("SELECT name, slug FROM categories LIMIT 5");
                        while ($category = $result->fetch_assoc()) {
                            echo '<li><a href="' . SITE_URL . '/category.php?slug=' . $category['slug'] . '">' . $category['name'] . '</a></li>';
                        }
                        ?>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Information</h3>
                    <ul>
                        <li><a href="<?php echo SITE_URL; ?>/a-propos.php">À propos de nous</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/conditions.php">Conditions d'utilisation</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/politique-confidentialite.php">Politique de confidentialité</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/livraison.php">Informations de livraison</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/retours.php">Politique de retours</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Contact</h3>
                    <ul class="contact-info">
                        <li>
                            <i class="fa-solid fa-envelope"></i>
                            <a href="mailto:khalilchouchen112@gmail.com">khalilchouchen112@gmail.com</a>
                        </li>
                        <li>
                            <i class="fa-solid fa-phone"></i>
                            <a href="tel:+21656747765">+216 56 747 765</a>
                        </li>
                    </ul>
                    <div class="newsletter">
                        <h4>Newsletter</h4>
                        <form class="newsletter-form" action="<?php echo SITE_URL; ?>/subscribe.php" method="POST">
                            <input type="email" name="email" placeholder="Votre email" required>
                            <button type="submit">S'abonner</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <span id="currentYear"><?php echo date('Y'); ?></span> Shop.tn. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="<?php echo SITE_URL; ?>/js/main.js"></script>
    <?php if (isset($extraJS)): ?>
        <?php foreach ($extraJS as $js): ?>
            <script src="<?php echo SITE_URL . $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
