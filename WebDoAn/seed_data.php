<?php
require_once 'app/config/database.php';
$database = new Database();
$conn = $database->getConnection();
if (!$conn) die("Connection failed");

try {
    // Insert categories
    $conn->exec("INSERT IGNORE INTO category (id, name, description) VALUES 
        (1, 'Đồ ăn chính', 'Các món cơm, phở, bún'), 
        (2, 'Đồ uống', 'Nước ngọt, cà phê, trà'),
        (3, 'Đồ ăn nhanh', 'Burger, khoai tây chiên');");
    
    // Insert products
    $conn->exec("INSERT IGNORE INTO product (name, description, price, category_id, image, status) VALUES 
        ('Cơm Tấm Sườn Bì Chả', 'Món cơm sườn đặc sản Sài Gòn', 45000, 1, 'public/images/com_tam.jpg', 'available'),
        ('Phở Bò Tái Nạm', 'Phở bò truyền thống Hà Nội', 55000, 1, 'public/images/pho_bo.jpg', 'available'),
        ('Cà Phê Sữa Đá', 'Cà phê rang xay nguyên chất', 25000, 2, 'public/images/cafe.jpg', 'available'),
        ('Trà Sữa Thái Xanh', 'Trà sữa thơm ngon mát lạnh', 30000, 2, 'public/images/trasua.jpg', 'available'),
        ('Hamburger Bò', 'Siêu to khổng lồ nhiều phô mai', 65000, 3, 'public/images/burger.jpg', 'available');");
        
    echo "Seed data inserted successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
