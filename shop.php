<?php
session_start();
require_once 'config/database.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    if ($quantity > 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        $success_message = "Product added to cart successfully!";
    }
}

// Get category filter
$category_filter = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

// Get all products
$sql = "SELECT * FROM products";
if ($category_filter) {
    $sql .= " WHERE category = '$category_filter'";
}
$sql .= " ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);
$products = array();
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}

// Get all categories
$sql_categories = "SELECT DISTINCT category FROM products ORDER BY category";
$result_categories = mysqli_query($conn, $sql_categories);
$categories = array();
if ($result_categories) {
    while ($row = mysqli_fetch_assoc($result_categories)) {
        $categories[] = $row['category'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - AIPS | All In Packaging Solution</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="page-header py-5">
        <div class="container">
            <h1 class="text-center text-white">Our Products</h1>
            <p class="text-center text-white">Browse our eco-friendly packaging solutions</p>
        </div>
    </section>

    <section class="shop-section py-5">
        <div class="container">
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $success_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Categories</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <a href="shop.php" class="text-decoration-none <?php echo !$category_filter ? 'fw-bold text-primary' : 'text-dark'; ?>">
                                        All Products
                                    </a>
                                </li>
                                <?php foreach ($categories as $category): ?>
                                    <li class="mb-2">
                                        <a href="shop.php?category=<?php echo urlencode($category); ?>"
                                           class="text-decoration-none <?php echo $category_filter == $category ? 'fw-bold text-primary' : 'text-dark'; ?>">
                                            <?php echo htmlspecialchars($category); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="col-lg-9">
                    <div class="row g-4">
                        <?php if (count($products) > 0): ?>
                            <?php foreach ($products as $product): ?>
                                <div class="col-md-4">
                                    <div class="product-card">
                                        <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                             class="product-image"
                                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                                             onerror="this.src='assets/images/placeholder.jpg'">
                                        <div class="product-info">
                                            <span class="badge bg-success mb-2"><?php echo htmlspecialchars($product['category']); ?></span>
                                            <h5 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h5>
                                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                                            <div class="mb-3">
                                                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                                <span class="text-muted ms-2">
                                                    <i class="bi bi-box-seam"></i> Stock: <?php echo $product['stock']; ?>
                                                </span>
                                            </div>
                                            <form method="POST" action="shop.php<?php echo $category_filter ? '?category=' . urlencode($category_filter) : ''; ?>" class="d-flex gap-2">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <input type="number" name="quantity" class="form-control form-control-sm" value="1" min="1" max="<?php echo $product['stock']; ?>" style="width: 70px;">
                                                <button type="submit" name="add_to_cart" class="btn btn-primary btn-sm flex-grow-1" <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 text-center py-5">
                                <i class="bi bi-box" style="font-size: 4rem; color: #ccc;"></i>
                                <p class="text-muted mt-3">No products available in this category.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
