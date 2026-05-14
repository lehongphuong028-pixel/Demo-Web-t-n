<?php
require_once('app/config/database.php');
require_once('app/models/UserModel.php');
require_once('app/models/OrderModel.php');

class AdminController
{
    private $userModel;
    private $orderModel;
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
        $this->orderModel = new OrderModel($this->db);
    }

    private function checkAdminOnly()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: /WebDoAn/Auth/login');
            exit;
        }
    }

    public function index()
    {
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'staff'])) {
            header('Location: /WebDoAn/Auth/login');
            exit;
        }

        $date_filter = $_GET['date'] ?? date('Y-m-d');
        if ($_SESSION['user']['role'] === 'staff') {
            $date_filter = date('Y-m-d'); // Staff only see today
        }
        $stats = $this->orderModel->getStatistics($date_filter);
        $recent_orders = array_slice($this->orderModel->getAllOrders($date_filter), 0, 10);
        
        // Chart Data Preparation
        $currentMonth = date('m');
        $currentYear = date('Y');
        
        $dailyDataRaw = $this->orderModel->getDailyRevenue($currentMonth, $currentYear);
        $monthlyDataRaw = $this->orderModel->getMonthlyRevenue($currentYear);

        // Format Daily Data (1 to 31)
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
        $dailyLabels = [];
        $dailyRevenues = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dailyLabels[] = "Ngày $i";
            $found = false;
            foreach ($dailyDataRaw as $row) {
                if ($row['day'] == $i) {
                    $dailyRevenues[] = (float)$row['revenue'];
                    $found = true;
                    break;
                }
            }
            if (!$found) $dailyRevenues[] = 0;
        }

        // Format Monthly Data (1 to 12)
        $monthlyLabels = [];
        $monthlyRevenues = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyLabels[] = "Tháng $i";
            $found = false;
            foreach ($monthlyDataRaw as $row) {
                if ($row['month'] == $i) {
                    $monthlyRevenues[] = (float)$row['revenue'];
                    $found = true;
                    break;
                }
            }
            if (!$found) $monthlyRevenues[] = 0;
        }

        $chartData = [
            'daily' => [
                'labels' => $dailyLabels,
                'data' => $dailyRevenues,
                'title' => "Doanh thu Tháng $currentMonth/$currentYear"
            ],
            'monthly' => [
                'labels' => $monthlyLabels,
                'data' => $monthlyRevenues,
                'title' => "Doanh thu Năm $currentYear"
            ]
        ];

        include 'app/views/admin/dashboard.php';
    }

    public function users()
    {
        $this->checkAdminOnly();
        $role_filter = $_GET['role'] ?? null;
        $users = $this->userModel->getAllUsers($role_filter);
        
        // Get counts for dashboard/filters
        $all_users = $this->userModel->getAllUsers();
        $counts = [
            'all' => count($all_users),
            'admin' => 0,
            'staff' => 0,
            'customer' => 0,
            'shipper' => 0
        ];
        foreach ($all_users as $u) {
            if (isset($counts[$u->role])) {
                $counts[$u->role]++;
            }
        }

        include 'app/views/admin/users.php';
    }

    public function edit_user($id)
    {
        $this->checkAdminOnly();
        $user = $this->userModel->getUserById($id);
        if (!$user) {
            die("Không tìm thấy người dùng.");
        }
        include 'app/views/admin/edit_user.php';
    }

    public function update_user()
    {
        $this->checkAdminOnly();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $full_name = $_POST['full_name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $role = $_POST['role'];
            $vehicle_type = $_POST['vehicle_type'] ?? 'motorbike';
            $password = !empty($_POST['password']) ? $_POST['password'] : null;

            if ($this->userModel->updateUser($id, $full_name, $email, $phone, $role, $vehicle_type, $password)) {
                header('Location: /WebDoAn/Admin/users');
            } else {
                echo "Đã xảy ra lỗi.";
            }
        }
    }

    public function delete_user($id)
    {
        $this->checkAdminOnly();
        // Prevent deleting oneself
        if ($_SESSION['user']['id'] == $id) {
            die("Không thể tự xóa tài khoản của chính mình.");
        }

        if ($this->userModel->deleteUser($id)) {
            header('Location: /WebDoAn/Admin/users');
        } else {
            echo "Đã xảy ra lỗi.";
        }
    }
}
?>

