<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');

class AuthController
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

    public function login()
    {
        if (isset($_SESSION['user'])) {
            header('Location: /WebDoAn/Product');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $error = 'Vui lòng nhập tên đăng nhập và mật khẩu';
            } else {
                $user = $this->userModel->login($username, $password);
                if ($user) {
                    $_SESSION['user'] = [
                        'id' => $user->id,
                        'username' => $user->username,
                        'full_name' => $user->full_name,
                        'role' => $user->role,
                        'avatar' => isset($user->avatar) ? $user->avatar : null
                    ];
                    
                    if ($user->role == 'shipper') {
                        header('Location: /WebDoAn/Shipper');
                    } else {
                        header('Location: /WebDoAn/Product');
                    }
                    exit;
                } else {
                    $error = 'Tên đăng nhập hoặc mật khẩu không chính xác';
                }
            }
        }
        
        include 'app/views/auth/login.php';
    }

    public function register()
    {
        if (isset($_SESSION['user'])) {
            header('Location: /WebDoAn/Product');
            exit;
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $full_name = $_POST['full_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';

            if (empty($username) || empty($password) || empty($full_name)) {
                $error = 'Vui lòng nhập đầy đủ thông tin bắt buộc (Tên đăng nhập, Mật khẩu, Họ tên)';
            } elseif ($password !== $confirm_password) {
                $error = 'Mật khẩu xác nhận không khớp';
            } else {
                $result = $this->userModel->register($username, $password, $full_name, $email, $phone, 'customer');
                if ($result === true) {
                    $success = 'Đăng ký thành công! Bạn có thể đăng nhập ngay.';
                } else {
                    $error = $result['error'] ?? 'Có lỗi xảy ra khi đăng ký';
                }
            }
        }

        include 'app/views/auth/register.php';
    }

    public function logout()
    {
        session_destroy();
        header('Location: /WebDoAn/Auth/login');
        exit;
    }

    public function forgot_password()
    {
        include 'app/views/auth/forgot_password.php';
    }

    public function process_forgot_password()
    {
        $error = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_POST['email'] ?? '';
            if (empty($email)) {
                $error = 'Vui lòng nhập email';
            } else {
                $user = $this->userModel->getUserByEmail($email);
                if ($user) {
                    // Generate a 6-digit OTP
                    $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                    $_SESSION['reset_otp'] = $otp;
                    $_SESSION['reset_email'] = $email;
                    $_SESSION['otp_expiry'] = time() + 600; // 10 minutes expiry

                    require_once 'app/helpers/MailHelper.php';
                    if (MailHelper::sendOTP($email, $otp)) {
                        $success = "Mã xác nhận đã được gửi đến email " . htmlspecialchars($email) . ". Vui lòng kiểm tra hộp thư của bạn.";
                    } else {
                        // Log OTP to server logs for developer to see if mail fails
                        error_log("Gửi mail thất bại cho $email. Mã OTP là: $otp");
                        $error = "Không thể gửi email. Vui lòng kiểm tra lại cấu hình SMTP trong app/config/mail.php.";
                    }
                    include 'app/views/auth/verify_otp.php';
                    return;
                } else {
                    $error = 'Email không tồn tại trong hệ thống';
                }
            }
        }
        include 'app/views/auth/forgot_password.php';
    }

    public function verify_otp()
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $otp_entered = $_POST['otp'] ?? '';
            if ($otp_entered === $_SESSION['reset_otp'] && time() <= $_SESSION['otp_expiry']) {
                $_SESSION['otp_verified'] = true;
                header('Location: /WebDoAn/Auth/reset_password');
                exit;
            } else {
                $error = 'Mã xác nhận không đúng hoặc đã hết hạn';
            }
        }
        include 'app/views/auth/verify_otp.php';
    }

    public function reset_password()
    {
        if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
            header('Location: /WebDoAn/Auth/forgot_password');
            exit;
        }
        $email = $_SESSION['reset_email'] ?? '';
        include 'app/views/auth/reset_password.php';
    }

    public function update_password()
    {
        if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
            header('Location: /WebDoAn/Auth/forgot_password');
            exit;
        }
        
        $error = '';
        $success = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $_SESSION['reset_email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($password) || empty($confirm_password)) {
                $error = 'Vui lòng nhập mật khẩu mới';
            } elseif ($password !== $confirm_password) {
                $error = 'Mật khẩu xác nhận không khớp';
            } else {
                if ($this->userModel->updatePasswordByEmail($email, $password)) {
                    // Clear session after success
                    unset($_SESSION['reset_otp']);
                    unset($_SESSION['reset_email']);
                    unset($_SESSION['otp_expiry']);
                    unset($_SESSION['otp_verified']);
                    $success = 'Đổi mật khẩu thành công! <a href="/WebDoAn/Auth/login">Đăng nhập ngay</a>';
                } else {
                    $error = 'Có lỗi xảy ra, vui lòng thử lại';
                }
            }
        }
        include 'app/views/auth/reset_password.php';
    }
}
?>

