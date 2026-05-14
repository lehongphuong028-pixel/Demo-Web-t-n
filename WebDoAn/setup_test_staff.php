<?php
require_once 'app/config/database.php';

$database = new Database();
$conn = $database->getConnection();

function createStaff($conn, $user, $pass, $name) {
    try {
        // Check if user already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$user]);
        if ($stmt->rowCount() == 0) {
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'staff')");
            $insert->execute([$user, $hashed_password, $name]);
            echo "Successfully created staff account:<br>";
            echo "<b>Username:</b> $user<br>";
            echo "<b>Password:</b> $pass<br>";
            echo "<b>Role:</b> staff<br>";
        } else {
            // Update role to staff if exists
            $update = $conn->prepare("UPDATE users SET role = 'staff' WHERE username = ?");
            $update->execute([$user]);
            echo "Updated existing account <b>$user</b> to <b>staff</b> role.<br>";
            echo "<b>Password:</b> $pass (if it was created by this script before)<br>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage() . "<br>";
    }
}

echo "<h2>Setup Test Staff Account</h2>";
createStaff($conn, 'nhanvien', '123456', 'Nhân viên Thử nghiệm');
echo "<br><a href='/WebDoAn/Auth/login'>Go to Login Page</a>";
?>

