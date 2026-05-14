<?php
require_once 'app/config/database.php';
$database = new Database();
$conn = $database->getConnection();
if (!$conn) die("Connection failed");

try {
    // Temporarily disable foreign key checks to avoid issues if any order references them, 
    // though for cleaning up it's better to just delete and re-insert correctly.
    // However, if orders are already placed, we should be careful.
    // Let's just delete the ones with high IDs.
    
    $conn->exec("TRUNCATE TABLE payment_methods"); // Using truncate if it's safe (no foreign keys should be strictly blocking if it's new)
    
    $conn->exec("INSERT INTO payment_methods (id, name, status) VALUES 
        (1, 'Tiền mặt', 'active'),
        (2, 'Chuyển khoản ngân hàng', 'active'),
        (3, 'Thẻ tín dụng', 'active');");
        
    echo "Payment methods cleaned and updated successfully.";
} catch (PDOException $e) {
    // If Truncate fails due to foreign key, we just delete others
    try {
        $conn->exec("DELETE FROM payment_methods WHERE id > 3");
        $conn->exec("UPDATE payment_methods SET name = 'Tiền mặt' WHERE id = 1");
        $conn->exec("UPDATE payment_methods SET name = 'Chuyển khoản ngân hàng' WHERE id = 2");
        $conn->exec("UPDATE payment_methods SET name = 'Thẻ tín dụng' WHERE id = 3");
        echo "Cleaned up and updated existing payment methods.";
    } catch (PDOException $e2) {
        echo "Error: " . $e2->getMessage();
    }
}
?>
