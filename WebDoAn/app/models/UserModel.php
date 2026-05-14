<?php
class UserModel
{
    private $conn;
    private $table = 'users';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function register($username, $password, $full_name, $email, $phone, $role = 'customer', $avatar = null)
    {
        // Check if username already exists
        $stmt = $this->conn->prepare("SELECT id FROM " . $this->table . " WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            return ['error' => 'Tên đăng nhập đã tồn tại!'];
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO " . $this->table . " (username, password, full_name, email, phone, role, avatar) 
                  VALUES (:username, :password, :full_name, :email, :phone, :role, :avatar)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':avatar', $avatar);


        if ($stmt->execute()) {
            return true;
        }
        return ['error' => 'Đăng ký thất bại!'];
    }

    public function login($username, $password)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_OBJ);
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        return false;
    }

    public function getUserById($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
    
    public function getAllUsers($role = null)
    {
        $query = "SELECT * FROM " . $this->table;
        if ($role) {
            $query .= " WHERE role = :role";
        }
        $stmt = $this->conn->prepare($query);
        if ($role) {
            $stmt->bindParam(':role', $role);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function updateUser($id, $full_name, $email, $phone, $role, $vehicle_type = 'motorbike', $password = null, $avatar = null)
    {
        $query = "UPDATE " . $this->table . " SET full_name = :full_name, email = :email, phone = :phone, role = :role, vehicle_type = :vehicle_type";
        
        if ($password) {
            $query .= ", password = :password";
        }
        
        if ($avatar !== null) {
            $query .= ", avatar = :avatar";
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':vehicle_type', $vehicle_type);
        
        if ($password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $hashed_password);
        }
        
        if ($avatar !== null) {
            $stmt->bindParam(':avatar', $avatar);
        }
        
        return $stmt->execute();
    }


    public function getUserByEmail($email)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function updatePasswordByEmail($email, $password)
    {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE " . $this->table . " SET password = :password WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
