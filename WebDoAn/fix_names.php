<?php
require_once 'app/config/database.php';
$database = new Database();
$conn = $database->getConnection();
if (!$conn) die("Connection failed");

$names = [
    1 => 'Cơm Tấm Sườn Bì Chả',
    2 => 'Phở Bò Tái Nạm',
    3 => 'Cà Phê Sữa Đá',
    4 => 'Trà Sữa Thái Xanh',
    5 => 'Hamburger Bò'
];

foreach ($names as $id => $name) {
    try {
        $stmt = $conn->prepare("UPDATE product SET name = :name WHERE id = :id");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':id', $id);
        if ($stmt->execute()) {
            echo "Updated Name for ID $id: $name<br>\n";
        }
    } catch (PDOException $e) {
        echo "Error on ID $id: " . $e->getMessage() . "<br>\n";
    }
}
?>
