<?php
require_once 'database.php';

// Create products table
$sql_products = "CREATE TABLE IF NOT EXISTS products (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    stock INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

// Create orders table
$sql_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(50) NOT NULL,
    customer_address TEXT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_status VARCHAR(50) DEFAULT 'pending',
    transaction_id VARCHAR(255),
    order_status VARCHAR(50) DEFAULT 'processing',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create order_items table
$sql_order_items = "CREATE TABLE IF NOT EXISTS order_items (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) UNSIGNED NOT NULL,
    product_id INT(11) UNSIGNED NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    quantity INT(11) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
)";

// Create contacts table
$sql_contacts = "CREATE TABLE IF NOT EXISTS contacts (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create admin users table
$sql_admin = "CREATE TABLE IF NOT EXISTS admin_users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Execute table creation
$tables = [
    'products' => $sql_products,
    'orders' => $sql_orders,
    'order_items' => $sql_order_items,
    'contacts' => $sql_contacts,
    'admin_users' => $sql_admin
];

foreach ($tables as $table_name => $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "Table '$table_name' created successfully.<br>";
    } else {
        echo "Error creating table '$table_name': " . mysqli_error($conn) . "<br>";
    }
}

// Insert default admin user (username: admin, password: admin123)
$check_admin = "SELECT * FROM admin_users WHERE username = 'admin'";
$result = mysqli_query($conn, $check_admin);

if (mysqli_num_rows($result) == 0) {
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $insert_admin = "INSERT INTO admin_users (username, password, email) VALUES ('admin', '$admin_password', 'admin@aips.com')";
    if (mysqli_query($conn, $insert_admin)) {
        echo "Default admin user created successfully. Username: admin, Password: admin123<br>";
    }
}

// Insert sample products
$check_products = "SELECT COUNT(*) as count FROM products";
$result = mysqli_query($conn, $check_products);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    $sample_products = [
        ['Eco Paper Cups', 'Biodegradable paper cups perfect for hot and cold beverages. Made from sustainable materials.', 12.99, 'assets/images/products/paper-cups.jpg', 'Cups', 100],
        ['Food Storage Containers', 'Safe and clean food storage containers with airtight seal. BPA-free and eco-friendly.', 24.99, 'assets/images/products/containers.jpg', 'Containers', 75],
        ['Takeaway Boxes', 'Sturdy takeaway boxes for food delivery. Microwavable and leak-proof design.', 18.50, 'assets/images/products/takeaway-boxes.jpg', 'Boxes', 150],
        ['Disposable Plates', 'Eco-friendly disposable plates made from bamboo fiber. Compostable and durable.', 15.99, 'assets/images/products/plates.jpg', 'Plates', 200],
        ['Coffee Cup Lids', 'Secure fitting lids for coffee cups. Made from recyclable materials.', 8.99, 'assets/images/products/cup-lids.jpg', 'Cups', 300],
        ['Salad Bowls', 'Clear salad bowls perfect for fresh meals. Made from plant-based materials.', 22.50, 'assets/images/products/salad-bowls.jpg', 'Bowls', 90]
    ];

    foreach ($sample_products as $product) {
        $sql = "INSERT INTO products (name, description, price, image, category, stock) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssdssi", $product[0], $product[1], $product[2], $product[3], $product[4], $product[5]);
        mysqli_stmt_execute($stmt);
    }
    echo "Sample products inserted successfully.<br>";
}

echo "<br><strong>Installation completed!</strong><br>";
echo "You can now access the admin panel at: <a href='../admin/login.php'>admin/login.php</a><br>";
echo "Default credentials - Username: admin, Password: admin123";

mysqli_close($conn);
?>
