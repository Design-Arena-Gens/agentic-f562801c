<?php
session_start();
require_once 'config/database.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Get cart items
$cart_items = array();
$total = 0;

$ids = implode(',', array_keys($_SESSION['cart']));
$sql = "SELECT * FROM products WHERE id IN ($ids)";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $row['cart_quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['cart_quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}

// Handle form submission
if (isset($_POST['place_order'])) {
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_email = mysqli_real_escape_string($conn, $_POST['customer_email']);
    $customer_phone = mysqli_real_escape_string($conn, $_POST['customer_phone']);
    $customer_address = mysqli_real_escape_string($conn, $_POST['customer_address']);

    // Insert order
    $sql = "INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount)
            VALUES ('$customer_name', '$customer_email', '$customer_phone', '$customer_address', $total)";

    if (mysqli_query($conn, $sql)) {
        $order_id = mysqli_insert_id($conn);

        // Insert order items
        foreach ($cart_items as $item) {
            $product_id = $item['id'];
            $product_name = mysqli_real_escape_string($conn, $item['name']);
            $product_price = $item['price'];
            $quantity = $item['cart_quantity'];
            $subtotal = $item['subtotal'];

            $sql = "INSERT INTO order_items (order_id, product_id, product_name, product_price, quantity, subtotal)
                    VALUES ($order_id, $product_id, '$product_name', $product_price, $quantity, $subtotal)";
            mysqli_query($conn, $sql);
        }

        // Store order ID in session for payment
        $_SESSION['order_id'] = $order_id;
        $_SESSION['order_total'] = $total;
        $_SESSION['customer_email'] = $customer_email;
        $_SESSION['customer_name'] = $customer_name;

        // Redirect to payment page
        header("Location: payment.php");
        exit();
    } else {
        $error_message = "Error placing order. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - AIPS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="page-header py-5">
        <div class="container">
            <h1 class="text-center text-white">Checkout</h1>
        </div>
    </section>

    <section class="checkout-section py-5">
        <div class="container">
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Billing Information</h5>
                            <form method="POST" action="checkout.php" id="checkoutForm">
                                <div class="mb-3">
                                    <label for="customer_name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="customer_email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="customer_email" name="customer_email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="customer_phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="customer_phone" name="customer_phone" required>
                                </div>
                                <div class="mb-3">
                                    <label for="customer_address" class="form-label">Delivery Address *</label>
                                    <textarea class="form-control" id="customer_address" name="customer_address" rows="3" required></textarea>
                                </div>
                                <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100">
                                    Place Order & Continue to Payment
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Order Summary</h5>

                            <?php foreach ($cart_items as $item): ?>
                                <div class="d-flex justify-content-between mb-3">
                                    <div>
                                        <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                        <small class="text-muted">Qty: <?php echo $item['cart_quantity']; ?> × $<?php echo number_format($item['price'], 2); ?></small>
                                    </div>
                                    <span>$<?php echo number_format($item['subtotal'], 2); ?></span>
                                </div>
                            <?php endforeach; ?>

                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>$<?php echo number_format($total, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span class="text-success">Free</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="text-primary fs-5">$<?php echo number_format($total, 2); ?></strong>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> You will be redirected to Flutterwave to complete your payment securely.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
