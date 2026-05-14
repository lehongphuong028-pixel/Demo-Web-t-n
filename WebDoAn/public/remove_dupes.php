<?php
require_once '../app/config/database.php';


$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Connection failed");
}

try {
    // Delete the specific payment methods that were accidentally re-inserted by migrate.php
    $sql = "DELETE FROM payment_methods WHERE name IN ('Tiền mặt', 'Chuyển khoản ngân hàng', 'Thẻ tín dụng', 'Chuyển khoản')";
    $conn->exec($sql);

    echo "Removed duplicate payment methods successfully.\n";
} catch (PDOException $e) {
    echo "Error removing duplicates: " . $e->getMessage() . "\n";
}
?>
