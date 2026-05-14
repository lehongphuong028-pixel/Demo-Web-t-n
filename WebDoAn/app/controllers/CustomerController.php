<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');

class CustomerController
{
    private $userModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        if ($this->db === null) {
            die("<h1>Lỗi kết nối cơ sở dữ liệu!</h1>
                 <p>Vui lòng mở Laragon và nhấn nút <b>'Start All'</b> để bật dịch vụ MySQL.</p>
                 <p>Sau khi đã bật dịch vụ, hãy tải lại trang này.</p>");
        }
        $this->userModel = new UserModel($this->db);
    }

    private function requireLogin()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: /WebDoAn/Auth/login');
            exit;
        }
    }

    public function profile()
    {
        $this->requireLogin();
        $user_id = $_SESSION['user']['id'];
        $user = $this->userModel->getUserById($user_id);
        
        $error = '';
        $success = '';

        if (isset($_GET['success'])) {
            $success = "Cập nhật thông tin thành công!";
        }
        
        include 'app/views/customer/profile.php';
    }

    public function update_profile()
    {
        $this->requireLogin();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user_id = $_SESSION['user']['id'];
            $currentUser = $this->userModel->getUserById($user_id);
            
            $full_name = $_POST['full_name'] ?? $currentUser->full_name;
            $phone = $_POST['phone'] ?? $currentUser->phone;
            $email = $_POST['email'] ?? $currentUser->email;
            
            $password = !empty($_POST['password']) ? $_POST['password'] : null;
            
            // Handle Avatar Upload
            $avatar = $currentUser->avatar;
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                $target_dir = "public/uploads/avatars/";
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                $file_extension = pathinfo($_FILES["avatar"]["name"], PATHINFO_EXTENSION);
                $new_filename = "avatar_" . $user_id . "_" . time() . "." . $file_extension;
                $target_file = $target_dir . $new_filename;
                
                $allowed_types = ['jpg', 'png', 'jpeg', 'gif'];
                if (in_array(strtolower($file_extension), $allowed_types)) {
                    if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
                        $avatar = $new_filename;
                    }
                }
            }
            
            $role = $currentUser->role;
            $vehicle_type = isset($currentUser->vehicle_type) ? $currentUser->vehicle_type : 'motorbike';
            
            if ($this->userModel->updateUser($user_id, $full_name, $email, $phone, $role, $vehicle_type, $password, $avatar)) {
                // Update session
                $_SESSION['user']['full_name'] = $full_name;
                $_SESSION['user']['avatar'] = $avatar;
                
                header('Location: /WebDoAn/Customer/profile?success=1');
                exit;
            } else {
                $error = "Cập nhật thất bại!";
                $user = $currentUser;
                include 'app/views/customer/profile.php';
                return;
            }
        }
        header('Location: /WebDoAn/Customer/profile');
    }
}
?>

