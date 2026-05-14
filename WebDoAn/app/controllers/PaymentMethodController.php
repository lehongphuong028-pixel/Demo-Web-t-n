<?php
require_once('app/config/database.php');
require_once('app/models/PaymentMethodModel.php');

class PaymentMethodController
{
    private $paymentModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        if ($this->db === null) {
            die("<h1>Lỗi kết nối cơ sở dữ liệu!</h1>
                 <p>Vui lòng mở Laragon và nhấn nút <b>'Start All'</b> để bật dịch vụ MySQL.</p>
                 <p>Sau khi đã bật dịch vụ, hãy tải lại trang này.</p>");
        }
        $this->paymentModel = new PaymentMethodModel($this->db);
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
        $this->checkAdminOnly();
        $methods = $this->paymentModel->getAllPaymentMethods();
        include 'app/views/payment_method/list.php';
    }

    public function add()
    {
        $this->checkAdminOnly();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $status = $_POST['status'];
            
            $qr_code = null;
            if (isset($_FILES['qr_code']) && $_FILES['qr_code']['error'] == 0) {
                $target_dir = "public/uploads/qr/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                $file_name = time() . '_' . basename($_FILES["qr_code"]["name"]);
                $target_file = $target_dir . $file_name;
                if (move_uploaded_file($_FILES["qr_code"]["tmp_name"], $target_file)) {
                    $qr_code = $file_name;
                }
            }

            if ($this->paymentModel->addPaymentMethod($name, $status, $qr_code)) {
                header('Location: /WebDoAn/PaymentMethod');
            }
        } else {
            include 'app/views/payment_method/add.php';
        }
    }

    public function edit($id)
    {
        $this->checkAdminOnly();
        $method = $this->paymentModel->getPaymentMethodById($id);
        if (!$method) die("Không tìm thấy");

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $status = $_POST['status'];
            $qr_code = $method->qr_code;

            if (isset($_FILES['qr_code']) && $_FILES['qr_code']['error'] == 0) {
                $target_dir = "public/uploads/qr/";
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                $file_name = time() . '_' . basename($_FILES["qr_code"]["name"]);
                $target_file = $target_dir . $file_name;
                if (move_uploaded_file($_FILES["qr_code"]["tmp_name"], $target_file)) {
                    // Delete old file if exists
                    if ($qr_code && file_exists($target_dir . $qr_code)) {
                        unlink($target_dir . $qr_code);
                    }
                    $qr_code = $file_name;
                }
            }

            if ($this->paymentModel->updatePaymentMethod($id, $name, $status, $qr_code)) {
                header('Location: /WebDoAn/PaymentMethod');
            }
        } else {
            include 'app/views/payment_method/edit.php';
        }
    }

    public function delete($id)
    {
        $this->checkAdminOnly();
        $this->paymentModel->deletePaymentMethod($id);
        header('Location: /WebDoAn/PaymentMethod');
    }
}
?>

