<?php
require_once 'app/config/database.php';
$database = new Database();
$conn = $database->getConnection();
if (!$conn) die("Connection failed");

$categories = [
    1 => 'Đồ ăn chính',
    2 => 'Đồ uống',
    3 => 'Đồ ăn nhanh'
];

foreach ($categories as $id => $name) {
    try {
        $stmt = $conn->prepare("UPDATE category SET name = :name WHERE id = :id");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            echo "Updated Category ID $id: $name<br>\n";
        }
    } catch (PDOException $e) {
        echo "Error on Category ID $id: " . $e->getMessage() . "<br>\n";
    }
}
?>
