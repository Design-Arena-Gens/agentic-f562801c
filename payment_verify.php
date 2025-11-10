<?php
session_start();
require_once 'config/database.php';

$transaction_id = isset($_GET['transaction_id']) ? $_GET['transaction_id'] : '';
$tx_ref = isset($_GET['tx_ref']) ? $_GET['tx_ref'] : '';

if ($transaction_id && $tx_ref && isset($_SESSION['order_id'])) {
    $order_id = $_SESSION['order_id'];

    // Update order with transaction ID and payment status
    $sql = "UPDATE orders SET transaction_id = ?, payment_status = 'completed', order_status = 'confirmed' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $transaction_id, $order_id);
    mysqli_stmt_execute($stmt);

    // Clear cart
    unset($_SESSION['cart']);
    unset($_SESSION['order_id']);
    unset($_SESSION['order_total']);

    $success = true;
} else {
    $success = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation - AIPS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="page-header py-5">
        <div class="container">
            <h1 class="text-center text-white">Payment Status</h1>
        </div>
    </section>

    <section class="confirmation-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <?php if ($success): ?>
                                <i class="bi bi-check-circle text-success" style="font-size: 6rem;"></i>
                                <h2 class="mt-4 mb-3">Payment Successful!</h2>
                                <p class="text-muted mb-4">Thank you for your order. Your payment has been processed successfully.</p>
                                <div class="alert alert-info">
                                    <strong>Order #<?php echo $order_id; ?></strong><br>
                                    <small>Transaction ID: <?php echo htmlspecialchars($transaction_id); ?></small>
                                </div>
                                <p class="mb-4">We will process your order and send you a confirmation email shortly.</p>
                                <a href="index.php" class="btn btn-primary">Return to Home</a>
                            <?php else: ?>
                                <i class="bi bi-x-circle text-danger" style="font-size: 6rem;"></i>
                                <h2 class="mt-4 mb-3">Payment Failed</h2>
                                <p class="text-muted mb-4">We couldn't process your payment. Please try again.</p>
                                <a href="cart.php" class="btn btn-primary">Return to Cart</a>
                            <?php endif; ?>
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
