<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?></title>

    <!-- ✅ Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<?php
$pageTitle = "Vendre un produit";
require_once 'includes/config.php';

$conn = connectDB();
$message = '';

// Get categories
$categories = [];
$res = $conn->query("SELECT id, name FROM categories");
while ($row = $res->fetch_assoc()) {
    $categories[] = $row;
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $sale_price = $_POST['sale_price'] ?? null;
    $category_id = $_POST['category_id'] ?? '';
    $stock = $_POST['stock'] ?? 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_new = isset($_POST['is_new']) ? 1 : 0;
    $is_on_sale = isset($_POST['is_on_sale']) ? 1 : 0;

    // Upload image
    $image = $_FILES['image'] ?? null;
    $imageName = null;
    if ($image && $image['tmp_name']) {
        $imageName = time() . '_' . basename($image['name']);
        move_uploaded_file($image['tmp_name'], 'uploads/' . $imageName);
    }

    // Seller ID (assuming it's the logged-in user)
    $seller_id = 1; // Replace with actual user session ID if applicable

    // Insert into the database
    $stmt = $conn->prepare("INSERT INTO products (name, slug, description, price, sale_price, image, category_id, seller_id, stock, is_featured, is_new, is_on_sale, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("sssdssisiiii", $name, $slug, $description, $price, $sale_price, $imageName, $category_id, $seller_id, $stock, $is_featured, $is_new, $is_on_sale);

    if ($stmt->execute()) {
        $message = "Produit ajouté avec succès !";
    } else {
        $message = "Erreur lors de l'ajout.";
    }
}


include_once 'includes/header.php';
?>


<body>

<!-- ✅ Main Container -->
<div class="container py-5">
    <h1 class="mb-4 fw-bold text-center">Ajouter un produit</h1>

    <!-- Display message -->
    <?php if ($message): ?>
        <div class="mb-4 p-3 bg-success text-white rounded text-center"><?= $message; ?></div>
    <?php endif; ?>

    <!-- Form to add a product -->
    <form action="vendre.php" method="post" enctype="multipart/form-data">
        <div class="row">
            <!-- Left Column: Form Fields -->
            <div class="col-md-6 mb-4">
                <div class="mb-3">
                    <label for="name" class="form-label">Nom du produit</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Nom du produit" required>
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="4" placeholder="Description du produit"></textarea>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Prix</label>
                    <input type="number" name="price" id="price" step="0.01" class="form-control" placeholder="Prix" required>
                </div>

                <div class="mb-3">
                    <label for="sale_price" class="form-label">Prix de vente (facultatif)</label>
                    <input type="number" name="sale_price" id="sale_price" step="0.01" class="form-control" placeholder="Prix de vente">
                </div>
            </div>

            <!-- Right Column: Product Details -->
            <div class="col-md-6 mb-4">
                <div class="mb-3">
                    <label for="category_id" class="form-label">Catégorie</label>
                    <select name="category_id" id="category_id" class="form-select" required>
                        <option value="">Choisissez une catégorie</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Image du produit</label>
                    <input type="file" name="image" id="image" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="number" name="stock" id="stock" class="form-control" value="0" required>
                </div>

                <!-- Checkbox options -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured">
                    <label class="form-check-label" for="is_featured">
                        Produit en vedette
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_new" id="is_new">
                    <label class="form-check-label" for="is_new">
                        Produit nouveau
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_on_sale" id="is_on_sale">
                    <label class="form-check-label" for="is_on_sale">
                        Produit en promotion
                    </label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            <button type="submit" class="btn btn-primary btn-lg">Ajouter le produit</button>
        </div>
    </form>
</div>

<!-- ✅ Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php include_once 'includes/footer.php'; ?>
