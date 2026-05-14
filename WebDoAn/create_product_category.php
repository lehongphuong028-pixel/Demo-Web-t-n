<?php
require_once 'app/config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Connection failed");
}

$sqls = [
    "CREATE TABLE IF NOT EXISTS category (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT
    )",
    "CREATE TABLE IF NOT EXISTS product (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        category_id INT,
        image VARCHAR(255),
        status ENUM('available', 'out_of_stock') DEFAULT 'available',
        FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE SET NULL
    )"
];

foreach ($sqls as $sql) {
    try {
        $conn->exec($sql);
        echo "Executed Table Creation for: " . substr($sql, 0, 50) . "...<br>\n";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "<br>\n";
    }
}

echo "Migration of product and category finished.\n";
?>
