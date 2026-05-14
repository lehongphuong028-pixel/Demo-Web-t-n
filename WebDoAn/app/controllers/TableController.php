<?php
require_once('app/config/database.php');
require_once('app/models/TableModel.php');

class TableController
{
    private $tableModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        if ($this->db === null) {
            die("<h1>Lỗi kết nối cơ sở dữ liệu!</h1>
                 <p>Vui lòng mở Laragon và nhấn nút <b>'Start All'</b> để bật dịch vụ MySQL.</p>
                 <p>Sau khi đã bật dịch vụ, hãy tải lại trang này.</p>");
        }
        $this->tableModel = new TableModel($this->db);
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
        $tables = $this->tableModel->getAllTables();
        include 'app/views/table/list.php';
    }

    public function viewTables()
    {
        // For customers to view the tables
        $tables = $this->tableModel->getAllTables();
        include 'app/views/table/customer_view.php';
    }

    public function add()
    {
        $this->checkAdminOnly();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $capacity = $_POST['capacity'];
            
            if ($this->tableModel->addTable($name, $capacity)) {
                header('Location: /WebDoAn/Table');
            } else {
                echo "Lỗi thêm bàn";
            }
        } else {
            include 'app/views/table/add.php';
        }
    }

    public function edit($id)
    {
        $this->checkAdminOnly();
        $table = $this->tableModel->getTableById($id);
        if (!$table) {
            die("Không tìm thấy bàn");
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $capacity = $_POST['capacity'];
            $status = $_POST['status'];
            
            if ($this->tableModel->updateTable($id, $name, $capacity, $status)) {
                header('Location: /WebDoAn/Table');
            } else {
                echo "Lỗi cập nhật bàn";
            }
        } else {
            include 'app/views/table/edit.php';
        }
    }

    public function updateStatus()
    {
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'staff'])) {
            header('Location: /WebDoAn/Auth/login');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['table_id'];
            $status = $_POST['status'];
            $this->tableModel->updateTableStatus($id, $status);
            header('Location: /WebDoAn/Table');
        }
    }

    public function delete($id)
    {
        $this->checkAdminOnly();
        if ($this->tableModel->deleteTable($id)) {
            header('Location: /WebDoAn/Table');
        } else {
            echo "Lỗi xóa bàn";
        }
    }
}
?>

