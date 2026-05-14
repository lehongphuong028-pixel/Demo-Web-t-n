<?php
require_once 'app/config/database.php';
$database = new Database();
$conn = $database->getConnection();
if (!$conn) die("Connection failed");

$updates = [
    1 => 'uploads/com_tam.png',
    2 => 'uploads/pho_bo.png',
    3 => 'uploads/cafe.png',
    4 => 'uploads/trasua.png',
    5 => 'uploads/burger.png'
];

foreach ($updates as $id => $image) {
    try {
        $stmt = $conn->prepare("UPDATE product SET image = :image WHERE id = :id");
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            echo "Updated ID $id with $image<br>\n";
        }
    } catch (PDOException $e) {
        echo "Error on ID $id: " . $e->getMessage() . "<br>\n";
    }
}
?>
