<?php
require_once 'app/config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Connection failed");
}

$sqls = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        role ENUM('admin', 'staff', 'shipper', 'customer') NOT NULL DEFAULT 'customer',
        email VARCHAR(100),
        phone VARCHAR(20),
        avatar VARCHAR(255) NULL
    )",

    "CREATE TABLE IF NOT EXISTS `tables` (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        status ENUM('empty', 'occupied', 'reserved') DEFAULT 'empty',
        capacity INT DEFAULT 4
    )",
    "CREATE TABLE IF NOT EXISTS payment_methods (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        status ENUM('active', 'inactive') DEFAULT 'active',
        qr_code VARCHAR(255) NULL
    )",

    "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
        table_id INT NULL,
        shipper_id INT NULL,
        payment_method_id INT NULL,
        status ENUM('pending', 'processing', 'shipping', 'completed', 'cancelled', 'issue') DEFAULT 'pending',
        total_price DECIMAL(10,2) DEFAULT 0.00,
        order_type ENUM('dine-in', 'takeaway', 'delivery') NOT NULL,
        note TEXT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        FOREIGN KEY (table_id) REFERENCES `tables`(id) ON DELETE SET NULL,
        FOREIGN KEY (shipper_id) REFERENCES users(id) ON DELETE SET NULL,
        FOREIGN KEY (payment_method_id) REFERENCES payment_methods(id) ON DELETE SET NULL
    )",


    "CREATE TABLE IF NOT EXISTS order_details (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT,
        product_id INT,
        quantity INT NOT NULL,
        unit_price DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES product(id) ON DELETE CASCADE
    )"
];

foreach ($sqls as $sql) {
    try {
        $conn->exec($sql);
        echo "Executed: " . htmlspecialchars(substr($sql, 0, 60)) . "...<br>\n";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "<br>\n";
    }
}

// Thêm cột note cho orders nếu chưa có
try {
    $conn->exec("ALTER TABLE orders ADD COLUMN note TEXT NULL");
    echo "Added note to orders.<br>\n";
} catch (PDOException $e) {
    echo "Note column might already exist (or error): " . $e->getMessage() . "<br>\n";
}

// Thêm cột payment_method_id cho orders nếu chưa có
try {
    $conn->exec("ALTER TABLE orders ADD COLUMN payment_method_id INT NULL");
    $conn->exec("ALTER TABLE orders ADD FOREIGN KEY (payment_method_id) REFERENCES payment_methods(id) ON DELETE SET NULL");
    echo "Added payment_method_id to orders.<br>\n";
} catch (PDOException $e) {
    echo "Payment method column might already exist (or error): " . $e->getMessage() . "<br>\n";
}


// Thêm cột avatar cho users nếu chưa có
try {
    $conn->exec("ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL");
    echo "Added avatar to users.<br>\n";
} catch (PDOException $e) {
    echo "Avatar column might already exist (or error): " . $e->getMessage() . "<br>\n";
}

// Thêm cột vehicle_type cho users nếu chưa có (ngăn lỗi khi lưu shipper)
try {
    $conn->exec("ALTER TABLE users ADD COLUMN vehicle_type VARCHAR(50) DEFAULT 'motorbike'");
    echo "Added vehicle_type to users.<br>\n";
} catch (PDOException $e) {
    echo "vehicle_type column might already exist: " . $e->getMessage() . "<br>\n";
}



// Thêm cột status cho product nếu chưa có



// Insert default admin admin/admin123
try {
    $pass = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->exec("INSERT INTO users (username, password, full_name, role) VALUES ('admin', '$pass', 'Quản trị viên', 'admin')");
    echo "Inserted admin user.<br>\n";
} catch (PDOException $e) {
    echo "Admin user might already exist (or error): " . $e->getMessage() . "<br>\n";
}

// Thêm các phương thức thanh toán mặc định
try {
    $conn->exec("INSERT INTO payment_methods (name, status) VALUES ('Tiền mặt', 'active'), ('Chuyển khoản ngân hàng', 'active'), ('Thẻ tín dụng', 'active')");
    echo "Inserted default payment methods.<br>\n";
} catch (PDOException $e) {
    echo "Payment methods might already exist (or error): " . $e->getMessage() . "<br>\n";
}

echo "Migration finished.\n";


