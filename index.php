<?php
session_start();
require_once 'config/database.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Get featured products
$sql = "SELECT * FROM products ORDER BY created_at DESC LIMIT 6";
$result = mysqli_query($conn, $sql);
$featured_products = array();
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $featured_products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AIPS - All In Packaging Solution | Safety & Clean</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="display-4 fw-bold text-white mb-3">Safety & Clean</h1>
                        <p class="lead text-white mb-4">Your trusted partner for eco-friendly, clean, and safe packaging solutions. We provide high-quality packaging products that protect your goods while caring for the environment.</p>
                        <a href="shop.php" class="btn btn-light btn-lg px-4">Shop Now</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <img src="assets/images/hero-packaging.png" alt="Packaging Solutions" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="section-title mb-4">About All In Packaging Solution</h2>
                    <p class="lead">At AIPS, we specialize in providing eco-friendly packaging solutions that meet the highest standards of safety and cleanliness. Our commitment to sustainability and quality ensures that your products are protected while minimizing environmental impact.</p>
                    <p>We offer a comprehensive range of packaging products including cups, boxes, containers, and custom solutions tailored to your specific needs. Every product we deliver reflects our dedication to the "Safety & Clean" philosophy.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-shield-check" style="font-size: 3rem; color: #00793B;"></i>
                        </div>
                        <h4>Safe & Secure</h4>
                        <p>All our packaging products meet international safety standards, ensuring your products are protected.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-droplet" style="font-size: 3rem; color: #00793B;"></i>
                        </div>
                        <h4>Eco-Friendly</h4>
                        <p>We prioritize sustainability with environmentally responsible materials and manufacturing processes.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-star" style="font-size: 3rem; color: #00793B;"></i>
                        </div>
                        <h4>Premium Quality</h4>
                        <p>High-quality materials and rigorous quality control ensure excellence in every product.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="products-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5">Featured Products</h2>
            <div class="row g-4">
                <?php if (count($featured_products) > 0): ?>
                    <?php foreach ($featured_products as $product): ?>
                        <div class="col-md-4">
                            <div class="product-card">
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <div class="product-info">
                                    <h5 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                        <a href="shop.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">No products available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="text-center mt-4">
                <a href="shop.php" class="btn btn-primary btn-lg">View All Products</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center text-white">
                    <h2 class="mb-4">Ready to Get Started?</h2>
                    <p class="lead mb-4">Discover our full range of eco-friendly packaging solutions and place your order today.</p>
                    <a href="contact.php" class="btn btn-light btn-lg me-3">Contact Us</a>
                    <a href="shop.php" class="btn btn-outline-light btn-lg">Browse Products</a>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
