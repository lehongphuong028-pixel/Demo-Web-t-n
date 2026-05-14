<?php
require_once 'app/config/database.php';

$database = new Database();
$conn = $database->getConnection();

try {
    $conn->exec("ALTER TABLE users ADD COLUMN vehicle_type ENUM('motorbike', 'car') DEFAULT 'motorbike'");
    echo "Added vehicle_type to users.<br>\n";
} catch (PDOException $e) {
    echo "Column might already exist (or error): " . $e->getMessage() . "<br>\n";
}
echo "Migration finished.\n";
