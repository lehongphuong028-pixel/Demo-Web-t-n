<?php
require_once 'app/config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Connection failed");
}

$sqls = [
    "CREATE TABLE IF NOT EXISTS payment_methods (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        status ENUM('active', 'inactive') DEFAULT 'active'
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

try {
    $conn->exec("ALTER TABLE orders ADD COLUMN payment_method_id INT NULL");
    $conn->exec("ALTER TABLE orders ADD CONSTRAINT fk_payment_method FOREIGN KEY (payment_method_id) REFERENCES payment_methods(id) ON DELETE SET NULL");
    echo "Added payment_method_id to orders.<br>\n";
} catch (PDOException $e) {
    echo "Column or constraint might already exist (or error): " . $e->getMessage() . "<br>\n";
}

// Thêm các phương thức mặc định
try {
    $conn->exec("INSERT INTO payment_methods (name) VALUES ('Tiền mặt (Cash)')");
    $conn->exec("INSERT INTO payment_methods (name) VALUES ('Chuyển khoản (Bank Transfer)')");
    $conn->exec("INSERT INTO payment_methods (name) VALUES ('Thẻ tín dụng (Credit Card)')");
    echo "Inserted default payment methods.<br>\n";
} catch (PDOException $e) {
    echo "Default methods might already exist (or error): " . $e->getMessage() . "<br>\n";
}

echo "Migration finished.\n";
