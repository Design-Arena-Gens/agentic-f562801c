<?php
session_start();
require_once 'config/database.php';

// Check if order exists
if (!isset($_SESSION['order_id']) || !isset($_SESSION['order_total'])) {
    header("Location: cart.php");
    exit();
}

$order_id = $_SESSION['order_id'];
$order_total = $_SESSION['order_total'];
$customer_email = $_SESSION['customer_email'];
$customer_name = $_SESSION['customer_name'];

// Flutterwave configuration
// Replace with your actual Flutterwave public key
$flutterwave_public_key = "FLWPUBK-YOUR-PUBLIC-KEY-HERE";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - AIPS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://checkout.flutterwave.com/v3.js"></script>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="page-header py-5">
        <div class="container">
            <h1 class="text-center text-white">Complete Payment</h1>
        </div>
    </section>

    <section class="payment-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="bi bi-credit-card" style="font-size: 5rem; color: #00793B;"></i>
                            <h3 class="mt-4">Order #<?php echo $order_id; ?></h3>
                            <h2 class="text-primary mb-4">$<?php echo number_format($order_total, 2); ?></h2>

                            <p class="text-muted mb-4">Click the button below to complete your payment securely via Flutterwave.</p>

                            <button type="button" onclick="makePayment()" class="btn btn-primary btn-lg">
                                Pay with Flutterwave
                            </button>

                            <div class="mt-4">
                                <small class="text-muted">
                                    <i class="bi bi-shield-check"></i> Secure payment powered by Flutterwave
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        function makePayment() {
            FlutterwaveCheckout({
                public_key: "<?php echo $flutterwave_public_key; ?>",
                tx_ref: "AIPS-<?php echo $order_id; ?>-<?php echo time(); ?>",
                amount: <?php echo $order_total; ?>,
                currency: "USD",
                payment_options: "card, banktransfer, ussd",
                customer: {
                    email: "<?php echo $customer_email; ?>",
                    name: "<?php echo $customer_name; ?>",
                },
                customizations: {
                    title: "All In Packaging Solution",
                    description: "Payment for Order #<?php echo $order_id; ?>",
                    logo: "<?php echo 'http://' . $_SERVER['HTTP_HOST']; ?>/assets/images/aips-logo.png",
                },
                callback: function (data) {
                    console.log(data);
                    if (data.status === "successful") {
                        // Redirect to verification page
                        window.location.href = "payment_verify.php?transaction_id=" + data.transaction_id + "&tx_ref=" + data.tx_ref;
                    } else {
                        alert("Payment failed. Please try again.");
                    }
                },
                onclose: function() {
                    console.log("Payment cancelled");
                }
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
