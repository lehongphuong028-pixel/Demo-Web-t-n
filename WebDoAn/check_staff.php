<?php
require_once 'app/config/database.php';

$database = new Database();
$conn = $database->getConnection();

try {
    $stmt = $conn->prepare("SELECT username, role FROM users WHERE role = 'staff'");
    $stmt->execute();
    $staff = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($staff)) {
        echo "Không tìm thấy tài khoản nhân viên (staff) nào.\n";
    } else {
        echo "Danh sách tài khoản nhân viên:\n";
        foreach ($staff as $s) {
            echo "- Username: " . $s['username'] . "\n";
        }
        echo "Gợi ý: Mật khẩu có thể là '123456' hoặc tương tự nếu được tạo bởi script mẫu.\n";
    }
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage() . "\n";
}
?>
