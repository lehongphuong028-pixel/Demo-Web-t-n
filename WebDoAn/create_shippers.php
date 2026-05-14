<?php
require_once 'app/config/database.php';

$database = new Database();
$conn = $database->getConnection();

function createShipper($conn, $user, $pass, $name, $vehicle) {
    try {
        // Kiểm tra xem user đã tồn tại chưa
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$user]);
        if ($stmt->rowCount() == 0) {
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (username, password, full_name, role, vehicle_type) VALUES (?, ?, ?, 'shipper', ?)");
            $insert->execute([$user, $hashed_password, $name, $vehicle]);
            echo "Đã tạo shipper: $user ($vehicle)<br>\n";
        } else {
            echo "Shipper $user đã tồn tại.<br>\n";
        }
    } catch (PDOException $e) {
        echo "Lỗi: " . $e->getMessage() . "<br>\n";
    }
}

createShipper($conn, 'shipper_bike', '123456', 'Nguyễn Văn Giao (Xe máy)', 'motorbike');
createShipper($conn, 'shipper_car', '123456', 'Trần Văn Vận (Ô tô)', 'car');

echo "Hoàn tất tạo tài khoản Shipper mẫu.\n";
