<?php
require_once 'app/config/database.php';
$database = new Database();
$conn = $database->getConnection();
if (!$conn) die("Connection failed");

try {
    $conn->exec("DELETE FROM payment_methods WHERE id IN (7, 8, 9)");
    echo "Deleted duplicated payment methods (7, 8, 9) successfully.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
